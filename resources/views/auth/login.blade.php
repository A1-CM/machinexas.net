@extends('layouts.marketing')
@section('title', 'Sign in — Machinexas')
@section('content')
<main class="auth-shell"><section class="auth-card">
    <span class="eyebrow">Welcome back</span><h1>Sign in to your workspace</h1><p>Pick up where you left off with your personal budget and learning notes.</p>
    @if (session('status'))<p class="status-message">{{ session('status') }}</p>@endif
    @if ($errors->any())<div class="alert" role="alert"><ul class="form-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('login.store') }}">@csrf
        <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus></div>
        <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
        <div class="field"><label><input type="checkbox" name="remember" value="1"> Keep me signed in on this device</label></div>
        <button class="button" type="submit">Sign in</button>
    </form>
    <p><a class="text-link" href="{{ route('password.request') }}">Forgot your password?</a></p>
    <p>New to Machinexas? <a class="text-link" href="{{ route('register') }}">Create an account</a></p>
</section></main>
@endsection
