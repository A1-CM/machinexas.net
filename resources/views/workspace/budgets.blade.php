<div>
    <!-- He who is contented is rich. - Laozi -->
</div>
@extends('layouts.workspace')
@section('title', 'Budgets — Machinexas')
@section('page-title', 'Budgets')
@section('content')
<section class="page-intro">
    <div><p class="eyebrow">Monthly planning</p><h2>Category budgets</h2><p>Compare each limit with expenses you have entered for that month. These totals update when you add or remove records.</p></div>
    <form method="GET" action="{{ route('budgets.index') }}" class="inline-form month-picker"><div class="field"><label for="budget-month">Choose a month</label><input id="budget-month" type="month" name="month" value="{{ $selectedMonth }}"></div><button class="button secondary small" type="submit">View month</button></form>
</section>
<section class="panel">
    <div class="panel-header"><div><h2>{{ $monthStart->format('F Y') }} limits</h2><p class="panel-copy">All amounts are shown in {{ $user->currency }}.</p></div></div>
    @forelse ($budgets as $budget)
        @php($spent = (float) ($spendingByCategory[$budget->category] ?? 0))
        @php($limit = (float) $budget->limit_amount)
        @php($percent = $limit > 0 ? min(100, ($spent / $limit) * 100) : 0)
        <div class="progress-row budget-card">
            <div class="progress-row-head"><strong>{{ $budget->category }}</strong><span>{{ $user->currency }} {{ number_format($spent, 2) }} spent of {{ number_format($limit, 2) }}</span></div>
            <div class="progress"><i style="width:{{ number_format($percent, 1, '.', '') }}%;background:{{ $spent > $limit ? '#B45309' : '#2E4540' }}"></i></div>
            @if ($spent > $limit)<small class="budget-note">{{ $user->currency }} {{ number_format($spent - $limit, 2) }} above the limit</small>@else<small class="budget-note">{{ $user->currency }} {{ number_format($limit - $spent, 2) }} remaining</small>@endif
        </div>
    @empty
        <p class="empty-state">No limits set for {{ $monthStart->format('F') }}. Add a category limit below to compare it with recorded expenses.</p>
    @endforelse
</section>
<section class="panel">
    <div class="panel-header"><div><h2>Set a category limit</h2><p class="panel-copy">Saving a limit for an existing category and month updates that limit.</p></div></div>
    <form class="inline-form" method="POST" action="{{ route('budgets.store') }}">@csrf
        <div class="field"><label for="budget-category">Expense category</label><select name="category" id="budget-category" required>@foreach ($expenseCategories as $category)<option value="{{ $category }}">{{ $category }}</option>@endforeach</select></div>
        <input type="hidden" name="month" value="{{ $selectedMonth }}">
        <div class="field"><label for="budget-limit">Monthly limit ({{ $user->currency }})</label><input id="budget-limit" name="limit_amount" type="number" min="0.01" max="999999999.99" step="0.01" required></div>
        <button class="button small" type="submit">Save limit</button>
    </form>
</section>
@endsection
