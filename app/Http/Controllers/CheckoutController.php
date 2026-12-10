<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function store(Request $request, string $plan, string $interval): RedirectResponse
    {
        $planDetails = config("billing.plans.{$plan}");

        abort_unless(is_array($planDetails), 404);
        abort_unless(in_array($interval, ['month', 'year'], true), 404);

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
}
