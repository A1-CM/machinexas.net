@extends('layouts.marketing')
@section('title', 'Create your account — Machinexas')
@section('content')
<main class="auth-shell"><section class="auth-card">
    <span class="eyebrow">A fresh start</span><h1>Create your account</h1><p>Your budget stays private to your account. Start with a few records and build from there.</p>
    @if ($errors->any())<div class="alert" role="alert"><ul class="form-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('register.store') }}">@csrf
        <div class="field"><label for="name">Your name</label><input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="120" required autofocus></div>
        <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>
        <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="new-password" required></div>
        <div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
        <button class="button" type="submit">Create free account</button>
    </form>
    <p>Already have an account? <a class="text-link" href="{{ route('login') }}">Sign in</a></p>
</section></main>
@endsection
