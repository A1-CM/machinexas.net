<?php

namespace App\Http\Controllers;

use App\Support\BudgetCategories;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BudgetController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:'.implode(',', BudgetCategories::EXPENSES)],
            'limit_amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99'],
            'month' => ['required', 'date_format:Y-m'],
        ]);
        $month = CarbonImmutable::createFromFormat('!Y-m', $validated['month'])->startOfMonth()->toDateString();

        DB::transaction(function () use ($request, $validated, $month): void {
            $budget = $request->user()->budgets()->updateOrCreate(
                ['category' => $validated['category'], 'month' => $month],
                ['limit_amount' => $validated['limit_amount']],
            );
            $request->user()->activities()->create([
                'event' => 'budget.saved',
                'subject_type' => 'budget',
                'subject_id' => $budget->id,
                'details' => ['category' => $budget->category, 'month' => $month],
            ]);
        });

        return back()->with('status', 'Your monthly budget was saved.');
    }
}
