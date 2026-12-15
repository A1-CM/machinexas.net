<div>
    <!-- The whole future lies in uncertainty: live immediately. - Seneca -->
</div>
@extends('layouts.workspace')
@section('title', 'Insights — Machinexas')
@section('page-title', 'Insights')
@section('content')
<section class="page-intro">
    <div><p class="eyebrow">Your recorded patterns</p><h2>Understand the last six months</h2><p>Monthly totals are based only on records you entered. This view describes past entries and does not forecast future income or spending.</p></div>
    <form method="GET" action="{{ route('insights.index') }}" class="inline-form month-picker"><div class="field"><label for="insights-month">Ending month</label><input id="insights-month" type="month" name="month" value="{{ $selectedMonth }}"></div><button class="button secondary small" type="submit">View range</button></form>
</section>
<section class="panel">
    <div class="panel-header"><div><h2>Monthly totals ending {{ $monthStart->format('F Y') }}</h2><p class="panel-copy">Six months, including the selected month. Amounts are in {{ $user->currency }}.</p></div></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Month</th><th>Income recorded</th><th>Expenses recorded</th><th>Savings recorded</th></tr></thead><tbody>
    @foreach ($monthlyTotals as $totals)<tr><th scope="row">{{ $totals['month']->format('F Y') }}</th><td>{{ $user->currency }} {{ number_format($totals['income'], 2) }}</td><td>{{ $user->currency }} {{ number_format($totals['expenses'], 2) }}</td><td>{{ $user->currency }} {{ number_format($totals['savings'], 2) }}</td></tr>@endforeach
    </tbody></table></div>
</section>
<section class="panel">
    <div class="panel-header"><div><h2>Expense categories for {{ $monthStart->format('F') }}</h2><p class="panel-copy">A breakdown of expenses entered for the selected month.</p></div></div>
    @if (! $hasSelectedMonthRecords || $categorySpending->isEmpty())
        <p class="empty-state">No expense records are available for {{ $monthStart->format('F Y') }}.</p>
    @else
        @php($expenseTotal = (float) $categorySpending->sum())
        @foreach ($categorySpending as $category => $amount)
            @php($percent = $expenseTotal > 0 ? min(100, ($amount / $expenseTotal) * 100) : 0)
            <div class="progress-row">
                <div class="progress-row-head"><span>{{ $category }}</span><span>{{ $user->currency }} {{ number_format($amount, 2) }}</span></div>
                <div class="progress"><i style="width:{{ number_format($percent, 1, '.', '') }}%;background:#2E4540"></i></div>
            </div>
        @endforeach
        <p class="insight-total">Total recorded expenses: <strong>{{ $user->currency }} {{ number_format($expenseTotal, 2) }}</strong></p>
    @endif
</section>
@endsection
