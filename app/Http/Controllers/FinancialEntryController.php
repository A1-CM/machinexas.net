<?php

namespace App\Http\Controllers;

use App\Models\FinancialEntry;
use App\Support\BudgetCategories;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinancialEntryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:income,expense,savings'],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:180'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99'],
            'occurred_on' => ['required', 'date', 'before_or_equal:today'],
        ]);
        $allowedCategories = match ($validated['type']) {
            'income' => BudgetCategories::INCOME,
            'expense' => BudgetCategories::EXPENSES,
            default => ['Savings'],
        };

        if (! in_array($validated['category'], $allowedCategories, true)) {
            throw ValidationException::withMessages(['category' => 'Choose a category that matches the entry type.']);
        }

        DB::transaction(function () use ($request, $validated): void {
            $entry = $request->user()->financialEntries()->create($validated);
            $request->user()->activities()->create([
                'event' => 'financial_entry.created',
                'subject_type' => FinancialEntry::class,
                'subject_id' => $entry->id,
                'details' => ['type' => $entry->type, 'category' => $entry->category],
            ]);
        });

        return back()->with('status', 'Your entry was added.');
    }

    public function destroy(Request $request, int $entryId): RedirectResponse
    {
        DB::transaction(function () use ($request, $entryId): void {
            $entry = $request->user()->financialEntries()->findOrFail($entryId);

            if ($entry->savings_goal_id !== null) {
                $goal = $request->user()->savingsGoals()->lockForUpdate()->findOrFail($entry->savings_goal_id);
                $goal->decrement('current_amount', $entry->amount);
            }

            $request->user()->activities()->create([
                'event' => 'financial_entry.deleted',
                'subject_type' => FinancialEntry::class,
                'subject_id' => $entry->id,
                'details' => ['type' => $entry->type, 'category' => $entry->category],
            ]);
            $entry->delete();
        });

        return back()->with('status', 'Your entry was removed.');
    }
}
