<div>
    <!-- Breathing in, I calm body and mind. Breathing out, I smile. - Thich Nhat Hanh -->
</div>
@extends('layouts.workspace')
@section('title', 'Activity — Machinexas')
@section('page-title', 'Activity')
@section('content')
<section class="page-intro">
    <div><p class="eyebrow">Record history</p><h2>See what you have entered</h2><p>Browse your saved income, expenses, and savings. Use filters to narrow the list.</p></div>
</section>
<section class="panel">
    <form method="GET" action="{{ route('activity.index') }}" class="inline-form activity-filters">
        <div class="field"><label for="activity-month">Month</label><input id="activity-month" type="month" name="month" value="{{ $month }}"></div>
        <div class="field"><label for="activity-type">Type</label><select id="activity-type" name="type"><option value="">All types</option><option value="income" @selected($type === 'income')>Income</option><option value="expense" @selected($type === 'expense')>Expense</option><option value="savings" @selected($type === 'savings')>Savings</option></select></div>
        <div class="field"><label for="activity-category">Category</label><select id="activity-category" name="category"><option value="">All categories</option>@foreach ($categories as $item)<option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>@endforeach</select></div>
        <button class="button secondary small" type="submit">Apply filters</button>
        <a class="text-link" href="{{ route('activity.index') }}">Clear</a>
    </form>
</section>
<section class="panel">
    <div class="panel-header"><div><h2>Record history</h2><p class="panel-copy">Most recent records appear first. Your account currency is {{ $user->currency }}.</p></div><span class="tag">{{ $entries->total() }} records</span></div>
    @if ($entries->isEmpty())
        <p class="empty-state">No records match these filters. Try a different month or clear the filters.</p>
    @else
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Date</th><th>Type</th><th>Category</th><th>Description</th><th>Amount ({{ $user->currency }})</th></tr></thead><tbody>
        @foreach ($entries as $entry)<tr><td>{{ $entry->occurred_on->format('M j, Y') }}</td><td>{{ ucfirst($entry->type) }}</td><td><span class="tag">{{ $entry->category }}</span></td><td>{{ $entry->description }}</td><td>{{ number_format((float) $entry->amount, 2) }}</td></tr>@endforeach
        </tbody></table></div>
        {{ $entries->links() }}
    @endif
</section>
@endsection
