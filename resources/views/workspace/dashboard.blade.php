@extends('layouts.workspace')
@section('title', 'Your money overview — Machinexas')
@section('page-title', 'Your money overview')
@section('content')
<section class="page-intro">
    <div>
        <p class="eyebrow">Monthly overview</p>
        <h2>{{ $monthStart->format('F Y') }}</h2>
        <p>These totals come from records you entered. Balance is recorded income minus expenses and savings for this month.</p>
    </div>
    <form method="GET" action="{{ route('dashboard') }}" class="inline-form month-picker">
        <div class="field"><label for="overview-month">Choose a month</label><input id="overview-month" type="month" name="month" value="{{ $selectedMonth }}"></div>
        <button class="button secondary small" type="submit">View month</button>
    </form>
</section>

<div class="stats-grid overview-stats">
    <article class="stat-card"><small>Recorded income</small><strong>{{ $user->currency }} {{ number_format((float) $income, 2) }}</strong></article>
    <article class="stat-card"><small>Recorded expenses</small><strong>{{ $user->currency }} {{ number_format((float) $expenses, 2) }}</strong></article>
    <article class="stat-card"><small>Recorded savings</small><strong>{{ $user->currency }} {{ number_format((float) $savings, 2) }}</strong></article>
    <article class="stat-card"><small>Recorded balance</small><strong>{{ $user->currency }} {{ number_format((float) $remaining, 2) }}</strong></article>
</div>

<div class="workspace-overview-grid">
    <section class="panel overview-panel">
        <div class="panel-header">
            <div><h2>Budget check-in</h2><p class="panel-copy">Recorded expenses compared with your {{ $monthStart->format('F') }} limits.</p></div>
            <a class="text-link" href="{{ route('budgets.index', ['month' => $selectedMonth]) }}">View budgets</a>
        </div>
        @forelse ($budgets as $budget)
            @php($spent = (float) ($spendingByCategory[$budget->category] ?? 0))
            @php($limit = (float) $budget->limit_amount)
            @php($percent = $limit > 0 ? min(100, ($spent / $limit) * 100) : 0)
            <div class="progress-row">
                <div class="progress-row-head"><span>{{ $budget->category }}</span><span>{{ $user->currency }} {{ number_format($spent, 2) }} / {{ number_format($limit, 2) }}</span></div>
                <div class="progress"><i style="width:{{ number_format($percent, 1, '.', '') }}%;background:{{ $spent > $limit ? '#B45309' : '#2E4540' }}"></i></div>
                @if ($spent > $limit)<small class="budget-note">{{ $user->currency }} {{ number_format($spent - $limit, 2) }} above this limit</small>@else<small class="budget-note">{{ $user->currency }} {{ number_format($limit - $spent, 2) }} remaining</small>@endif
            </div>
        @empty
            <div class="empty-state"><p>You have no category limits for this month yet.</p><a href="{{ route('budgets.index', ['month' => $selectedMonth]) }}">Set up a monthly budget</a></div>
        @endforelse
    </section>

    <section class="panel overview-panel">
        <div class="panel-header"><div><h2>Savings goals</h2><p class="panel-copy">Your current targets and progress.</p></div><a class="text-link" href="{{ route('goals.index') }}">View goals</a></div>
        @forelse ($goals->take(3) as $goal)
            @php($target = (float) $goal->target_amount)
            @php($saved = (float) $goal->current_amount)
            @php($percent = $target > 0 ? min(100, ($saved / $target) * 100) : 0)
            <div class="progress-row">
                <div class="progress-row-head"><strong>{{ $goal->name }}</strong><span>{{ $user->currency }} {{ number_format($saved, 2) }} / {{ number_format($target, 2) }}</span></div>
                <div class="progress"><i style="width:{{ number_format($percent, 1, '.', '') }}%;background:#408175"></i></div>
                @if ($goal->target_date)<small class="budget-note">Target date: {{ $goal->target_date->format('M j, Y') }}</small>@endif
            </div>
        @empty
            <div class="empty-state"><p>You have no savings goals yet.</p><a href="{{ route('goals.index') }}">Create a savings goal</a></div>
        @endforelse
    </section>
</div>

<section class="panel">
    <div class="panel-header"><div><h2>Recent records</h2><p class="panel-copy">Your latest entries for {{ $monthStart->format('F') }}.</p></div><a class="text-link" href="{{ route('activity.index', ['month' => $selectedMonth]) }}">See all activity</a></div>
    @if ($entries->isEmpty())
        <div class="empty-state"><p>No records are saved for this month.</p><a href="{{ route('records.index') }}">Add your first record</a></div>
    @else
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Date</th><th>Type</th><th>Category</th><th>Description</th><th>Amount ({{ $user->currency }})</th></tr></thead><tbody>
        @foreach ($entries as $entry)<tr><td>{{ $entry->occurred_on->format('M j, Y') }}</td><td>{{ ucfirst($entry->type) }}</td><td><span class="tag">{{ $entry->category }}</span></td><td>{{ $entry->description }}</td><td>{{ number_format((float) $entry->amount, 2) }}</td></tr>@endforeach
        </tbody></table></div>
    @endif
    <a class="button secondary small overview-action" href="{{ route('records.index') }}">Add or manage records</a>
</section>

<div class="workspace-overview-grid">
    <section class="panel overview-panel">
        <div class="panel-header"><div><h2>Money Coach</h2><p class="panel-copy">Ask general questions about budgeting and everyday money topics.</p></div></div>
        <p class="privacy-note">Your Coach conversation is separate from your financial records. It does not receive your account balances, budgets, or goals.</p>
        <a class="button small" href="{{ route('coach.index') }}">Open Money Coach</a>
    </section>
    <section class="panel overview-panel">
        <div class="panel-header"><div><h2>Learn at your own pace</h2><p class="panel-copy">Short, general explanations of everyday financial topics.</p></div><a class="text-link" href="{{ route('learning.index') }}">All lessons</a></div>
        @forelse ($lessons as $lesson)
            <p class="lesson-row"><span class="tag">{{ $lesson->topic }}</span> <a href="{{ route('learning.show', $lesson->slug) }}">{{ $lesson->title }}</a></p>
        @empty
            <p class="empty-state">New money lessons will appear here when available.</p>
        @endforelse
    </section>
</div>
@endsection
