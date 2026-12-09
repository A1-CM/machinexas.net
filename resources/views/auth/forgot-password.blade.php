@extends('layouts.marketing')
@section('title', 'Reset your password — Machinexas')
@section('content')
<main class="auth-shell"><section class="auth-card">
    <span class="eyebrow">Account recovery</span><h1>Reset your password</h1><p>Enter your account email. If it matches, we will send you a secure reset link.</p>
    @if (session('status'))<p class="status-message">{{ session('status') }}</p>@endif
    @if ($errors->any())<div class="alert" role="alert"><ul class="form-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('password.email') }}">@csrf
        <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus></div>
        <button class="button" type="submit">Send reset link</button>
    </form>
    <p><a class="text-link" href="{{ route('login') }}">Back to sign in</a></p>
</section></main>
@endsection
