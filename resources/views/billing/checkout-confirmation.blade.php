@extends('layouts.prototype')
@section('title', 'Stripe checkout status — Machinexas')
@section('content')
<main class="min-h-screen flex items-center justify-center px-page-margin py-section">
  <section class="w-full max-w-lg bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col items-center gap-gutter-md text-center">
    <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-light-secondary-container text-light-on-secondary-container"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">check</span></span>
    @if ($selection->status === 'active')
      <h1 class="font-headline text-headline-md text-light-on-surface">Stripe test subscription active</h1>
      <p role="status" class="font-body text-body-md text-light-on-surface-variant">Stripe confirmed {{ $plan['name'] }} ({{ $selection->billing_interval }}) in test mode. No real payment was made, and Machinexas did not receive or store card details.</p>
    @elseif (in_array($selection->status, ['past_due', 'unpaid', 'incomplete', 'incomplete_expired', 'canceled', 'paused'], true))
      <h1 class="font-headline text-headline-md text-light-on-surface">Subscription status: {{ str_replace('_', ' ', $selection->status) }}</h1>
      <p role="status" class="font-body text-body-md text-light-on-surface-variant">Stripe reported {{ $selection->status }} for {{ $plan['name'] }} ({{ $selection->billing_interval }}). No card details are stored by Machinexas.</p>
    @else
      <h1 class="font-headline text-headline-md text-light-on-surface">Confirming your checkout</h1>
      <p role="status" class="font-body text-body-md text-light-on-surface-variant">Your Stripe test checkout for {{ $plan['name'] }} ({{ $selection->billing_interval }}) is awaiting payment confirmation. This page updates when Stripe sends a verified payment event. No real payment will be made.</p>
      <p class="font-body text-body-sm text-light-on-surface-variant">Current status: {{ str_replace('_', ' ', $selection->status) }}. Card details are entered on Stripe and are not stored by Machinexas.</p>
    @endif
    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Return to your workspace</a>
  </section>
</main>
@endsection
