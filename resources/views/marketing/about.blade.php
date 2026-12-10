@extends('layouts.prototype')

@section('title', 'About Machinexas — clearer money habits for everyday life')
@section('description', 'Meet Machinexas, the financial education and budgeting company founded by Juliana Perera.')

@section('content')
<div class="min-h-screen">
  @include('marketing.partials.header')
  <main>
    <section class="mx-auto grid max-w-[1200px] items-center gap-12 px-page-margin py-16 lg:grid-cols-2 lg:py-24">
      <div class="flex flex-col items-start gap-5">
        <span class="font-label text-label-sm uppercase tracking-[.14em] text-light-secondary">About Machinexas</span>
        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">Money tools should make life feel <em class="text-light-primary">clearer.</em></h1>
        <p class="max-w-xl font-body text-body-lg leading-8 text-light-on-surface-variant">Machinexas makes everyday budgeting and financial learning more approachable with a simple workspace, practical lessons, and an AI learning guide for general questions.</p>
        <a href="{{ route('product') }}" class="hero-cta inline-flex items-center justify-center rounded bg-light-primary px-6 py-3 font-label text-label-lg text-light-on-primary">Discover Machinexas Compass</a>
      </div>
      <figure class="overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
        <img src="{{ asset('images/team-collaboration.png') }}" alt="Illustrative image of colleagues collaborating around a table" class="h-[340px] w-full object-cover md:h-[440px]">
        <figcaption class="px-4 py-3 font-body text-body-sm text-light-on-surface-variant">Illustrative image, not a photograph of Machinexas staff.</figcaption>
      </figure>
    </section>

    <section class="border-y border-light-outline-variant bg-light-primary py-14 text-light-on-primary">
      <div class="mx-auto grid max-w-[1100px] gap-10 px-page-margin md:grid-cols-2">
        <article>
          <p class="font-label text-label-sm uppercase tracking-[.14em] text-light-on-primary-container">Our mission</p>
          <h2 class="mt-3 font-headline text-headline-md">Make everyday money learning feel understandable and useful.</h2>
          <p class="mt-4 max-w-lg font-body text-body-md leading-7 text-light-on-primary-container">We help people organize the information they choose to enter, build budgeting habits, and explore common financial concepts with plain-language guidance.</p>
        </article>
        <article class="border-t border-light-on-primary/25 pt-8 md:border-l md:border-t-0 md:pl-10 md:pt-0">
          <p class="font-label text-label-sm uppercase tracking-[.14em] text-light-on-primary-container">Our vision</p>
          <h2 class="mt-3 font-headline text-headline-md">A world where people can take the next money step with more confidence.</h2>
          <p class="mt-4 max-w-lg font-body text-body-md leading-7 text-light-on-primary-container">We see financial education as a steady practice: small steps, clear context, and tools that respect each person’s choices and circumstances.</p>
        </article>
      </div>
    </section>

    <section class="mx-auto max-w-[1100px] px-page-margin py-section">
      <div class="grid gap-12 lg:grid-cols-[.85fr_1.15fr]">
        <div>
          <p class="font-label text-label-sm text-light-secondary">Why Machinexas</p>
          <h2 class="mt-3 font-headline text-headline-lg text-light-on-surface">Clarity, control, and honest limits.</h2>
        </div>
        <div class="grid gap-7 sm:grid-cols-2">
          <article class="border-t-2 border-light-primary pt-4"><h3 class="font-title text-title-lg">You stay in control</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Records are entered by you. There is no automatic bank connection in the current workspace.</p></article>
          <article class="border-t-2 border-light-secondary pt-4"><h3 class="font-title text-title-lg">Learn as you go</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Short lessons and the AI learning guide help explain everyday financial terms in plain language.</p></article>
          <article class="border-t-2 border-light-secondary pt-4"><h3 class="font-title text-title-lg">See the information</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Budgets, entries, and savings goals are organized so you can review the data behind the totals.</p></article>
          <article class="border-t-2 border-light-primary pt-4"><h3 class="font-title text-title-lg">Clear boundaries</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Machinexas is for general education and personal organization, not individualized financial advice.</p></article>
        </div>
      </div>
    </section>

    <section class="bg-light-surface-container-low py-section">
      <div class="mx-auto max-w-[1100px] px-page-margin">
        <p class="font-label text-label-sm text-light-secondary">What we’re working toward</p>
        <h2 class="mt-3 max-w-2xl font-headline text-headline-lg text-light-on-surface">Goals that keep the product grounded.</h2>
        <ol class="mt-10 grid gap-4 md:grid-cols-3">
          <li class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-6"><span class="font-mono text-mono-md text-light-secondary">01</span><h3 class="mt-4 font-title text-title-lg">Make learning practical</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Connect core concepts to the decisions people make in ordinary weeks.</p></li>
          <li class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-6"><span class="font-mono text-mono-md text-light-secondary">02</span><h3 class="mt-4 font-title text-title-lg">Keep budgeting usable</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Keep personal records, budget limits, and savings targets straightforward to revisit.</p></li>
          <li class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-6"><span class="font-mono text-mono-md text-light-secondary">03</span><h3 class="mt-4 font-title text-title-lg">Build responsibly</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Improve the learning guide with clear boundaries, transparent limits, and user control.</p></li>
        </ol>
      </div>
    </section>

    <section class="mx-auto grid max-w-[1100px] gap-12 px-page-margin py-section lg:grid-cols-[.9fr_1.1fr]">
      <div>
        <p class="font-label text-label-sm text-light-secondary">People behind the work</p>
        <h2 class="mt-3 font-headline text-headline-lg text-light-on-surface">Founder-led, with a broader team ahead.</h2>
        <article class="mt-7 border-l-2 border-light-primary pl-5">
          <h3 class="font-title text-title-lg">Juliana Perera</h3>
          <p class="mt-1 font-label text-label-sm text-light-secondary">Founder</p>
          <p class="mt-3 font-body text-body-md leading-7 text-light-on-surface-variant">Founded Machinexas on September 8, 2024, with a focus on making everyday financial learning and household budgeting more approachable.</p>
        </article>
        <p class="mt-6 font-body text-body-sm leading-6 text-light-on-surface-variant">The accompanying team photograph is illustrative. We have not been given additional staff names or approved portraits to publish.</p>
      </div>
      <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-low p-7">
        <h2 class="font-headline text-headline-md text-light-on-surface">Company and contact details</h2>
        <p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Machinexas lists its Sri Lankan and United States operating entities and contact offices.</p>
        <div class="mt-6 grid gap-4 sm:grid-cols-2">
          <article class="rounded-lg border border-light-outline-variant bg-white p-5"><h3 class="font-title text-title-md">Sri Lanka</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Machinexas Innovations (Pvt) Ltd<br>Cemetery Road, Ettukala<br>Negombo 11500, Sri Lanka</p><a class="mt-3 inline-block font-label text-label-sm text-light-primary" href="tel:+94127191202">+94 12 719 1202</a></article>
          <article class="rounded-lg border border-light-outline-variant bg-white p-5"><h3 class="font-title text-title-md">United States</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Machinexas Innovations Inc.<br>600 Congress Avenue<br>Austin, TX 78701, USA</p><a class="mt-3 inline-block font-label text-label-sm text-light-primary" href="tel:+15123470102">+1 512-347-0102</a></article>
        </div>
        <a class="mt-5 inline-block font-label text-label-sm text-light-primary" href="mailto:hello@machinexas.net">hello@machinexas.net</a>
      </div>
    </section>
  </main>
  @include('marketing.partials.footer')
</div>
@endsection
