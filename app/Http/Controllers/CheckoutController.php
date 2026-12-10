<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function start(string $plan, string $interval): RedirectResponse
    {
        $planDetails = config("billing.plans.{$plan}");
        $stripeSecret = config('services.stripe.secret_key');

        abort_unless(is_array($planDetails), 404);

        if (! is_string($stripeSecret) || ! str_starts_with($stripeSecret, 'sk_test_')) {
            return redirect()->to(route('home').'#pricing')->withErrors([
                'checkout' => 'Checkout is available in Stripe test mode after a test key is configured.',
            ]);
        }

        if (Auth::user()->subscriptions()->where('status', 'active')->exists()) {
            return redirect()->to(route('home').'#pricing')->withErrors([
                'checkout' => 'This account already has an active test subscription.',
            ]);
        }

        $amountKey = $interval === 'year' ? 'annual_amount' : 'monthly_amount';
        $billingName = $interval === 'year' ? 'yearly' : 'monthly';

        try {
            $response = Http::withBasicAuth($stripeSecret, '')
                ->asForm()
                ->timeout(15)
                ->post('https://api.stripe.com/v1/checkout/sessions', [
                    'mode' => 'subscription',
                    'customer_email' => Auth::user()->email,
                    'client_reference_id' => (string) Auth::id(),
                    'line_items[0][price_data][currency]' => config('billing.currency'),
                    'line_items[0][price_data][unit_amount]' => $planDetails[$amountKey],
                    'line_items[0][price_data][product_data][name]' => $planDetails['name'],
                    'line_items[0][price_data][recurring][interval]' => $interval,
                    'line_items[0][quantity]' => 1,
                    'metadata[plan_key]' => $plan,
                    'metadata[billing_interval]' => $billingName,
                    'subscription_data[metadata][plan_key]' => $plan,
                    'subscription_data[metadata][billing_interval]' => $billingName,
                    'success_url' => route('checkout.success').'?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('checkout.cancel'),
                ])
                ->throw()
                ->json();
        } catch (ConnectionException|RequestException $exception) {
            report($exception);

            return redirect()->to(route('home').'#pricing')->withErrors([
                'checkout' => 'Stripe could not start checkout. Please check the test-mode account configuration.',
            ]);
        }

        if (! is_string($response['url'] ?? null)) {
            return redirect()->to(route('home').'#pricing')->withErrors([
                'checkout' => 'Stripe did not return a checkout link. Please try again.',
            ]);
        }

        return redirect()->away($response['url']);
    }

    public function success(Request $request): View|RedirectResponse
    {
        $sessionId = $request->query('session_id');
        $stripeSecret = config('services.stripe.secret_key');

        if (! is_string($sessionId) || ! preg_match('/^cs_test_[A-Za-z0-9]+$/', $sessionId)
            || ! is_string($stripeSecret) || ! str_starts_with($stripeSecret, 'sk_test_')) {
            return redirect()->to(route('home').'#pricing')->withErrors([
                'checkout' => 'We could not confirm that test checkout. Please try again.',
            ]);
        }

        try {
            $session = Http::withBasicAuth($stripeSecret, '')
                ->timeout(15)
                ->get('https://api.stripe.com/v1/checkout/sessions/'.rawurlencode($sessionId))
                ->throw()
                ->json();
        } catch (ConnectionException|RequestException $exception) {
            report($exception);

            return redirect()->to(route('home').'#pricing')->withErrors([
                'checkout' => 'We could not verify checkout with Stripe. Please refresh in a moment.',
            ]);
        }

        if (($session['status'] ?? null) !== 'complete'
            || ! in_array($session['payment_status'] ?? null, ['paid', 'no_payment_required'], true)
            || (string) ($session['client_reference_id'] ?? '') !== (string) Auth::id()
            || ($session['mode'] ?? null) !== 'subscription') {
            return view('billing.checkout-pending');
        }

        $this->storeCompletedSession($session);

        return view('billing.checkout-success');
    }

    public function cancel(): View
    {
        return view('billing.checkout-cancel');
    }

    public function webhook(Request $request): Response
    {
        $secret = config('services.stripe.webhook_secret');
        $signatureHeader = $request->header('Stripe-Signature', '');

        if (! is_string($secret) || $secret === '' || ! $this->hasValidSignature($request->getContent(), $signatureHeader, $secret)) {
            abort(400);
        }

        $event = $request->json()->all();

        if (($event['livemode'] ?? null) !== false) {
            abort(400);
        }

        $eventType = $event['type'] ?? null;
        $object = $event['data']['object'] ?? null;

        if (! is_array($object)) {
            return response('', 200);
        }

        if ($eventType === 'checkout.session.completed') {
            $this->storeCompletedSession($object);
        }

        if (in_array($eventType, ['customer.subscription.updated', 'customer.subscription.deleted'], true)
            && is_string($object['id'] ?? null)) {
            Subscription::query()->where('stripe_subscription_id', $object['id'])->update([
                'status' => $eventType === 'customer.subscription.deleted' ? 'canceled' : ($object['status'] ?? 'active'),
            ]);
        }

        return response('', 200);
    }

    /** @param array<string, mixed> $session */
    private function storeCompletedSession(array $session): void
    {
        $subscriptionId = $session['subscription'] ?? null;
        $userId = $session['client_reference_id'] ?? null;
        $planKey = $session['metadata']['plan_key'] ?? null;
        $interval = $session['metadata']['billing_interval'] ?? null;

        if (! is_string($subscriptionId) || ! ctype_digit((string) $userId)
            || ! is_string($planKey) || ! is_string($interval)
            || ! in_array($session['payment_status'] ?? null, ['paid', 'no_payment_required'], true)
            || ! in_array($planKey, ['plus', 'family'], true)
            || ! in_array($interval, ['monthly', 'yearly'], true)) {
            return;
        }

        if (! User::query()->whereKey((int) $userId)->exists()) {
            return;
        }

        Subscription::query()->updateOrCreate(
            ['stripe_subscription_id' => $subscriptionId],
            [
                'user_id' => (int) $userId,
                'stripe_customer_id' => is_string($session['customer'] ?? null) ? $session['customer'] : null,
                'plan_key' => $planKey,
                'billing_interval' => $interval,
                'status' => 'active',
            ],
        );
    }

    private function hasValidSignature(string $payload, string $signatureHeader, string $secret): bool
    {
        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $signatureHeader) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, null);

            if ($key === 't' && is_string($value)) {
                $timestamp = $value;
            }

            if ($key === 'v1' && is_string($value)) {
                $signatures[] = $value;
            }
        }

        if (! is_string($timestamp) || ! ctype_digit($timestamp)
            || abs(now()->timestamp - (int) $timestamp) > 300 || $signatures === []) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }
}
