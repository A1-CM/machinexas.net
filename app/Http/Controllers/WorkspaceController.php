<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Support\BudgetCategories;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkspaceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $requestedMonth = $request->query('month');
        $monthStart = CarbonImmutable::now()->startOfMonth();

        if (is_string($requestedMonth) && preg_match('/^(\d{4})-(\d{2})$/', $requestedMonth, $matches) === 1
            && checkdate((int) $matches[2], 1, (int) $matches[1])) {
            $monthStart = CarbonImmutable::create((int) $matches[1], (int) $matches[2], 1)->startOfMonth();
        }

        $monthEnd = $monthStart->endOfMonth();
        $entries = $user->financialEntries()->whereBetween('occurred_on', [$monthStart, $monthEnd])
            ->latest('occurred_on')->latest('id')->limit(30)->get();
        $monthlyEntries = $user->financialEntries()->whereBetween('occurred_on', [$monthStart, $monthEnd]);
        $income = (clone $monthlyEntries)->where('type', 'income')->sum('amount');
        $expenses = (clone $monthlyEntries)->where('type', 'expense')->sum('amount');
        $savings = (clone $monthlyEntries)->where('type', 'savings')->sum('amount');
        $spendingByCategory = (clone $monthlyEntries)->where('type', 'expense')
            ->selectRaw('category, SUM(amount) as total')->groupBy('category')->pluck('total', 'category');
        $budgets = $user->budgets()->whereDate('month', $monthStart)->orderBy('category')->get();
        $goals = $user->savingsGoals()->orderBy('target_date')->orderBy('name')->get();
        $conversation = $user->conversation()->firstOrCreate([]);
        $messages = $conversation->messages()->oldest()->limit(40)->get();
        $lessons = Lesson::query()->where('is_published', true)->orderBy('topic')->orderBy('title')->get();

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
            'messages' => $messages,
            'lessons' => $lessons,
            'activities' => $user->activities()->latest()->limit(10)->get(),
            'selectedMonth' => $monthStart->format('Y-m'),
            'incomeCategories' => BudgetCategories::INCOME,
            'expenseCategories' => BudgetCategories::EXPENSES,
        ]);
    }
}
