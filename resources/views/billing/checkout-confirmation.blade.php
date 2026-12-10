@extends('layouts.prototype')
@section('title', 'Plan selection saved — Machinexas')
@section('content')
<main class="min-h-screen flex items-center justify-center px-page-margin py-section">
  <section class="w-full max-w-lg bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col items-center gap-gutter-md text-center">
    <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-light-secondary-container text-light-on-secondary-container"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">check</span></span>
    @if ($selection->status === 'test_completed')
      <h1 class="font-headline text-headline-md text-light-on-surface">Test checkout completed</h1>
      <p role="status" class="font-body text-body-md text-light-on-surface-variant">{{ $plan['name'] }} ({{ $selection->billing_interval }}) passed the local card-format check. No payment was processed, card data was not saved, and plan access did not change.</p>
    @else
      <h1 class="font-headline text-headline-md text-light-on-surface">Your plan selection is saved</h1>
      <p role="status" class="font-body text-body-md text-light-on-surface-variant">{{ $plan['name'] }} ({{ $selection->billing_interval }}) has been recorded for your account. No payment was processed, and your current plan access has not changed.</p>
      <p class="font-body text-body-sm text-light-on-surface-variant">Your selection is saved in your account for future reference.</p>
    @endif
    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Return to your workspace</a>
  </section>
</main>
@endsection
