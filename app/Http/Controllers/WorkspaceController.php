<?php

namespace App\Http\Controllers;

use App\Models\FinancialEntry;
use App\Models\Lesson;
use App\Support\BudgetCategories;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class WorkspaceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $monthStart = $this->selectedMonth($request);
        $monthEnd = $monthStart->endOfMonth();
        $entries = $user->financialEntries()->whereBetween('occurred_on', [$monthStart, $monthEnd])
            ->latest('occurred_on')->latest('id')->limit(5)->get();
        $monthlyEntries = $user->financialEntries()->whereBetween('occurred_on', [$monthStart, $monthEnd]);
        $income = (clone $monthlyEntries)->where('type', 'income')->sum('amount');
        $expenses = (clone $monthlyEntries)->where('type', 'expense')->sum('amount');
        $savings = (clone $monthlyEntries)->where('type', 'savings')->sum('amount');
        $spendingByCategory = (clone $monthlyEntries)->where('type', 'expense')
            ->selectRaw('category, SUM(amount) as total')->groupBy('category')->pluck('total', 'category');
        $budgets = $user->budgets()->whereDate('month', $monthStart)->orderBy('category')->get();
        $goals = $user->savingsGoals()->orderBy('target_date')->orderBy('name')->get();
        $lessons = Lesson::query()->where('is_published', true)->orderBy('topic')->orderBy('title')->limit(3)->get();

        return view('workspace.dashboard', [
            'user' => $user,
            'monthStart' => $monthStart,
            'income' => $income,
            'expenses' => $expenses,
            'savings' => $savings,
            'remaining' => $income - $expenses - $savings,
            'entries' => $entries,
            'budgets' => $budgets,
            'spendingByCategory' => $spendingByCategory,
            'goals' => $goals,
            'lessons' => $lessons,
            'selectedMonth' => $monthStart->format('Y-m'),
        ]);
    }

    public function records(Request $request): View
    {
        $user = $request->user();

        return view('workspace.records', [
            'user' => $user,
            'entries' => $user->financialEntries()->latest('occurred_on')->latest('id')->paginate(20),
            'incomeCategories' => BudgetCategories::INCOME,
            'expenseCategories' => BudgetCategories::EXPENSES,
        ]);
    }

    public function activity(Request $request): View
    {
        $user = $request->user();
        $entries = $user->financialEntries()->latest('occurred_on')->latest('id');
        $month = $request->query('month');
        $type = $request->query('type');
        $category = $request->query('category');
        $validMonth = $this->validMonth($month);

        if ($validMonth !== null) {
            $entries->whereBetween('occurred_on', [$validMonth, $validMonth->endOfMonth()]);
        }

        if (in_array($type, ['income', 'expense', 'savings'], true)) {
            $entries->where('type', $type);
        } else {
            $type = '';
        }

        $categories = [...BudgetCategories::INCOME, ...BudgetCategories::EXPENSES, 'Savings'];

        if (in_array($category, $categories, true)) {
            $entries->where('category', $category);
        } else {
            $category = '';
        }

        return view('workspace.activity', [
            'user' => $user,
            'entries' => $entries->paginate(25)->withQueryString(),
            'month' => $validMonth?->format('Y-m') ?? '',
            'type' => $type,
            'category' => $category,
            'categories' => $categories,
        ]);
    }

    public function budgets(Request $request): View
    {
        $user = $request->user();
        $monthStart = $this->selectedMonth($request);
        $spendingByCategory = $user->financialEntries()
            ->where('type', 'expense')
            ->whereBetween('occurred_on', [$monthStart, $monthStart->endOfMonth()])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('workspace.budgets', [
            'user' => $user,
            'budgets' => $user->budgets()->whereDate('month', $monthStart)->orderBy('category')->get(),
            'spendingByCategory' => $spendingByCategory,
            'expenseCategories' => BudgetCategories::EXPENSES,
            'monthStart' => $monthStart,
            'selectedMonth' => $monthStart->format('Y-m'),
        ]);
    }

    public function goals(Request $request): View
    {
        return view('workspace.goals', [
            'user' => $request->user(),
            'goals' => $request->user()->savingsGoals()->orderBy('target_date')->orderBy('name')->get(),
        ]);
    }

    public function insights(Request $request): View
    {
        $user = $request->user();
        $monthStart = $this->selectedMonth($request);
        $rangeStart = $monthStart->subMonths(5)->startOfMonth();
        $entries = $user->financialEntries()
            ->whereBetween('occurred_on', [$rangeStart, $monthStart->endOfMonth()])
            ->get(['type', 'category', 'amount', 'occurred_on']);
        $monthlyTotals = collect();

        for ($month = $rangeStart; $month <= $monthStart; $month = $month->addMonth()) {
            $monthlyTotals->put($month->format('Y-m'), ['month' => $month, 'income' => 0.0, 'expenses' => 0.0, 'savings' => 0.0]);
        }

        foreach ($entries as $entry) {
            $monthKey = $entry->occurred_on->format('Y-m');
            $bucket = $monthlyTotals->get($monthKey);
            $bucket[$entry->type === 'income' ? 'income' : ($entry->type === 'expense' ? 'expenses' : 'savings')] += (float) $entry->amount;
            $monthlyTotals->put($monthKey, $bucket);
        }

        $selectedMonthEntries = $entries->filter(fn (FinancialEntry $entry): bool => $entry->occurred_on->format('Y-m') === $monthStart->format('Y-m'));
        $categorySpending = $selectedMonthEntries->where('type', 'expense')
            ->groupBy('category')
            ->map(fn (Collection $categoryEntries): float => (float) $categoryEntries->sum('amount'))
            ->sortDesc();

        return view('workspace.insights', [
            'user' => $user,
            'monthStart' => $monthStart,
            'selectedMonth' => $monthStart->format('Y-m'),
            'monthlyTotals' => $monthlyTotals->values(),
            'categorySpending' => $categorySpending,
            'hasSelectedMonthRecords' => $selectedMonthEntries->isNotEmpty(),
        ]);
    }

    private function selectedMonth(Request $request): CarbonImmutable
    {
        return $this->validMonth($request->query('month')) ?? CarbonImmutable::now()->startOfMonth();
    }

    private function validMonth(mixed $requestedMonth): ?CarbonImmutable
    {
        if (! is_string($requestedMonth) || preg_match('/^(\d{4})-(\d{2})$/', $requestedMonth, $matches) !== 1
            || ! checkdate((int) $matches[2], 1, (int) $matches[1])) {
            return null;
        }

        return CarbonImmutable::create((int) $matches[1], (int) $matches[2], 1)->startOfMonth();
    }
}
