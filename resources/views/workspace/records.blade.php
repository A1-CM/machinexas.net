<div>
    <!-- Very little is needed to make a happy life. - Marcus Aurelius -->
</div>
@extends('layouts.workspace')
@section('title', 'Records — Machinexas')
@section('page-title', 'Records')
@section('content')
<section class="page-intro">
    <div><p class="eyebrow">Your entries</p><h2>Keep your records up to date</h2><p>Add income, expenses, or savings you want to track. Amounts use {{ $user->currency }} and are entered manually.</p></div>
</section>
<section class="panel">
    <div class="panel-header"><div><h2>Add a record</h2><p class="panel-copy">Choose the type, add a short description, and enter the amount and date.</p></div></div>
    @include('workspace.partials.entry-form')
</section>
<section class="panel">
    <div class="panel-header"><div><h2>Recent records</h2><p class="panel-copy">Showing the latest entries in your account.</p></div><a class="text-link" href="{{ route('activity.index') }}">Filter activity</a></div>
    @if ($entries->isEmpty())
        <p class="empty-state">No records yet. Add an income, expense, or savings entry above to get started.</p>
    @else
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Date</th><th>Type</th><th>Category</th><th>Description</th><th>Amount ({{ $user->currency }})</th><th></th></tr></thead><tbody>
        @foreach ($entries as $entry)<tr><td>{{ $entry->occurred_on->format('M j, Y') }}</td><td>{{ ucfirst($entry->type) }}</td><td><span class="tag">{{ $entry->category }}</span></td><td>{{ $entry->description }}</td><td>{{ number_format((float) $entry->amount, 2) }}</td><td><form method="POST" action="{{ route('entries.destroy', $entry) }}" onsubmit="return confirm('Remove this record?');">@csrf @method('DELETE')<button class="link-button" type="submit">Remove</button></form></td></tr>@endforeach
        </tbody></table></div>
        {{ $entries->links() }}
    @endif
</section>
@endsection
