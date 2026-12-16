@extends('layouts.prototype')

@section('title', 'Machinexas — money clarity, one step at a time')
@section('description', 'Learn everyday money skills and organize your household budget with a calm AI coach.')

@section('content')
<div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    @include('marketing.partials.header')

    <main id="top" class="flex-1">

      <!-- Asymmetric Hero with Overlapping Editorial Art & Floating Chat Ribbon -->
      <section class="relative pt-12 pb-16 overflow-hidden">
        <div class="max-w-[1200px] mx-auto px-page-margin flex flex-col lg:flex-row items-center gap-gutter-xl">

          <!-- Left: Sweeping Editorial Typography -->
          <div class="lg:w-7/12 flex flex-col items-start gap-gutter-lg relative z-10">
            <h1 data-design-text-token="display-lg" class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">
              Money clarity, <em class="italic text-light-primary font-display">spoken</em> like a neighbor—not a spreadsheet.
            </h1>

            <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-on-surface-variant max-w-xl text-pretty">
              Record income, expenses, budgets, and savings goals in one workspace. Explore short money lessons and ask the AI coach general questions about everyday finances.
            </p>

            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
              <a href="{{ route('product') }}" class="hero-cta inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container">
                <span data-design-text-token="label-lg">Explore Machinexas Compass</span>
              </a>
              <a href="{{ route('product') }}#journey" class="hero-cta inline-flex items-center justify-center px-gutter-lg py-2.5 rounded border border-light-primary bg-light-surface-container-lowest font-label text-label-lg text-light-primary">
                <span>See the product journey</span>
              </a>
            </div>
          </div>

          <!-- Right: Custom Gouache Illustration + Overlapping Floating Callouts -->
          <div class="lg:w-5/12 relative flex flex-col items-end">
            <div class="w-full rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
              <img src="{{ asset('images/household-budgeting.png') }}" alt="A household planning a budget together at a sunlit table" class="w-full h-80 object-cover">
            </div>

            <!-- Overlapping Floating Chat Note (breaks the frame) -->
            <div class="relative -mt-12 lg:-ml-16 mr-4 bg-light-surface-container-lowest border border-light-primary rounded-lg p-gutter-md max-w-sm flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-md">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-primary">Example prompt</span>
                <span data-design-text-token="mono-md" class="font-mono text-mono-md text-light-secondary tabular-nums">Illustrative</span>
              </div>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface text-pretty">
                &#34;How can I review grocery spending against my monthly budget?&#34;
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- Organic Curved SVG Transition into Deep Cerulean Ribbon -->
      <div class="w-full overflow-hidden leading-none bg-light-surface">
        <svg viewBox="0 0 1440 72" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-12 text-light-primary" preserveAspectRatio="none" aria-hidden="true">
          <path d="M0 48C320 0 640 72 960 36C1200 9 1360 24 1440 40V72H0V48Z" fill="currentColor"></path>
        </svg>
      </div>

      <!-- Full-Bleed Cerulean Manifesto & Live Numbers Ribbon -->
      <section class="bg-light-primary text-light-on-primary py-12">
        <div class="max-w-[1200px] mx-auto px-page-margin flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-xl">
          <p data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-primary max-w-xl text-balance">
            No red pie charts. No financial guilt. Just honest math and plainspoken coaching.
          </p>
          <div class="flex flex-wrap items-center gap-gutter-xl">
            <div class="flex flex-col">
              <span data-design-text-token="mono-lg" class="font-mono text-mono-lg text-light-on-primary tabular-nums">$1,420</span>
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-primary-container">Illustrative example only</span>
            </div>
            <div class="flex flex-col">
              <span data-design-text-token="mono-lg" class="font-mono text-mono-lg text-light-on-primary tabular-nums">2 min</span>
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-primary-container">Sample budget preview</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Organic Curved Transition Back to Mist -->
      <div class="w-full overflow-hidden leading-none bg-light-primary">
        <svg viewBox="0 0 1440 72" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-12 text-light-surface" preserveAspectRatio="none" aria-hidden="true">
          <path d="M0 24C280 68 620 0 980 42C1220 70 1370 40 1440 20V72H0V24Z" fill="currentColor"></path>
        </svg>
      </div>

      <!-- Staggered Offset Editorial Pathway (Non-Grid Features) -->
      <section id="story-features" class="py-section">
        <div class="max-w-[1100px] mx-auto px-page-margin flex flex-col gap-16">
          <div class="max-w-xl flex flex-col gap-gutter-sm">
            <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface text-balance">
              Three quiet shifts that change how your home handles money.
            </h2>
          </div>

          <!-- Staggered Row 1: Left Aligned with Large Typographic Anchor -->
          <div class="flex flex-col md:flex-row items-start md:items-center gap-gutter-xl md:pr-24">
            <div class="shrink-0 w-24 h-24 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[36px]" aria-hidden="true">forum</span>
            </div>
            <div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-lg flex-1">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-primary">Manual Budgeting</span>
              <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">Record the numbers that matter to you</h3>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-2xl">
                Add income and expenses by category, then compare the totals with monthly limits you set. Update your records as your plans change.
              </p>
            </div>
          </div>

          <!-- Staggered Row 2: Indented Right with Custom Spot Illustration -->
          <div class="flex flex-col md:flex-row-reverse items-start md:items-center gap-gutter-xl md:pl-20">
            <div class="w-full md:w-64 shrink-0 rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
              <img src="{{ asset('images/household-budgeting.png') }}" alt="A household calmly reviewing its spending plan together" class="w-full h-44 object-cover">
            </div>
            <div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-lg flex-1">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-secondary">Two-Minute Lessons</span>
              <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">Learn everyday financial concepts</h3>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-2xl">
                Browse short lessons and ask the AI coach about budgeting, saving, interest, and other common money topics. Replies are general education, not personalized advice.
              </p>
            </div>
          </div>

          <!-- Staggered Row 3: Centered Offset with Shared Household Pill -->
          <div class="flex flex-col md:flex-row items-start md:items-center gap-gutter-xl md:mx-12">
            <div class="shrink-0 w-24 h-24 rounded-full bg-light-surface-variant text-light-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[36px]" aria-hidden="true">diversity_3</span>
            </div>
            <div class="flex flex-col gap-gutter-xs flex-1">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-primary">Savings Goals</span>
              <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">Keep a savings target in view</h3>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-2xl">
                Set a target amount, record contributions, and review progress against the information you have entered.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section id="sample-month" class="border-y border-light-outline-variant bg-light-surface-container-low py-section">
        <div class="mx-auto grid max-w-[1100px] items-center gap-12 px-page-margin lg:grid-cols-2">
          <div class="flex flex-col items-start gap-gutter-md">
            <span class="font-label text-label-sm text-light-secondary">An illustrative example</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface text-balance">A month, made easier to review.</h2>
            <p class="max-w-xl font-body text-body-md leading-7 text-light-on-surface-variant">Start with information you enter yourself. Machinexas organizes it into budget and savings progress you can check and update as the month moves along.</p>
            <a href="{{ route('product') }}" class="font-label text-label-lg text-light-primary hover:underline">See how the workspace works <span aria-hidden="true">→</span></a>
          </div>

          <ol class="flex flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg" aria-label="Illustrative monthly budgeting walkthrough">
            <li class="flex gap-gutter-md">
              <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-secondary-container font-mono text-mono-md text-light-primary">01</span>
              <div><h3 class="font-title text-title-md text-light-on-surface">Enter the numbers</h3><p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Enter a sample $3,200 monthly income and add expenses as they happen.</p></div>
            </li>
            <li class="flex gap-gutter-md">
              <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-secondary-container font-mono text-mono-md text-light-primary">02</span>
              <div><h3 class="font-title text-title-md text-light-on-surface">Choose a category limit</h3><p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Set a $600 monthly grocery budget that suits your plan.</p></div>
            </li>
            <li class="flex gap-gutter-md">
              <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-secondary-container font-mono text-mono-md text-light-primary">03</span>
              <div class="w-full"><h3 class="font-title text-title-md text-light-on-surface">Review what you recorded</h3><p class="mt-1 font-body text-body-sm text-light-on-surface-variant">$450 entered for groceries is 75% of that chosen limit.</p><div class="mt-2 h-2 overflow-hidden rounded-full bg-light-surface-container"><div class="h-full w-3/4 rounded-full bg-light-secondary" role="img" aria-label="Illustrative grocery budget is 75 percent used"></div></div></div>
            </li>
            <li class="flex gap-gutter-md">
              <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-light-secondary-container font-mono text-mono-md text-light-primary">04</span>
              <div><h3 class="font-title text-title-md text-light-on-surface">Keep a goal in view</h3><p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Set a $500 savings target and record a $100 contribution.</p></div>
            </li>
          </ol>
        </div>
      </section>

      <section class="border-y border-light-outline-variant bg-light-surface-container-low py-section">
        <div class="mx-auto flex max-w-[1100px] flex-col items-center gap-10 px-page-margin lg:flex-row">
          <figure class="w-full overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest lg:w-7/12">
            <img src="{{ asset('images/team-collaboration.png') }}" alt="Illustrative image of colleagues discussing a project together" class="h-72 w-full object-cover md:h-96">
            <figcaption class="px-4 py-3 font-body text-body-sm text-light-on-surface-variant">Illustrative image — not a staff portrait.</figcaption>
          </figure>
          <div class="flex flex-col gap-gutter-md lg:w-5/12">
            <span class="font-label text-label-sm text-light-secondary">Built around clarity</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface text-balance">A more human way to make a money plan.</h2>
            <p class="font-body text-body-md leading-7 text-light-on-surface-variant">Machinexas brings the everyday pieces together: records you control, budgets you set, goals you can revisit, and plain-language learning when a term feels unfamiliar.</p>
            <a href="{{ route('about') }}" class="self-start font-label text-label-lg text-light-primary hover:underline">Meet Machinexas <span aria-hidden="true">→</span></a>
          </div>
        </div>
      </section>

      <!-- Freeform Interactive AI Playground (Diagonal Tinted Band) -->
      <section id="playground" class="py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1200px] mx-auto px-page-margin flex flex-col lg:flex-row items-center gap-12">
          <div class="lg:w-5/12 flex flex-col gap-gutter-md">
            <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface text-balance">
              Ask the Machinexas AI guide
            </h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">
              Start a conversation about Machinexas or ask a general money question. The guide cannot see your account or personal records.
            </p>
            <div class="flex flex-wrap gap-gutter-sm pt-gutter-sm" role="group" aria-label="Suggested questions">
              <button type="button" data-chat-suggestion="How can I review grocery spending against a monthly budget?" class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm transition-colors duration-state-change">
                Review a grocery budget
              </button>
              <button type="button" data-chat-suggestion="How do I track progress toward a savings goal?" class="px-4 py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-sm hover:border-light-primary transition-colors duration-state-change">
                Track a savings goal
              </button>
              <button type="button" data-chat-suggestion="What does compound interest mean?" class="px-4 py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-sm hover:border-light-primary transition-colors duration-state-change">
                Explain a money term
              </button>
            </div>
          </div>

          <!-- Public chatbot conversation -->
          <div class="lg:w-7/12 w-full relative">
            <div class="public-chat-preview">
              <span class="support-kicker">Machinexas AI guide</span>
              <h3>Ask a money question</h3>
              <p>Start a conversation about the site or general money topics. The guide stays available as you browse.</p>
              <button type="button" class="public-chat-open-button" data-public-chat-open>Open the AI guide</button>
            </div>
          </div>
        </div>
      </section>

      <!-- Pricing preview with a first-party plan request flow. -->
      <section id="pricing" class="py-section">
        <div class="max-w-[1200px] mx-auto px-page-margin flex flex-col gap-12">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="max-w-2xl flex flex-col gap-gutter-xs">
              <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface">Honest pricing, no hidden tiers.</h2>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">Start free. Compare monthly and annual billing for expanded learning plans.</p>
            </div>
            <div class="inline-flex items-center p-1 rounded-full bg-light-surface-container border border-light-outline-variant self-start" role="group" aria-label="Billing interval">
              <button id="billing-monthly" type="button" aria-pressed="true" onclick="setBillingInterval('month')" class="px-gutter-md py-1.5 rounded-full bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm">Monthly</button>
              <button id="billing-yearly" type="button" aria-pressed="false" onclick="setBillingInterval('year')" class="px-gutter-md py-1.5 rounded-full text-light-on-surface-variant font-label text-label-sm">Annual</button>
            </div>
          </div>
          @if ($errors->has('checkout'))<p role="alert" class="font-body text-body-sm text-light-error">{{ $errors->first('checkout') }}</p>@endif
          @if (session('checkout_cancelled'))<p role="status" class="font-body text-body-sm text-light-on-surface-variant">{{ session('checkout_cancelled') }}</p>@endif
          <div class="flex flex-col lg:flex-row items-stretch gap-gutter-lg">
            <div class="lg:w-4/12 w-full p-gutter-xl border-t lg:border-t-0 lg:border-r border-light-outline-variant flex flex-col gap-gutter-md">
              <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Starter</h3>
              <p class="font-mono text-mono-lg text-light-on-surface tabular-nums">$0 <span class="font-body text-body-sm text-light-on-surface-variant">/ month</span></p>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">A practical starting point for organizing the money details you choose to track.</p>
              <ul class="plan-features font-body text-body-sm text-light-on-surface-variant">
                <li>Record income, expenses, and savings manually</li>
                <li>Set monthly category budgets</li>
                <li>Create savings goals and record contributions</li>
                <li>Review a monthly overview and recent activity</li>
                <li>Explore six-month insights and money lessons</li>
              </ul>
              <a href="{{ route('register') }}" class="font-label text-label-lg text-light-primary hover:underline pt-gutter-sm">Start free →</a>
            </div>
            <div class="lg:w-4/12 w-full rounded-xl bg-light-primary text-light-on-primary p-gutter-xl flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm"><h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-primary">Household Plus</h3><span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Popular</span></div>
              <p id="plus-price" data-monthly-price="$12" data-yearly-price="$10" class="font-mono text-mono-lg text-light-on-primary tabular-nums">$12 <span class="font-body text-body-sm text-light-on-primary-container">/ month</span></p>
              <p id="plus-billing-note" class="font-body text-body-sm text-light-on-primary-container">Billed monthly</p>
              <ul class="plan-features font-body text-body-sm text-light-on-primary-container">
                <li>Everything in Starter</li>
                <li>More guided learning resources</li>
                <li>Additional budget and insights reports</li>
                <li>General educational AI guide</li>
                <li>Choose monthly or annual billing</li>
              </ul>
              <form data-plan-checkout="plus" method="POST" action="{{ route('checkout.store', ['plan' => 'plus', 'interval' => 'month']) }}" data-monthly-url="{{ route('checkout.store', ['plan' => 'plus', 'interval' => 'month']) }}" data-yearly-url="{{ route('checkout.store', ['plan' => 'plus', 'interval' => 'year']) }}" class="mt-gutter-sm">
                @csrf
                <button type="submit" class="w-full inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">Choose Household Plus</button>
              </form>
            </div>
            <div class="lg:w-4/12 w-full p-gutter-xl border-t lg:border-t-0 lg:border-l border-light-outline-variant flex flex-col gap-gutter-md">
              <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Family Coach</h3>
              <p id="family-price" data-monthly-price="$24" data-yearly-price="$19" class="font-mono text-mono-lg text-light-on-surface tabular-nums">$24 <span class="font-body text-body-sm text-light-on-surface-variant">/ month</span></p>
              <p id="family-billing-note" class="font-body text-body-sm text-light-on-surface-variant">Billed monthly</p>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">More room for households to learn, plan, and review the details they enter.</p>
              <ul class="plan-features font-body text-body-sm text-light-on-surface-variant">
                <li>Everything in Starter</li>
                <li>Expanded family-focused learning resources</li>
                <li>Planning tools for multiple savings goals</li>
                <li>Additional household budget reports</li>
                <li>Choose monthly or annual billing</li>
              </ul>
              <form data-plan-checkout="family" method="POST" action="{{ route('checkout.store', ['plan' => 'family', 'interval' => 'month']) }}" data-monthly-url="{{ route('checkout.store', ['plan' => 'family', 'interval' => 'month']) }}" data-yearly-url="{{ route('checkout.store', ['plan' => 'family', 'interval' => 'year']) }}" class="pt-gutter-sm">
                @csrf
                <button type="submit" class="font-label text-label-lg text-light-primary hover:underline">Choose Family Coach →</button>
              </form>
            </div>
          </div>
        </div>
      </section>

      <!-- Practical examples for the people the current individual workspace serves. -->
      <section id="stories" class="py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="mx-auto flex max-w-[1100px] flex-col gap-10 px-page-margin">
          <div class="max-w-2xl">
            <span class="font-label text-label-sm text-light-secondary">Find your first step</span>
            <h2 class="mt-2 font-headline text-headline-lg text-light-on-surface text-balance">Different money questions. One place to start.</h2>
          </div>
          <div class="grid gap-gutter-md md:grid-cols-3">
            <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
              <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">school</span>
              <h3 class="mt-3 font-title text-title-lg text-light-on-surface">For students planning a month</h3>
              <p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Enter the income and expenses you want to track, then set category budgets to see how your month is shaping up.</p>
            </article>
            <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
              <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">savings</span>
              <h3 class="mt-3 font-title text-title-lg text-light-on-surface">For early careers and new goals</h3>
              <p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Choose a savings target, record contributions as you make them, and review progress alongside your budget.</p>
            </article>
            <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
              <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">menu_book</span>
              <h3 class="mt-3 font-title text-title-lg text-light-on-surface">For organizing household expenses</h3>
              <p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Keep manually entered expenses, category limits, and savings goals together in your personal workspace.</p>
            </article>
          </div>
        </div>
      </section>

      <section id="data-clarity" class="py-section border-t border-light-outline-variant">
        <div class="mx-auto flex max-w-[1100px] flex-col gap-10 px-page-margin">
          <div class="max-w-2xl">
            <span class="font-label text-label-sm text-light-secondary">Clear about the details</span>
            <h2 class="mt-2 font-headline text-headline-lg text-light-on-surface text-balance">Know what you enter, what is calculated, and what the guide can answer.</h2>
          </div>
          <div class="grid gap-gutter-md md:grid-cols-3">
            <article class="border-t-2 border-light-primary pt-gutter-md">
              <h3 class="font-title text-title-lg text-light-on-surface">You enter</h3>
              <p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Income, expenses, category budgets, and savings contributions are added by you. Bank connections are not included.</p>
            </article>
            <article class="border-t-2 border-light-secondary pt-gutter-md">
              <h3 class="font-title text-title-lg text-light-on-surface">Machinexas calculates</h3>
              <p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">Workspace totals and progress reflect the records and limits in your signed-in account.</p>
            </article>
            <article class="border-t-2 border-light-primary pt-gutter-md">
              <h3 class="font-title text-title-lg text-light-on-surface">The AI guide explains</h3>
              <p class="mt-2 font-body text-body-sm leading-6 text-light-on-surface-variant">It answers general money questions for learning. It cannot see your account records and does not provide individualized financial advice.</p>
            </article>
          </div>
        </div>
      </section>

      <!-- Editorial FAQ Section (Asymmetric Split + Hairline Accordions) -->
      <section id="faq" class="py-section border-t border-light-outline-variant">
        <div class="max-w-[1100px] mx-auto px-page-margin flex flex-col lg:flex-row gap-12 items-start">
          <div class="lg:w-4/12 flex flex-col gap-gutter-sm">
            <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-primary">Common Questions</span>
            <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface text-balance">
              Answers before you start.
            </h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">
              Plainspoken answers about manual records, account access, and educational guidance.
            </p>
          </div>

          <div class="lg:w-8/12 w-full divide-y divide-light-outline-variant border-y border-light-outline-variant">
            <details class="group py-gutter-lg" open>
              <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none">
                <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Do I need to connect a bank account?</span>
                <span class="material-symbols-outlined text-[20px] text-light-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
              </summary>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty">
                No. The current app uses records that you add yourself. Bank connections and CSV imports are not included.
              </p>
            </details>

            <details class="group py-gutter-lg">
              <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none">
                <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Can other users see my financial records?</span>
                <span class="material-symbols-outlined text-[20px] text-light-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
              </summary>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty">
                Financial records are scoped to the signed-in account. They are not sent to the AI coach. When Groq is configured, your question and recent chat context are sent to Groq; otherwise, built-in educational responses are used.
              </p>
            </details>

            <details class="group py-gutter-lg">
              <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none">
                <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Can multiple people share one budget?</span>
                <span class="material-symbols-outlined text-[20px] text-light-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
              </summary>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty">
                Not yet. The current workspace is for one account. Shared household profiles are a possible future feature.
              </p>
            </details>

            <details class="group py-gutter-lg">
              <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none">
                <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Does Machinexas provide financial advice?</span>
                <span class="material-symbols-outlined text-[20px] text-light-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
              </summary>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty">
                No. It offers general financial education and budgeting tools, not individualized tax, legal, investment, or other regulated financial advice.
              </p>
            </details>
          </div>
        </div>
      </section>

      <!-- Split Editorial Contact Studio -->
      <section id="contact" class="py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-[1100px] mx-auto px-page-margin flex flex-col lg:flex-row gap-12 items-start">
          <div class="lg:w-5/12 flex flex-col gap-gutter-md">
            <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface text-balance">
              Say hello to the machinexas.net team.
            </h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">
              Questions or feedback? Send the Machinexas team a note using the secure form.
            </p>
            <a data-design-text-token="mono-md" class="font-mono text-mono-md text-light-primary pt-gutter-sm" href="mailto:hello@machinexas.net">hello@machinexas.net</a>
            <p class="font-body text-body-sm text-light-on-surface-variant">Founded September 8, 2024 by Juliana Perera.</p>
            <div class="grid gap-gutter-md pt-gutter-md">
              <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md">
                <h3 class="font-title text-title-md text-light-on-surface">Sri Lanka</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant">Machinexas Innovations (Pvt) Ltd<br>Cemetery Road, Ettukala,<br>Negombo 11500, Sri Lanka</p>
                <a class="font-label text-label-sm text-light-primary hover:underline" href="tel:+94127191202">+94 12 719 1202</a>
              </article>
              <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md">
                <h3 class="font-title text-title-md text-light-on-surface">United States</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant">Machinexas Innovations Inc.<br>600 Congress Avenue,<br>Austin, TX 78701, USA</p>
                <a class="font-label text-label-sm text-light-primary hover:underline" href="tel:+15123470102">+1 512-347-0102</a>
              </article>
            </div>
          </div>

          <div class="lg:w-7/12"><div class="max-w-2xl">@include('marketing.contact-form')</div></div>
        </div>
      </section>
    </main>

    @include('marketing.partials.footer')
  </div>

<script>
    function setBillingInterval(interval) {
      const isYearly = interval === 'year';
      const monthlyButton = document.getElementById('billing-monthly');
      const yearlyButton = document.getElementById('billing-yearly');
      const activeClasses = 'px-gutter-md py-1.5 rounded-full bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm';
      const inactiveClasses = 'px-gutter-md py-1.5 rounded-full text-light-on-surface-variant font-label text-label-sm';
      monthlyButton.className = isYearly ? inactiveClasses : activeClasses;
      yearlyButton.className = isYearly ? activeClasses : inactiveClasses;
      monthlyButton.setAttribute('aria-pressed', String(!isYearly));
      yearlyButton.setAttribute('aria-pressed', String(isYearly));

      ['plus', 'family'].forEach(function (plan) {
        const price = document.getElementById(plan + '-price');
        const note = document.getElementById(plan + '-billing-note');
        const checkout = document.querySelector('[data-plan-checkout="' + plan + '"]');
        const amount = isYearly ? price.dataset.yearlyPrice : price.dataset.monthlyPrice;
        price.innerHTML = amount + ' <span class="font-body text-body-sm">/ month</span>';
        price.querySelector('span').classList.add(plan === 'plus' ? 'text-light-on-primary-container' : 'text-light-on-surface-variant');
        note.textContent = isYearly
          ? 'Billed annually: ' + (plan === 'plus' ? '$120' : '$228') + ' per year'
          : 'Billed monthly';
        checkout.action = isYearly ? checkout.dataset.yearlyUrl : checkout.dataset.monthlyUrl;
      });
    }

  </script>
@endsection
