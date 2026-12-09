@extends('layouts.marketing')
@section('title', 'Choose a new password — Machinexas')
@section('content')
<main class="auth-shell"><section class="auth-card">
    <span class="eyebrow">Account recovery</span><h1>Choose a new password</h1><p>Use a unique password that you do not use on other sites.</p>
    @if ($errors->any())<div class="alert" role="alert"><ul class="form-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('password.update') }}">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required></div>
        <div class="field"><label for="password">New password</label><input id="password" name="password" type="password" autocomplete="new-password" required></div>
        <div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
        <button class="button" type="submit">Save new password</button>
    </form>
</section></main>
@endsection
