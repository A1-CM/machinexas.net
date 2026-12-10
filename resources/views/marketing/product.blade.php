@extends('layouts.prototype')

@section('title', 'Machinexas Compass — a calmer path through everyday money')
@section('description', 'Explore Machinexas Compass, the budgeting and financial education workspace from Machinexas.')

@section('content')
<div class="min-h-screen">
  @include('marketing.partials.header')
  <main>
    <section class="relative overflow-hidden bg-light-primary py-16 text-light-on-primary lg:py-24">
      <div class="mx-auto grid max-w-[1200px] items-center gap-10 px-page-margin lg:grid-cols-[1fr_.8fr]">
        <div>
          <p class="font-label text-label-sm uppercase tracking-[.16em] text-light-on-primary-container">Meet Machinexas Compass</p>
          <h1 class="mt-4 max-w-3xl font-display text-display-lg-mobile md:text-display-lg text-balance">A clearer route through everyday money.</h1>
          <p class="mt-5 max-w-2xl font-body text-body-lg leading-8 text-light-on-primary-container">Compass brings manual budgeting, savings goals, short lessons, and a general-purpose AI learning guide into one steady workflow.</p>
          <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('login') }}" class="inline-flex items-center rounded bg-white px-6 py-3 font-label text-label-lg text-light-primary">Open your dashboard</a>
            <a href="#journey" class="inline-flex items-center rounded border border-light-on-primary/40 px-6 py-3 font-label text-label-lg text-light-on-primary">Follow the journey</a>
          </div>
          <p class="mt-5 font-body text-body-sm text-light-on-primary-container">Current workspace · Add records yourself · No bank connection required</p>
        </div>
        <figure class="overflow-hidden rounded-xl border border-white/30 bg-white/10">
          <img src="{{ asset('images/household-budgeting.png') }}" alt="A household planning a budget together" class="h-72 w-full object-cover md:h-96">
          <figcaption class="px-4 py-3 font-body text-body-sm text-light-on-primary-container">Illustrative household budgeting scene.</figcaption>
        </figure>
      </div>
    </section>

    <section class="mx-auto max-w-[1100px] px-page-margin py-section">
      <div class="max-w-2xl"><p class="font-label text-label-sm text-light-secondary">The product idea</p><h2 class="mt-3 font-headline text-headline-lg text-light-on-surface">One workspace for the parts of money management you can control.</h2><p class="mt-4 font-body text-body-md leading-7 text-light-on-surface-variant">Compass is for organizing information you enter and learning common concepts. It does not connect to banks, make payments, score credit, or provide individualized financial advice.</p></div>
      <div class="mt-10 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <article class="border-t-2 border-light-primary pt-5"><span class="font-mono text-mono-md text-light-secondary">01 / RECORD</span><h3 class="mt-3 font-title text-title-lg">Income and spending</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Enter transactions by category and review totals from your own records.</p></article>
        <article class="border-t-2 border-light-secondary pt-5"><span class="font-mono text-mono-md text-light-secondary">02 / PLAN</span><h3 class="mt-3 font-title text-title-lg">Budgets and goals</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Set category limits and savings targets that match your priorities.</p></article>
        <article class="border-t-2 border-light-primary pt-5"><span class="font-mono text-mono-md text-light-secondary">03 / LEARN</span><h3 class="mt-3 font-title text-title-lg">Short lessons</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Explore everyday concepts such as interest, budgeting, and saving.</p></article>
        <article class="border-t-2 border-light-secondary pt-5"><span class="font-mono text-mono-md text-light-secondary">04 / REFLECT</span><h3 class="mt-3 font-title text-title-lg">AI learning guide</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Ask general questions and get educational explanations, with clear limits.</p></article>
      </div>
    </section>

    <section id="journey" class="border-y border-light-outline-variant bg-light-surface-container-low py-section">
      <div class="mx-auto max-w-[1100px] px-page-margin">
        <div class="max-w-2xl"><p class="font-label text-label-sm text-light-secondary">Your product journey</p><h2 class="mt-3 font-headline text-headline-lg text-light-on-surface">From first entry to a useful next step.</h2></div>
        <ol class="mt-10 grid gap-4 lg:grid-cols-5">
          <li class="rounded-lg border border-light-outline-variant bg-white p-5"><span class="font-mono text-mono-md text-light-secondary">01</span><h3 class="mt-3 font-title text-title-md">Create your account</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Choose an email and sign-in method.</p></li>
          <li class="rounded-lg border border-light-outline-variant bg-white p-5"><span class="font-mono text-mono-md text-light-secondary">02</span><h3 class="mt-3 font-title text-title-md">Add what you want to track</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Enter income and expenses yourself.</p></li>
          <li class="rounded-lg border border-light-outline-variant bg-white p-5"><span class="font-mono text-mono-md text-light-secondary">03</span><h3 class="mt-3 font-title text-title-md">Set a simple plan</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Create category budgets and savings goals.</p></li>
          <li class="rounded-lg border border-light-outline-variant bg-white p-5"><span class="font-mono text-mono-md text-light-secondary">04</span><h3 class="mt-3 font-title text-title-md">Review and learn</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Check totals, read lessons, and ask general questions.</p></li>
          <li class="rounded-lg border border-light-outline-variant bg-white p-5"><span class="font-mono text-mono-md text-light-secondary">05</span><h3 class="mt-3 font-title text-title-md">Adjust at your pace</h3><p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Update your entries and plan as circumstances change.</p></li>
        </ol>
      </div>
    </section>

    <section class="mx-auto grid max-w-[1100px] gap-12 px-page-margin py-section lg:grid-cols-[.8fr_1.2fr]">
      <div><p class="font-label text-label-sm text-light-secondary">Designed for useful check-ins</p><h2 class="mt-3 font-headline text-headline-lg text-light-on-surface">Small features, connected around your routine.</h2><p class="mt-4 font-body text-body-md leading-7 text-light-on-surface-variant">Compass helps turn scattered money notes into an organized snapshot you can review. The user remains in control of the records and decisions.</p></div>
      <div class="divide-y divide-light-outline-variant border-y border-light-outline-variant">
        <article class="py-5"><h3 class="font-title text-title-lg">Category-by-category budgets</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Set a monthly amount, record spending, and compare the total with the limit you selected.</p></article>
        <article class="py-5"><h3 class="font-title text-title-lg">Savings progress at a glance</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Pick a target, record contributions, and see progress calculated from your entries.</p></article>
        <article class="py-5"><h3 class="font-title text-title-lg">Learning beside the numbers</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Use lessons and general AI explanations to understand terms without treating them as personal advice.</p></article>
        <article class="py-5"><h3 class="font-title text-title-lg">Private account workspace</h3><p class="mt-2 font-body text-body-md leading-7 text-light-on-surface-variant">Your financial records are associated with your signed-in account. The AI coach is not given your account records.</p></article>
      </div>
    </section>

    <section class="bg-light-primary py-section text-light-on-primary">
      <div class="mx-auto max-w-[1100px] px-page-margin">
        <p class="font-label text-label-sm uppercase tracking-[.15em] text-light-on-primary-container">A considered technology roadmap</p>
        <h2 class="mt-3 max-w-3xl font-headline text-headline-lg">Keep guidance grounded as the product grows.</h2>
        <p class="mt-4 max-w-3xl font-body text-body-md leading-7 text-light-on-primary-container">The following are research directions only. They are not part of the current product, have not been integrated, and do not change what Compass can do today.</p>
        <div class="mt-9 grid gap-5 md:grid-cols-3">
          <article class="rounded-lg border border-white/20 bg-white/10 p-6"><span class="font-label text-label-sm text-light-on-primary-container">POSSIBLE FUTURE</span><h3 class="mt-3 font-title text-title-lg">NeMo Guardrails</h3><p class="mt-3 font-body text-body-sm leading-6 text-light-on-primary-container">Could be evaluated for programmable safety and policy checks around an educational AI guide. NVIDIA describes Guardrails as controls for LLM applications.</p><a class="mt-4 inline-block font-label text-label-sm underline" href="https://docs.nvidia.com/nemo/guardrails/latest/home" target="_blank" rel="noreferrer">NVIDIA documentation ↗</a></article>
          <article class="rounded-lg border border-white/20 bg-white/10 p-6"><span class="font-label text-label-sm text-light-on-primary-container">POSSIBLE FUTURE</span><h3 class="mt-3 font-title text-title-lg">NVIDIA NIM</h3><p class="mt-3 font-body text-body-sm leading-6 text-light-on-primary-container">If infrastructure needs justify it, NIM could be assessed as a way to deploy model inference microservices. No NIM service currently powers Compass.</p><a class="mt-4 inline-block font-label text-label-sm underline" href="https://docs.nvidia.com/nim/large-language-models/latest/introduction.html" target="_blank" rel="noreferrer">NVIDIA documentation ↗</a></article>
          <article class="rounded-lg border border-white/20 bg-white/10 p-6"><span class="font-label text-label-sm text-light-on-primary-container">ONLY IF SCALE NEEDS IT</span><h3 class="mt-3 font-title text-title-lg">RAPIDS cuDF</h3><p class="mt-3 font-body text-body-sm leading-6 text-light-on-primary-container">For future high-volume tabular analytics, the team could study GPU data processing. It is not required for the current user-entered budgeting workflow.</p><a class="mt-4 inline-block font-label text-label-sm underline" href="https://docs.nvidia.com/cudf/latest/" target="_blank" rel="noreferrer">NVIDIA documentation ↗</a></article>
        </div>
      </div>
    </section>

    <section class="mx-auto flex max-w-[1000px] flex-col items-start gap-5 px-page-margin py-16 md:flex-row md:items-center md:justify-between">
      <div><h2 class="font-headline text-headline-lg text-light-on-surface">Ready to make a calmer money check-in?</h2><p class="mt-2 font-body text-body-md text-light-on-surface-variant">Start with the records and goals you choose to add.</p></div>
      <a href="{{ route('login') }}" class="hero-cta inline-flex shrink-0 items-center justify-center rounded bg-light-primary px-6 py-3 font-label text-label-lg text-light-on-primary">Open the dashboard</a>
    </section>
  </main>
  @include('marketing.partials.footer')
</div>
@endsection
