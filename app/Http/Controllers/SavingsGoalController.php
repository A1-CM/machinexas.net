<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SavingsGoalController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'target_amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99'],
            'target_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);
        $goal = $request->user()->savingsGoals()->create($validated);
        $request->user()->activities()->create([
            'event' => 'savings_goal.created',
            'subject_type' => SavingsGoal::class,
            'subject_id' => $goal->id,
        ]);

        return back()->with('status', 'Your savings goal was created.');
    }

    public function contribute(Request $request, int $goalId): RedirectResponse
    {
        $validated = $request->validate(['amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99']]);

        DB::transaction(function () use ($request, $goalId, $validated): void {
            $goal = $request->user()->savingsGoals()->lockForUpdate()->findOrFail($goalId);
            $goal->increment('current_amount', $validated['amount']);
            $request->user()->financialEntries()->create([
                'type' => 'savings',
                'category' => 'Savings',
                'savings_goal_id' => $goal->id,
                'description' => 'Savings contribution: '.$goal->name,
                'amount' => $validated['amount'],
                'occurred_on' => now()->toDateString(),
            ]);
            $request->user()->activities()->create([
                'event' => 'savings_goal.contribution_recorded',
                'subject_type' => SavingsGoal::class,
                'subject_id' => $goal->id,
            ]);
        });

        return back()->with('status', 'Your contribution was recorded.');
    }

    public function destroy(Request $request, int $goalId): RedirectResponse
    {
        $goal = $request->user()->savingsGoals()->findOrFail($goalId);
        $request->user()->activities()->create([
            'event' => 'savings_goal.deleted',
            'subject_type' => SavingsGoal::class,
            'subject_id' => $goal->id,
        ]);
        $goal->delete();

        return back()->with('status', 'Your savings goal was removed.');
    }
}
