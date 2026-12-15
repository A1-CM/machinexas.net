<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function store(Request $request, string $plan, string $interval): RedirectResponse
    {
        $planDetails = $this->planDetails($plan, $interval);
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $secretKey = config('services.stripe.secret_key');

        if (! is_string($secretKey) || ! str_starts_with($secretKey, 'sk_test_')) {
            return back()->withErrors([
                'checkout' => 'Stripe test mode is not configured yet. Please try again later.',
            ]);
        }

        $selection = $user->subscriptions()->create([
            'plan_key' => $plan,
            'billing_interval' => $interval === 'year' ? 'yearly' : 'monthly',
            'status' => 'checkout_pending',
        ]);
        $amount = $interval === 'year' ? $planDetails['annual_amount'] : $planDetails['monthly_amount'];
        $intervalLabel = $interval === 'year' ? 'year' : 'month';
        $successUrl = route('checkout.confirmation', ['subscriptionId' => $selection->id], true)
            .'?session_id={CHECKOUT_SESSION_ID}';

        try {
            $response = Http::withToken($secretKey)
                ->asForm()
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(20)
                ->withHeaders(['Idempotency-Key' => 'machinexas-checkout-'.$selection->id])
                ->post('https://api.stripe.com/v1/checkout/sessions', [
                    'mode' => 'subscription',
                    'success_url' => $successUrl,
                    'cancel_url' => route('checkout.cancel', ['subscriptionId' => $selection->id], true),
                    'client_reference_id' => (string) $user->id,
                    'customer_email' => $user->email,
                    'line_items' => [[
                        'price_data' => [
                            'currency' => strtolower((string) config('billing.currency')),
                            'unit_amount' => $amount,
                            'product_data' => ['name' => $planDetails['name']],
                            'recurring' => ['interval' => $intervalLabel],
                        ],
                        'quantity' => 1,
                    ]],
                    'metadata' => [
                        'local_subscription_id' => (string) $selection->id,
                        'user_id' => (string) $user->id,
                        'plan_key' => $plan,
                        'billing_interval' => $intervalLabel,
                    ],
                    'subscription_data' => [
                        'metadata' => [
                            'local_subscription_id' => (string) $selection->id,
                            'user_id' => (string) $user->id,
                            'plan_key' => $plan,
                            'billing_interval' => $intervalLabel,
                        ],
                    ],
                ]);
        } catch (ConnectionException $exception) {
            logger()->warning('Stripe Checkout Session request could not connect.', ['exception' => $exception::class]);
            $selection->update(['status' => 'checkout_failed']);

            return back()->withErrors(['checkout' => 'Stripe checkout is temporarily unavailable. Please try again.']);
        }

        $checkoutUrl = $response->json('url');
        $checkoutSessionId = $response->json('id');

        if (! $response->successful()
            || ! is_string($checkoutUrl)
            || parse_url($checkoutUrl, PHP_URL_HOST) !== 'checkout.stripe.com'
            || ! is_string($checkoutSessionId)
            || ! str_starts_with($checkoutSessionId, 'cs_test_')
        ) {
            logger()->warning('Stripe Checkout Session could not be created.', ['status' => $response->status()]);
            $selection->update(['status' => 'checkout_failed']);

            return back()->withErrors(['checkout' => 'Stripe checkout is temporarily unavailable. Please try again.']);
        }

        $selection->update([
            'status' => 'pending_payment',
            'stripe_checkout_session_id' => $checkoutSessionId,
        ]);

        return redirect()->away($checkoutUrl);
    }

    public function confirmation(Request $request, int $subscriptionId): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $selection = $user->subscriptions()->findOrFail($subscriptionId);
        $sessionId = $request->query('session_id');

        if (is_string($sessionId) && $sessionId !== $selection->stripe_checkout_session_id) {
            abort(404);
        }

        return view('billing.checkout-confirmation', [
            'selection' => $selection,
            'plan' => config("billing.plans.{$selection->plan_key}"),
        ]);
    }

    public function cancel(Request $request, int $subscriptionId): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $selection = $user->subscriptions()->findOrFail($subscriptionId);

        if ($selection->status === 'pending_payment') {
            $selection->update(['status' => 'checkout_cancelled']);
        }

        $message = $selection->status === 'checkout_cancelled'
            ? 'Checkout was canceled. No payment was made.'
            : 'Checkout closed. Current subscription status: '.str_replace('_', ' ', $selection->status).'.';

        return redirect()->route('home')->with('checkout_cancelled', $message);
    }

    /** @return array<string, mixed> */
    private function planDetails(string $plan, string $interval): array
    {
        $planDetails = config("billing.plans.{$plan}");

        abort_unless(is_array($planDetails), 404);
        abort_unless(in_array($interval, ['month', 'year'], true), 404);

        return $planDetails;
    }
}
