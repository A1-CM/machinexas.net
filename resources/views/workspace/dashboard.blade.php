@extends('layouts.marketing')
@section('title', 'Your workspace — Machinexas')
@section('content')
<main class="auth-shell"><section class="auth-card">
    <span class="eyebrow">Your private workspace</span><h1>Welcome to Machinexas</h1>
    <p>Your account is ready. The budgeting workspace is being prepared, and your records will be available here as the next product pieces are added.</p>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="button secondary" type="submit">Sign out</button></form>
</section></main>
@endsection
