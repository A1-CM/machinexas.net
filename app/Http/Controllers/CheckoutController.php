<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function showTestCheckout(Request $request, string $plan, string $interval): View
    {
        $this->ensureTestCheckoutIsAvailable();
        $planDetails = $this->planDetails($plan, $interval);
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return view('billing.checkout-simulator', [
            'planKey' => $plan,
            'plan' => $planDetails,
            'interval' => $interval,
        ]);
    }

    public function completeTestCheckout(Request $request, string $plan, string $interval): RedirectResponse
    {
        $this->ensureTestCheckoutIsAvailable();
        $this->planDetails($plan, $interval);
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $validator = Validator::make($request->only([
            'cardholder_name',
            'card_number',
            'expiry',
            'security_code',
        ]), [
            'cardholder_name' => ['required', 'string', 'max:120'],
            'card_number' => ['required', 'string', 'max:32', 'regex:/^[0-9\s-]+$/'],
            'expiry' => ['required', 'string', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'security_code' => ['required', 'string', 'regex:/^\d{3,4}$/'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $cardNumber = preg_replace('/\D/', '', (string) $request->input('card_number'));

        if (! is_string($cardNumber) || strlen($cardNumber) < 12 || strlen($cardNumber) > 19 || ! $this->passesLuhnCheck($cardNumber)) {
            $validator->errors()->add('card_number', 'Enter a test card number with a valid checksum.');

            return back()->withErrors($validator);
        }

        $expiry = (string) $request->input('expiry');
        $expiryDate = \DateTimeImmutable::createFromFormat('!Y-m', $expiry);

        if ($expiryDate === false || $expiryDate->modify('last day of this month')->setTime(23, 59, 59) < now()) {
            $validator->errors()->add('expiry', 'Enter a future expiry month.');

            return back()->withErrors($validator);
        }

        $selection = $user->subscriptions()->create([
            'plan_key' => $plan,
            'billing_interval' => $interval === 'year' ? 'yearly' : 'monthly',
            'status' => 'test_completed',
        ]);

        return redirect()->route('checkout.confirmation', ['subscriptionId' => $selection->id]);
    }

    public function store(Request $request, string $plan, string $interval): RedirectResponse
    {
        $this->planDetails($plan, $interval);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $selection = $user->subscriptions()->create([
            'plan_key' => $plan,
            'billing_interval' => $interval === 'year' ? 'yearly' : 'monthly',
            'status' => 'pending_setup',
        ]);

        return redirect()->route('checkout.confirmation', ['subscriptionId' => $selection->id]);
    }

    public function confirmation(Request $request, int $subscriptionId): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $selection = $user->subscriptions()->findOrFail($subscriptionId);

        return view('billing.checkout-confirmation', [
            'selection' => $selection,
            'plan' => config("billing.plans.{$selection->plan_key}"),
        ]);
    }

    /** @return array<string, mixed> */
    private function planDetails(string $plan, string $interval): array
    {
        $planDetails = config("billing.plans.{$plan}");

        abort_unless(is_array($planDetails), 404);
        abort_unless(in_array($interval, ['month', 'year'], true), 404);

        return $planDetails;
    }

    private function ensureTestCheckoutIsAvailable(): void
    {
        abort_unless(in_array(config('app.env'), ['local', 'testing'], true), 404);
    }

    private function passesLuhnCheck(string $cardNumber): bool
    {
        $sum = 0;
        $doubleDigit = false;

        for ($index = strlen($cardNumber) - 1; $index >= 0; $index--) {
            $digit = (int) $cardNumber[$index];

            if ($doubleDigit) {
                $digit *= 2;

                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $doubleDigit = ! $doubleDigit;
        }

        return $sum % 10 === 0;
    }
}
