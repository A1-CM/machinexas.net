@extends('layouts.prototype')
@section('title', 'Checkout is not confirmed — Machinexas')
@section('content')
<main class="min-h-screen flex items-center justify-center px-page-margin py-section">
  <section class="w-full max-w-lg bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col items-center gap-gutter-md text-center">
    <h1 class="font-headline text-headline-md text-light-on-surface">Checkout is not confirmed</h1>
    <p role="status" class="font-body text-body-md text-light-on-surface-variant">Stripe has not confirmed a completed test payment for this session. No plan was activated.</p>
    <a href="{{ route('home') }}#pricing" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Return to pricing</a>
  </section>
</main>
@endsection
