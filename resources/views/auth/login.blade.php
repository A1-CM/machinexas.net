@extends('layouts.prototype')
@section('title', 'Sign in — Machinexas')
@section('content')
<main class="min-h-screen flex flex-col items-center justify-center px-page-margin py-section">
  <div class="w-full max-w-md flex flex-col gap-gutter-lg">
    <div class="flex justify-center">
      <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-sm text-light-on-surface">
        <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-primary text-light-on-primary"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_balance_wallet</span></span>
        <span class="font-title text-title-lg">machinexas.net</span>
      </a>
    </div>
    <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col gap-gutter-lg">
      <header class="flex flex-col gap-gutter-xs text-center">
        <h1 class="font-headline text-headline-md text-light-on-surface">Welcome back</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Sign in to your household AI coach and live budget.</p>
      </header>
      @if (session('status'))<p role="status" class="font-body text-body-sm text-light-secondary">{{ session('status') }}</p>@endif
      @if ($errors->any())<div role="alert" class="rounded bg-light-error-container p-gutter-md font-body text-body-sm text-light-on-error-container"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
      @include('auth.google-button', ['label' => 'Continue with Google'])
      <div class="flex items-center gap-gutter-md"><div class="flex-1 h-px bg-light-outline-variant"></div><span class="font-label text-label-sm text-light-on-surface-variant">or sign in with email</span><div class="flex-1 h-px bg-light-outline-variant"></div></div>
      <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-gutter-md">@csrf
        <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-lg text-light-on-surface">Email address</span><span class="relative flex items-center"><span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-[18px] text-light-on-surface-variant">mail</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus required placeholder="you@example.com" class="w-full rounded border border-light-outline-variant bg-light-surface pl-10 pr-gutter-md py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"></span></label>
        <div class="flex flex-col gap-gutter-xs"><div class="flex items-center justify-between"><label for="login-password" class="font-label text-label-lg">Password</label><a href="{{ route('password.request') }}" class="font-label text-label-sm text-light-primary hover:underline">Forgot password?</a></div><span class="relative flex items-center"><span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-[18px] text-light-on-surface-variant">lock</span><input id="login-password" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password" class="w-full rounded border border-light-outline-variant bg-light-surface pl-10 pr-11 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"><button type="button" onclick="toggleAuthPassword('login-password', this)" aria-label="Show password" class="absolute right-3 text-light-on-surface-variant hover:text-light-on-surface"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span></button></span></div>
        <label class="inline-flex items-center gap-gutter-sm font-body text-body-sm text-light-on-surface-variant"><input type="checkbox" name="remember" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">Keep me signed in on this device</label>
        <button type="submit" class="w-full inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Sign in to workspace</button>
      </form>
      <p class="font-body text-body-sm text-light-on-surface-variant text-center">New to machinexas.net? <a href="{{ route('register') }}" class="font-label text-label-sm text-light-primary hover:underline">Create a free account</a></p>
    </section>
    <div class="text-center"><a href="{{ route('home') }}" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">← Back to machinexas.net</a></div>
  </div>
</main>
<script>
  function toggleAuthPassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('.material-symbols-outlined');
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
    icon.textContent = isPassword ? 'visibility_off' : 'visibility';
  }
</script>
@endsection
