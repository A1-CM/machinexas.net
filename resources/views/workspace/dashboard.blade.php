@extends('layouts.workspace')
@section('title', 'Your money overview — Machinexas')
@section('page-title', 'Your money overview')
@section('content')
<div class="panel-header"><p style="margin:0;color:#566267;font-size:12px">Amounts in {{ $user->currency }}</p><form method="GET" action="{{ route('dashboard') }}" class="inline-form"><div class="field"><label for="report-month">Review a month</label><input id="report-month" type="month" name="month" value="{{ $selectedMonth }}"></div><button class="button secondary small" type="submit">Show month</button><a class="button secondary small" href="{{ route('settings.index') }}">Preferences</a></form></div>

<div class="grid grid-cols-1 xl:grid-cols-12 border border-light-outline-variant bg-light-surface-container-lowest rounded-lg overflow-hidden min-h-[680px]">
    <section id="coach" class="xl:col-span-7 flex flex-col border-b xl:border-b-0 xl:border-r border-light-outline-variant">
        <header class="px-gutter-lg py-gutter-md border-b border-light-outline-variant flex items-center justify-between gap-gutter-md">
            <div><h2 class="font-title text-title-lg m-0">Household AI Coach</h2><p class="font-body text-body-sm text-light-on-surface-variant m-0">General financial education for everyday money questions</p></div>
            <a class="button secondary small" href="{{ route('coach.index') }}">Open learning chat</a>
        </header>
        <div class="p-gutter-lg flex flex-col gap-gutter-md flex-1 overflow-y-auto" aria-live="polite">
            @forelse ($messages->take(-8) as $message)
                <article class="{{ $message->role === 'user' ? 'self-end max-w-xl bg-light-primary text-light-on-primary' : 'self-start max-w-2xl bg-light-surface-container-low border border-light-outline-variant text-light-on-surface' }} rounded-md px-gutter-md py-3">
                    <p class="font-body text-body-md m-0">{{ $message->content }}</p>
                </article>
            @empty
                <div class="self-start max-w-2xl bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-md">
                    <p class="font-body text-body-md m-0">Hi {{ $user->name }}. Ask about budgeting, saving, income, expenses, or common money terms. Your question and recent chat context may be sent to Groq when AI is configured. Replies are general education, not individualized financial advice.</p>
                </div>
            @endforelse
        </div>
        <div class="p-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap gap-gutter-sm"><a href="{{ route('coach.index') }}" class="px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-sm">Explain a budget</a><a href="{{ route('learning.index') }}" class="px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-sm">Explore money lessons</a></div>
            <form method="POST" action="{{ route('coach.messages.store') }}" class="flex items-center gap-gutter-sm">@csrf<input type="hidden" name="return_to" value="dashboard"><label class="sr-only" for="dashboard-coach-message">Ask a money question</label><input id="dashboard-coach-message" name="message" maxlength="1000" required placeholder="Ask about a budget, a goal, or a money term…" class="flex-1 rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"><button type="submit" class="button small">Send</button></form>
        </div>
    </section>
    <aside class="xl:col-span-5 p-gutter-lg bg-light-surface-container-low flex flex-col gap-gutter-lg">
        <div class="grid grid-cols-2 gap-gutter-md">
            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md"><span class="font-label text-label-sm text-light-on-surface-variant">Recorded income</span><p class="font-mono text-mono-lg tabular-nums my-gutter-xs">{{ $user->currency }} {{ number_format((float) $income, 2) }}</p><span class="font-body text-body-sm text-light-secondary">{{ $monthStart->format('F') }}</span></article>
            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md"><span class="font-label text-label-sm text-light-on-surface-variant">Unassigned</span><p class="font-mono text-mono-lg tabular-nums my-gutter-xs">{{ $user->currency }} {{ number_format((float) $remaining, 2) }}</p><span class="font-body text-body-sm text-light-on-surface-variant">From recorded income</span></article>
        </div>
        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
            <header class="flex items-center justify-between"><h2 class="font-title text-title-lg m-0">{{ $monthStart->format('F') }} categories</h2><span class="font-label text-label-sm text-light-on-surface-variant">Recorded totals</span></header>
            @forelse ($budgets as $budget)
                @php($spent = (float) ($spendingByCategory[$budget->category] ?? 0)) @php($limit = (float) $budget->limit_amount) @php($percent = $limit > 0 ? min(100, ($spent / $limit) * 100) : 0)
                <div class="flex flex-col gap-gutter-xs"><div class="flex items-center justify-between gap-gutter-sm"><span class="font-label text-label-sm">{{ $budget->category }}</span><span class="font-mono text-mono-md tabular-nums">{{ $user->currency }} {{ number_format($spent, 0) }} / {{ number_format($limit, 0) }}</span></div><div class="w-full h-2 rounded-full bg-light-surface-container overflow-hidden"><div class="h-full rounded-full {{ $percent >= 100 ? 'bg-warning' : 'bg-light-primary' }}" style="width:{{ number_format($percent, 1, '.', '') }}%"></div></div></div>
            @empty
                <p class="font-body text-body-sm text-light-on-surface-variant m-0">Add category limits below to compare them with your recorded expenses.</p>
            @endforelse
            <a href="#budgets" class="font-label text-label-sm text-light-primary">Manage category budgets ↓</a>
        </article>
        @if ($goals->isNotEmpty())
            @php($featuredGoal = $goals->first()) @php($goalTarget = (float) $featuredGoal->target_amount) @php($goalSaved = (float) $featuredGoal->current_amount) @php($goalPercent = $goalTarget > 0 ? min(100, ($goalSaved / $goalTarget) * 100) : 0)
            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm"><h2 class="font-title text-title-md m-0">{{ $featuredGoal->name }}</h2><p class="font-mono text-mono-lg text-light-secondary tabular-nums m-0">{{ $user->currency }} {{ number_format($goalSaved, 0) }} <span class="font-body text-body-sm text-light-on-surface-variant">/ {{ number_format($goalTarget, 0) }}</span></p><div class="w-full h-2 rounded-full bg-light-surface-container overflow-hidden"><div class="h-full bg-light-secondary rounded-full" style="width:{{ number_format($goalPercent, 1, '.', '') }}%"></div></div><a href="#goals" class="font-label text-label-sm text-light-primary">View savings goals ↓</a></article>
        @endif
        <a href="{{ route('learning.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs hover:border-light-primary"><span class="font-label text-label-sm text-light-primary">Money lessons</span><h3 class="font-title text-title-md text-light-on-surface m-0">Learn at your own pace</h3><p class="font-body text-body-sm text-light-on-surface-variant m-0">Short, general explanations of everyday financial topics.</p></a>
    </aside>
</div>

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
        <p style="font-size:12px;line-height:1.7;color:#566267">Explore explanations about budgets, spending, savings, and common money terms. Questions and recent chat context may be sent to Groq when AI is configured. Replies are general education, not personalized financial advice.</p>
        <a class="button secondary small" href="{{ route('coach.index') }}">Ask a question</a>
    </section>
</div>

<section class="panel">
    <div class="panel-header"><h2>Recent account activity</h2><span class="tag">Private to your account</span></div>
    @forelse ($activities as $activity)<p style="font-size:10px;color:#566267;border-bottom:1px solid #e7edee;padding:8px 0;margin:0">{{ str_replace(['.', '_'], [' ', ' '], $activity->event) }} · {{ $activity->created_at->format('M j, Y g:i a') }}</p>@empty<p class="empty-state">Your budgeting activity will appear here.</p>@endforelse
</section>
@endsection
