@extends('layouts.workspace')
@section('title', 'Administration — Machinexas')
@section('page-title', 'Platform administration')
@section('content')
<p style="font-size:12px;color:#566267;line-height:1.7">Manage account roles and educational content for the Machinexas platform.</p>
<div class="stats-grid">
    <article class="stat-card"><small>Accounts</small><strong>{{ number_format($userCount) }}</strong></article>
    <article class="stat-card"><small>Content administrators</small><strong>{{ number_format($administratorCount) }}</strong></article>
    <article class="stat-card"><small>Published lessons</small><strong>{{ number_format($publishedLessons) }}</strong></article>
    <article class="stat-card"><small>Draft lessons</small><strong>{{ number_format($draftLessons) }}</strong></article>
</div>
<div class="feature-grid" style="margin-top:16px">
    <article class="feature-card"><span class="feature-icon" aria-hidden="true">◎</span><h3>Account access</h3><p>Review registered accounts and grant or remove content administrator access. The last administrator cannot remove their own access.</p><p><a class="text-link" href="{{ route('admin.users.index') }}">Manage accounts →</a></p></article>
    <article class="feature-card"><span class="feature-icon" aria-hidden="true">▤</span><h3>Learning content</h3><p>Create, edit, publish, and archive general financial education lessons.</p><p><a class="text-link" href="{{ route('admin.lessons.index') }}">Manage lessons →</a></p></article>
    <article class="feature-card"><span class="feature-icon" aria-hidden="true">↗</span><h3>Product boundaries</h3><p>Bank connections, payment processing, and external AI providers are not enabled. Financial summaries use only user-entered records.</p></article>
</div>
@endsection
