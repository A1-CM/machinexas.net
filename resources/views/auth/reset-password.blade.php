@extends('layouts.prototype')
@section('title', 'Choose a new password — Machinexas')
@section('content')
<main class="min-h-screen flex flex-col items-center justify-center px-page-margin py-section"><div class="w-full max-w-md flex flex-col gap-gutter-lg">
  <div class="flex justify-center"><a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-sm text-light-on-surface"><span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-primary text-light-on-primary"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_balance_wallet</span></span><span class="font-title text-title-lg">machinexas.net</span></a></div>
  <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col gap-gutter-lg">
    <header class="flex flex-col gap-gutter-xs text-center"><h1 class="font-headline text-headline-md text-light-on-surface">Choose a new password</h1><p class="font-body text-body-md text-light-on-surface-variant">Use a unique password that you do not use on other sites.</p></header>
    @if ($errors->any())<div role="alert" class="rounded bg-light-error-container p-gutter-md font-body text-body-sm text-light-on-error-container"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-gutter-md">@csrf<input type="hidden" name="token" value="{{ $token }}">
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-lg">Email address</span><input name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required class="w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-lg">New password</span><input name="password" type="password" autocomplete="new-password" required class="w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-lg">Confirm new password</span><input name="password_confirmation" type="password" autocomplete="new-password" required class="w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"></label>
      <button type="submit" class="w-full inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Save new password</button>
    </form>
  </section><div class="text-center"><a href="{{ route('login') }}" class="font-label text-label-sm text-light-on-surface-variant hover:text-light-primary">← Back to Sign In</a></div>
</div></main>
@endsection
