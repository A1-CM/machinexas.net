@extends('layouts.workspace')
@section('title', 'Your money overview — Machinexas')
@section('page-title', 'Your money overview')
@section('content')
<div class="panel-header"><p style="margin:0;color:#566267;font-size:12px">Amounts in {{ $user->currency }}</p><form method="GET" action="{{ route('dashboard') }}" class="inline-form"><div class="field"><label for="report-month">Review a month</label><input id="report-month" type="month" name="month" value="{{ $selectedMonth }}"></div><button class="button secondary small" type="submit">Show month</button><a class="button secondary small" href="{{ route('settings.index') }}">Preferences</a></form></div>
<div class="stats-grid">
    <article class="stat-card"><small>Income recorded</small><strong>{{ $user->currency }} {{ number_format((float) $income, 2) }}</strong></article>
    <article class="stat-card"><small>Expenses recorded</small><strong>{{ $user->currency }} {{ number_format((float) $expenses, 2) }}</strong></article>
    <article class="stat-card"><small>Savings recorded</small><strong>{{ $user->currency }} {{ number_format((float) $savings, 2) }}</strong></article>
    <article class="stat-card"><small>Unassigned from recorded income</small><strong>{{ $user->currency }} {{ number_format((float) $remaining, 2) }}</strong></article>
</div>

<section class="panel" id="records">
    <div class="panel-header"><div><h2>Add an income, expense, or savings record</h2><p style="font-size:10px;color:#68787d;margin:6px 0 0">Manual records only. Use the account currency shown above.</p></div></div>
    <form class="inline-form" method="POST" action="{{ route('entries.store') }}">@csrf
        <div class="field"><label for="entry-type">Type</label><select id="entry-type" name="type" required><option value="expense" @selected(old('type', 'expense') === 'expense')>Expense</option><option value="income" @selected(old('type') === 'income')>Income</option><option value="savings" @selected(old('type') === 'savings')>Savings</option></select></div>
        <div class="field"><label for="entry-category">Category</label><select id="entry-category" name="category" data-previous-category="{{ old('category') }}" required><optgroup label="Income">@foreach ($incomeCategories as $category)<option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>@endforeach</optgroup><optgroup label="Expenses">@foreach ($expenseCategories as $category)<option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>@endforeach</optgroup><optgroup label="Savings"><option value="Savings" @selected(old('category') === 'Savings')>Savings</option></optgroup></select></div>
        <div class="field"><label for="entry-description">Description</label><input id="entry-description" name="description" maxlength="180" required value="{{ old('description') }}" placeholder="What was this for?"></div>
        <div class="field"><label for="entry-amount">Amount</label><input id="entry-amount" name="amount" type="number" min="0.01" max="999999999.99" step="0.01" required value="{{ old('amount') }}"></div>
        <div class="field"><label for="entry-date">Date</label><input id="entry-date" name="occurred_on" type="date" max="{{ now()->toDateString() }}" value="{{ old('occurred_on', now()->toDateString()) }}" required></div>
        <button class="button small" type="submit">Add record</button>
    </form>
</section>

<div class="two-col">
    <section class="panel" id="budgets">
        <div class="panel-header"><h2>Category budgets</h2><span class="tag">{{ $monthStart->format('F') }}</span></div>
        @forelse ($budgets as $budget)
            @php($spent = (float) ($spendingByCategory[$budget->category] ?? 0))
            @php($limit = (float) $budget->limit_amount)
            @php($percent = $limit > 0 ? min(100, ($spent / $limit) * 100) : 0)
            <div class="progress-row">
                <div class="progress-row-head"><span>{{ $budget->category }}</span><span>{{ $user->currency }} {{ number_format($spent, 2) }} / {{ number_format($limit, 2) }}</span></div>
                <div class="progress"><i style="width:{{ number_format($percent, 1, '.', '') }}%;background:{{ $percent >= 100 ? '#b45309' : '#005284' }}"></i></div>
                @if ($spent >= $limit)<small style="color:#8a4b0c">Recorded spending has reached this limit.</small>@elseif ($percent >= 80)<small style="color:#8a4b0c">Recorded spending is getting close to this limit.</small>@endif
            </div>
        @empty
            <p class="empty-state">Add a category limit to compare it with expenses you record this month.</p>
        @endforelse
        <form class="inline-form" method="POST" action="{{ route('budgets.store') }}" style="margin-top:18px">@csrf
            <div class="field"><label for="budget-category">Category</label><select name="category" id="budget-category" required>@foreach ($expenseCategories as $category)<option value="{{ $category }}" @selected($loop->first)>{{ $category }}</option>@endforeach</select></div>
            <input type="hidden" name="month" value="{{ $selectedMonth }}"><div class="field"><label for="budget-limit">Monthly limit ({{ $user->currency }})</label><input id="budget-limit" name="limit_amount" type="number" min="0.01" step="0.01" required></div>
            <button class="button small" type="submit">Save limit</button>
        </form>
    </section>

    <section class="panel" id="goals">
        <div class="panel-header"><h2>Savings goals</h2></div>
        @forelse ($goals as $goal)
            @php($goalTarget = (float) $goal->target_amount)
            @php($goalSaved = (float) $goal->current_amount)
            @php($goalPercent = $goalTarget > 0 ? min(100, ($goalSaved / $goalTarget) * 100) : 0)
            <div class="progress-row">
                <div class="progress-row-head"><strong>{{ $goal->name }}</strong><span>{{ $user->currency }} {{ number_format($goalSaved, 2) }} / {{ number_format($goalTarget, 2) }}</span></div>
                <div class="progress"><i style="width:{{ number_format($goalPercent, 1, '.', '') }}%;background:#006a61"></i></div>
                @if ($goal->target_date)<small style="color:#68787d">Target date: {{ $goal->target_date->format('M j, Y') }}</small>@endif
                <form class="inline-form" method="POST" action="{{ route('goals.contribute', $goal) }}">@csrf
                    <div class="field"><label for="contribution-{{ $goal->id }}">Record a contribution ({{ $user->currency }})</label><input id="contribution-{{ $goal->id }}" name="amount" type="number" min="0.01" step="0.01" required></div>
                    <button class="button small" type="submit">Add</button>
                </form>
                <form method="POST" action="{{ route('goals.destroy', $goal) }}" onsubmit="return confirm('Remove this savings goal? Its recorded contribution history will stay in your records.');">@csrf @method('DELETE')<button class="link-button" type="submit">Remove goal</button></form>
            </div>
        @empty
            <p class="empty-state">Create a goal to keep an amount and target date in view.</p>
        @endforelse
        <form class="inline-form" method="POST" action="{{ route('goals.store') }}" style="margin-top:18px">@csrf
            <div class="field"><label for="goal-name">Goal name</label><input id="goal-name" name="name" maxlength="120" required placeholder="Emergency savings"></div>
            <div class="field"><label for="goal-target">Target ({{ $user->currency }})</label><input id="goal-target" name="target_amount" type="number" min="0.01" step="0.01" required></div>
            <div class="field"><label for="goal-date">Target date (optional)</label><input id="goal-date" name="target_date" type="date" min="{{ now()->toDateString() }}"></div>
            <button class="button small" type="submit">Create goal</button>
        </form>
    </section>
</div>

<section class="panel">
    <div class="panel-header"><h2>Recent records</h2><span class="tag">{{ $entries->count() }} this month</span></div>
    @if ($entries->isEmpty())
        <p class="empty-state">Your records will appear here when you add income, expenses, or savings.</p>
    @else
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Date</th><th>Type</th><th>Category</th><th>Description</th><th>Amount ({{ $user->currency }})</th><th></th></tr></thead><tbody>
        @foreach ($entries as $entry)<tr><td>{{ $entry->occurred_on->format('M j, Y') }}</td><td>{{ ucfirst($entry->type) }}</td><td><span class="tag">{{ $entry->category }}</span></td><td>{{ $entry->description }}</td><td>{{ number_format((float) $entry->amount, 2) }}</td><td><form method="POST" action="{{ route('entries.destroy', $entry) }}" onsubmit="return confirm('Remove this record?');">@csrf @method('DELETE')<button class="link-button" type="submit">Remove</button></form></td></tr>@endforeach
        </tbody></table></div>
    @endif
</section>

<div class="two-col">
    <section class="panel">
        <div class="panel-header"><div><h2>Money lessons</h2><p style="color:#68787d;font-size:10px;margin:5px 0 0">Short, general explanations to explore at your pace.</p></div><a class="text-link" href="{{ route('learning.index') }}">All lessons →</a></div>
        @foreach ($lessons->take(3) as $lesson)<p style="font-size:11px;border-bottom:1px solid #e7edee;padding:9px 0;margin:0"><span class="tag">{{ $lesson->topic }}</span> <a href="{{ route('learning.show', $lesson->slug) }}">{{ $lesson->title }}</a></p>@endforeach
    </section>
    <section class="panel">
        <div class="panel-header"><h2>Learning chat</h2><a class="text-link" href="{{ route('coach.index') }}">Open chat →</a></div>
        <p style="font-size:12px;line-height:1.7;color:#566267">Explore built-in explanations about budgets, spending, savings, and common money terms. Replies are general education, not personalized financial advice.</p>
        <a class="button secondary small" href="{{ route('coach.index') }}">Ask a question</a>
    </section>
</div>

<section class="panel">
    <div class="panel-header"><h2>Recent account activity</h2><span class="tag">Private to your account</span></div>
    @forelse ($activities as $activity)<p style="font-size:10px;color:#566267;border-bottom:1px solid #e7edee;padding:8px 0;margin:0">{{ str_replace(['.', '_'], [' ', ' '], $activity->event) }} · {{ $activity->created_at->format('M j, Y g:i a') }}</p>@empty<p class="empty-state">Your budgeting activity will appear here.</p>@endforelse
</section>
@endsection
