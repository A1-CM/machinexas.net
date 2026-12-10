@extends('layouts.prototype')
@section('title', 'Reset your password — Machinexas')
@section('content')
<main class="min-h-screen flex flex-col items-center justify-center px-page-margin py-section"><div class="w-full max-w-md flex flex-col gap-gutter-lg">
  <div class="flex justify-center"><a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-sm text-light-on-surface"><span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-primary text-light-on-primary"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_balance_wallet</span></span><span class="font-title text-title-lg">machinexas.net</span></a></div>
  <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col gap-gutter-lg">
    <header class="flex flex-col gap-gutter-xs text-center"><div class="mx-auto w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center mb-gutter-xs"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">lock_reset</span></div><h1 class="font-headline text-headline-md text-light-on-surface">Reset your password</h1><p class="font-body text-body-md text-light-on-surface-variant">Enter the email for your household account and we’ll send a reset link.</p></header>
    @if (session('status'))<p role="status" class="font-body text-body-sm text-light-secondary">{{ session('status') }}</p>@endif
    @if ($errors->any())<div role="alert" class="rounded bg-light-error-container p-gutter-md font-body text-body-sm text-light-on-error-container"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-gutter-md">@csrf
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-lg text-light-on-surface">Email address</span><span class="relative flex items-center"><span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-[18px] text-light-on-surface-variant">mail</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus required placeholder="you@example.com" class="w-full rounded border border-light-outline-variant bg-light-surface pl-10 pr-gutter-md py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"></span></label>
      <button type="submit" class="w-full inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Send password reset link</button>
    </form>
    <div class="flex items-center gap-gutter-md"><div class="flex-1 h-px bg-light-outline-variant"></div><span class="font-label text-label-sm text-light-on-surface-variant">or sign in another way</span><div class="flex-1 h-px bg-light-outline-variant"></div></div>
    @include('auth.google-button', ['label' => 'Continue with Google instead'])
    <p class="text-center font-body text-body-sm text-light-on-surface-variant">Remembered it? <a href="{{ route('login') }}" class="font-label text-label-sm text-light-primary hover:underline">Back to sign in</a></p>
  </section><div class="text-center"><a href="{{ route('home') }}" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">← Back to machinexas.net</a></div>
</div></main>
@endsection
