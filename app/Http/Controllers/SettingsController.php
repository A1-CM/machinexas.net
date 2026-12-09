<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        return view('workspace.settings', [
            'currencies' => User::CURRENCIES,
            'hasAmounts' => $request->user()->financialEntries()->exists()
                || $request->user()->budgets()->exists()
                || $request->user()->savingsGoals()->exists(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'currency' => ['required', 'string', 'in:'.implode(',', User::CURRENCIES)],
        ]);
        $user = $request->user();

        $hasAmounts = $user->financialEntries()->exists() || $user->budgets()->exists() || $user->savingsGoals()->exists();

        if ($user->currency !== $validated['currency'] && $hasAmounts) {
            return back()->withErrors(['currency' => 'Your account currency is locked after you add money records or plans so existing amounts are never silently reinterpreted.']);
        }

        $user->forceFill($validated)->save();

        return back()->with('status', 'Your preferences were saved. Existing values are never converted.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);
        $request->user()->forceFill(['password' => $validated['password']])->save();
        $request->user()->activities()->create(['event' => 'account.password_changed']);

        return back()->with('status', 'Your password was changed.');
    }
}
