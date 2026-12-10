@extends('layouts.prototype')
@section('title', 'Checkout confirmed — Machinexas')
@section('content')
<main class="min-h-screen flex items-center justify-center px-page-margin py-section">
  <section class="w-full max-w-lg bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col items-center gap-gutter-md text-center">
    <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-light-secondary-container text-light-on-secondary-container"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">check</span></span>
    <h1 class="font-headline text-headline-md text-light-on-surface">Test checkout completed</h1>
    <p role="status" class="font-body text-body-md text-light-on-surface-variant">Stripe confirmed this subscription in test mode. No real payment was charged, and paid plan features are not enabled yet.</p>
    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Return to your workspace</a>
  </section>
</main>
@endsection
