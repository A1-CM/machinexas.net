@extends('layouts.prototype')

@section('title', 'Machinexas — money clarity, one step at a time')
@section('description', 'Learn everyday money skills and organize your household budget with a calm AI coach.')

@section('content')
<div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Floating Editorial Header -->
    <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant">
      <div class="max-w-[1200px] mx-auto px-page-margin h-16 flex items-center justify-between gap-gutter-lg">
        <a href="#top" class="flex items-center gap-gutter-sm text-light-on-surface">
          <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-primary text-light-on-primary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">account_balance_wallet</span>
          </span>
          <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">machinexas.net</span>
        </a>

        <nav aria-label="Primary" class="hidden md:flex items-center gap-gutter-xl">
          <a href="#story-features" data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Approach</a>
          <a href="#playground" data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Try AI Coach</a>
          <a href="#pricing" data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Pricing</a>
          <a href="#stories" data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Stories</a>
          <a href="#contact" data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Contact</a>
        </nav>

        <div class="flex items-center gap-gutter-sm">
          <a href="{{ route('login') }}" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container-low">
            <span data-design-text-token="label-lg">Open AI App</span>
          </a>
          <a href="{{ route('register') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container">
            <span data-design-text-token="label-lg">Start free</span>
          </a>
        </div>
      </div>
    </header>

    <main id="top" class="flex-1">

      <!-- Asymmetric Hero with Overlapping Editorial Art & Floating Chat Ribbon -->
      <section class="relative pt-12 pb-16 overflow-hidden">
        <div class="max-w-[1200px] mx-auto px-page-margin flex flex-col lg:flex-row items-center gap-gutter-xl">

          <!-- Left: Sweeping Editorial Typography -->
          <div class="lg:w-7/12 flex flex-col items-start gap-gutter-lg relative z-10">
            <div class="inline-flex items-center gap-gutter-sm px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
              <span class="inline-block w-2 h-2 rounded-full bg-light-secondary" aria-hidden="true"></span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm">AI Financial Education &amp; Household Budgeting</span>
            </div>

            <h1 data-design-text-token="display-lg" class="font-display text-display-lg text-light-on-surface text-balance">
              Money clarity, <em class="italic text-light-primary font-display">spoken</em> like a neighbor—not a spreadsheet.
            </h1>

            <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-on-surface-variant max-w-xl text-pretty">
              Record income, expenses, budgets, and savings goals in one workspace. Explore short money lessons and ask the AI coach general questions about everyday finances.
            </p>

            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
              <a href="{{ route('login') }}" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">auto_awesome</span>
                <span data-design-text-token="label-lg">Open your workspace</span>
              </a>
              <a href="#playground" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline px-gutter-sm py-2">
                <span>Try a live prompt below</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">south_east</span>
              </a>
            </div>
          </div>

          <!-- Right: Custom Gouache Illustration + Overlapping Floating Callouts -->
          <div class="lg:w-5/12 relative flex flex-col items-end">
            <div class="w-full rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrCi-vaIi7g2hM7zRLDxiWX9_3rCqpqmTq7KHLHS0zpBeDDoYq6BDs5Mi7L4p-aI8bpA2pmH5iNfeRo2EDfAtLnYLMvuAHp9VvBZbe61C1vhcFVkg8-5KLVNzOsbgoZCXNhQmrOH1GJGJynyyY-7d5WGkBkiaS-oIWlSZT3GRx6iHqpWVfTBvd39M7IB-p11LCxRE-o32pGkC723CZt4ocrlUCYU5m0934xfqwFA2IL66vuxFR2Oe0HxURM1YaJhpdgL" alt="Editorial illustration of a calm household desk with flowing cerulean and teal ribbons" class="w-full h-80 object-cover">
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
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrAqCmVQkzmqZtkA3sXaddzPunt2wmr__DkQstQCAuteehnqiRjfvhZ-WU39Ou-1UOhWnaYPU9vSdLfuvUKFim4w3F9lfGbRBKbEJJHT2SCO-tGTfzGh23jKBFFEWpmqvOQp_AFmzPE4BPSEMjCu0oop7zJTnLbqukLsF5DibCXHA-hINh_cuGWzh_8f-hloM0yB9hJJaP4ad9l2HBYJ9FntlfKoUWoT_PQgji-SS8MFKSVd0OlsBTYoI28sH33l" alt="Editorial illustration of stacked river stones and botanical leaves" class="w-full h-44 object-cover">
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

      <!-- Freeform Interactive AI Playground (Diagonal Tinted Band) -->
      <section id="playground" class="py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1200px] mx-auto px-page-margin flex flex-col lg:flex-row items-center gap-12">
          <div class="lg:w-5/12 flex flex-col gap-gutter-md">
            <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface text-balance">
              A sample learning-guide interaction
            </h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">
              This illustrative example uses fictional amounts. The guide provides general educational explanations, not personalized financial advice.
            </p>
            <div class="flex flex-wrap gap-gutter-sm pt-gutter-sm">
              <button type="button" onclick="setEditorialPrompt(&#39;groceries&#39;)" class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm transition-colors duration-state-change">
                Review a grocery budget
              </button>
              <button type="button" onclick="setEditorialPrompt(&#39;debt&#39;)" class="px-4 py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-sm hover:border-light-primary transition-colors duration-state-change">
                Understand a savings goal
              </button>
              <button type="button" onclick="setEditorialPrompt(&#39;trip&#39;)" class="px-4 py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-sm hover:border-light-primary transition-colors duration-state-change">
                Learn a money term
              </button>
            </div>
          </div>

          <!-- Offset Zine-Style Conversational Stage -->
          <div class="lg:w-7/12 w-full relative">
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col gap-gutter-lg">
              <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <span class="inline-block w-2.5 h-2.5 rounded-full bg-success" aria-hidden="true"></span>
                  <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Illustrative sample · Fictional amounts</span>
                </div>
                <span data-design-text-token="mono-md" class="font-mono text-mono-md text-light-secondary tabular-nums">$5,400 / mo</span>
              </div>

              <div class="flex flex-col gap-gutter-md">
                <div class="self-end bg-light-primary text-light-on-primary rounded-xl rounded-br-sm px-gutter-md py-3 max-w-md">
                  <p id="ed-q" data-design-text-token="body-md" class="font-body text-body-md">How can I review grocery spending against my monthly budget?</p>
                </div>
                <div class="bg-light-surface-container-low rounded-xl rounded-tl-sm p-gutter-md flex flex-col gap-gutter-sm max-w-xl">
                  <p id="ed-a" data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface text-pretty">
                    This is an illustrative example, not a calculation from a connected budget. Review your own recorded categories and limits to plan a change that fits your household.
                  </p>
                  <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:underline self-start">Continue this thread in the AI Dashboard →</a>
                </div>
              </div>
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
          <div class="flex flex-col lg:flex-row items-stretch gap-gutter-lg">
            <div class="lg:w-4/12 w-full p-gutter-xl border-t lg:border-t-0 lg:border-r border-light-outline-variant flex flex-col gap-gutter-md">
              <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Starter</h3>
              <p class="font-mono text-mono-lg text-light-on-surface tabular-nums">$0 <span class="font-body text-body-sm text-light-on-surface-variant">/ month</span></p>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Manual income and expense records, category budgets, savings goals, and general money lessons.</p>
              <a href="{{ route('register') }}" class="font-label text-label-lg text-light-primary hover:underline pt-gutter-sm">Start free →</a>
            </div>
            <div class="lg:w-4/12 w-full rounded-xl bg-light-primary text-light-on-primary p-gutter-xl flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm"><h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-primary">Household Plus</h3><span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Popular</span></div>
              <p id="plus-price" data-monthly-price="$12" data-yearly-price="$10" class="font-mono text-mono-lg text-light-on-primary tabular-nums">$12 <span class="font-body text-body-sm text-light-on-primary-container">/ month</span></p>
              <p id="plus-billing-note" class="font-body text-body-sm text-light-on-primary-container">Billed monthly</p>
              <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-primary-container"><li>More guided learning resources</li><li>Additional budgeting reports</li></ul>
              <form data-plan-checkout="plus" method="POST" action="{{ route('checkout.store', ['plan' => 'plus', 'interval' => 'month']) }}" data-monthly-url="{{ route('checkout.store', ['plan' => 'plus', 'interval' => 'month']) }}" data-yearly-url="{{ route('checkout.store', ['plan' => 'plus', 'interval' => 'year']) }}" class="mt-gutter-sm">
                @csrf
                <button type="submit" class="w-full inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">Choose Household Plus</button>
              </form>
              @if (in_array(config('app.env'), ['local', 'testing'], true))
                <a data-plan-test-checkout="plus" href="{{ route('checkout.test', ['plan' => 'plus', 'interval' => 'month']) }}" data-monthly-url="{{ route('checkout.test', ['plan' => 'plus', 'interval' => 'month']) }}" data-yearly-url="{{ route('checkout.test', ['plan' => 'plus', 'interval' => 'year']) }}" class="font-label text-label-sm text-light-on-primary-container hover:underline">Open test checkout</a>
              @endif
            </div>
            <div class="lg:w-4/12 w-full p-gutter-xl border-t lg:border-t-0 lg:border-l border-light-outline-variant flex flex-col gap-gutter-md">
              <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Family Coach</h3>
              <p id="family-price" data-monthly-price="$24" data-yearly-price="$19" class="font-mono text-mono-lg text-light-on-surface tabular-nums">$24 <span class="font-body text-body-sm text-light-on-surface-variant">/ month</span></p>
              <p id="family-billing-note" class="font-body text-body-sm text-light-on-surface-variant">Billed monthly</p>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Expanded learning, planning and reporting tools for families.</p>
              <form data-plan-checkout="family" method="POST" action="{{ route('checkout.store', ['plan' => 'family', 'interval' => 'month']) }}" data-monthly-url="{{ route('checkout.store', ['plan' => 'family', 'interval' => 'month']) }}" data-yearly-url="{{ route('checkout.store', ['plan' => 'family', 'interval' => 'year']) }}" class="pt-gutter-sm">
                @csrf
                <button type="submit" class="font-label text-label-lg text-light-primary hover:underline">Choose Family Coach →</button>
              </form>
              @if (in_array(config('app.env'), ['local', 'testing'], true))
                <a data-plan-test-checkout="family" href="{{ route('checkout.test', ['plan' => 'family', 'interval' => 'month']) }}" data-monthly-url="{{ route('checkout.test', ['plan' => 'family', 'interval' => 'month']) }}" data-yearly-url="{{ route('checkout.test', ['plan' => 'family', 'interval' => 'year']) }}" class="font-label text-label-sm text-light-primary hover:underline">Open test checkout</a>
              @endif
            </div>
          </div>
          <p class="max-w-3xl font-body text-body-sm text-light-on-surface-variant">Choose a plan to save your selection to your account. No payment is processed, and paid plan features are not enabled yet.</p>
        </div>
      </section>

      <!-- Editorial product principles in the source design's staggered quote layout. -->
      <section id="stories" class="py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-[1100px] mx-auto px-page-margin flex flex-col gap-12">
          <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface">Designed for calmer money check-ins.</h2>
          <div class="flex flex-col gap-10">
            <blockquote class="md:w-9/12 flex flex-col gap-gutter-sm border-l-2 border-light-primary pl-gutter-lg"><p data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface text-pretty">“Keep the numbers you enter, the totals the app calculates, and your next steps easy to review.”</p><footer data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Personal budgeting · Based on your records</footer></blockquote>
            <blockquote class="md:w-9/12 md:ml-auto flex flex-col gap-gutter-sm border-l-2 border-light-secondary pl-gutter-lg"><p data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface text-pretty">“Learn the basics in plain language, at your own pace, with a guide that is clear about its limits.”</p><footer data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Financial education · General information</footer></blockquote>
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

    <!-- Minimal Footer -->
    <footer class="border-t border-light-outline-variant py-gutter-xl bg-light-surface-container-low">
      <div class="max-w-[1200px] mx-auto px-page-margin flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-md">
        <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">machinexas.net</span>
        <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">General financial education and budgeting tools; not individualized financial advice.</p>
        <nav class="flex flex-wrap gap-gutter-md font-label text-label-sm text-light-primary" aria-label="Legal and privacy">
          <a href="{{ route('privacy') }}" class="hover:underline">Privacy</a>
          <a href="{{ route('terms') }}" class="hover:underline">Terms</a>
          <button type="button" data-cookie-settings class="hover:underline">Cookie settings</button>
          <a href="{{ route('login') }}" class="hover:underline">Open AI Dashboard →</a>
        </nav>
      </div>
    </footer>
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
        const testCheckout = document.querySelector('[data-plan-test-checkout="' + plan + '"]');
        const amount = isYearly ? price.dataset.yearlyPrice : price.dataset.monthlyPrice;
        price.innerHTML = amount + ' <span class="font-body text-body-sm">/ month</span>';
        price.querySelector('span').classList.add(plan === 'plus' ? 'text-light-on-primary-container' : 'text-light-on-surface-variant');
        note.textContent = isYearly
          ? 'Billed annually: ' + (plan === 'plus' ? '$120' : '$228') + ' per year'
          : 'Billed monthly';
        checkout.action = isYearly ? checkout.dataset.yearlyUrl : checkout.dataset.monthlyUrl;
        if (testCheckout) {
          testCheckout.href = isYearly ? testCheckout.dataset.yearlyUrl : testCheckout.dataset.monthlyUrl;
        }
      });
    }

    function setEditorialPrompt(key) {
      var q = document.getElementById('ed-q');
      var a = document.getElementById('ed-a');
      if (key === 'groceries') {
        q.textContent = 'How can I review grocery spending against my monthly budget?';
        a.textContent = 'This is an illustrative example, not a calculation from a connected budget. Review your own recorded categories and limits to plan a change that fits your household.';
      } else if (key === 'debt') {
        q.textContent = 'How can I track progress on a savings goal?';
        a.textContent = 'Choose a target amount, record contributions as you make them, and compare the saved amount with the target. The workspace calculates progress from the records you enter.';
      } else if (key === 'trip') {
        q.textContent = 'What does compound interest mean?';
        a.textContent = 'Compound interest is interest calculated on an amount that includes previously earned or charged interest. The terms and results depend on the specific account or agreement.';
      }
    }
  </script>
@endsection
