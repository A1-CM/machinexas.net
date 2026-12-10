@extends('layouts.prototype')
@section('title', 'Checkout canceled — Machinexas')
@section('content')
<main class="min-h-screen flex items-center justify-center px-page-margin py-section">
  <section class="w-full max-w-lg bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col items-center gap-gutter-md text-center">
    <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-light-surface-container text-light-on-surface-variant"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">close</span></span>
    <h1 class="font-headline text-headline-md text-light-on-surface">Checkout canceled</h1>
    <p class="font-body text-body-md text-light-on-surface-variant">No payment was charged. You can return to the pricing options whenever you’re ready.</p>
    <a href="{{ route('home') }}#pricing" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">View plans</a>
  </section>
</main>
@endsection
