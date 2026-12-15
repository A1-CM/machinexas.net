<div>
    <!-- Walk as if you are kissing the Earth with your feet. - Thich Nhat Hanh -->
</div>
@extends('layouts.workspace')
@section('title', 'Savings goals — Machinexas')
@section('page-title', 'Savings goals')
@section('content')
<section class="page-intro">
    <div><p class="eyebrow">Your targets</p><h2>Build toward goals at your pace</h2><p>Track amounts you plan to save. Contributions are recorded as savings entries in {{ $user->currency }}.</p></div>
</section>
<section class="panel">
    <div class="panel-header"><div><h2>Your goals</h2><p class="panel-copy">Progress reflects contributions you have recorded.</p></div></div>
    @forelse ($goals as $goal)
        @php($target = (float) $goal->target_amount)
        @php($saved = (float) $goal->current_amount)
        @php($percent = $target > 0 ? min(100, ($saved / $target) * 100) : 0)
        <article class="goal-card">
            <div class="progress-row-head"><h3>{{ $goal->name }}</h3><span>{{ $user->currency }} {{ number_format($saved, 2) }} saved of {{ number_format($target, 2) }}</span></div>
            <div class="progress"><i style="width:{{ number_format($percent, 1, '.', '') }}%;background:#408175"></i></div>
            @if ($goal->target_date)<p class="budget-note">Target date: {{ $goal->target_date->format('M j, Y') }}</p>@endif
            <div class="goal-actions">
                <form class="inline-form" method="POST" action="{{ route('goals.contribute', $goal) }}">@csrf
                    <div class="field"><label for="contribution-{{ $goal->id }}">Record a contribution ({{ $user->currency }})</label><input id="contribution-{{ $goal->id }}" name="amount" type="number" min="0.01" max="999999999.99" step="0.01" required></div>
                    <button class="button small" type="submit">Add contribution</button>
                </form>
                <form method="POST" action="{{ route('goals.destroy', $goal) }}" onsubmit="return confirm('Remove this savings goal? Its recorded contribution history will stay in your records.');">@csrf @method('DELETE')<button class="link-button" type="submit">Remove goal</button></form>
            </div>
        </article>
    @empty
        <p class="empty-state">You have not created a savings goal yet. Add one below when you have a target you want to track.</p>
    @endforelse
</section>
<section class="panel">
    <div class="panel-header"><div><h2>Create a goal</h2><p class="panel-copy">You can add or change contributions as your plans evolve.</p></div></div>
    <form class="inline-form" method="POST" action="{{ route('goals.store') }}">@csrf
        <div class="field"><label for="goal-name">Goal name</label><input id="goal-name" name="name" maxlength="120" required placeholder="Emergency savings"></div>
        <div class="field"><label for="goal-target">Target amount ({{ $user->currency }})</label><input id="goal-target" name="target_amount" type="number" min="0.01" max="999999999.99" step="0.01" required></div>
        <div class="field"><label for="goal-date">Target date (optional)</label><input id="goal-date" name="target_date" type="date" min="{{ now()->toDateString() }}"></div>
        <button class="button small" type="submit">Create goal</button>
    </form>
</section>
@endsection
