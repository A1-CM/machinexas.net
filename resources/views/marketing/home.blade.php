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
              machinexas.net turns everyday family questions into calm, concrete budget plans. Ask why groceries spiked, map out an emergency cushion, or learn how a Roth IRA works in two minutes flat.
            </p>

            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
              <a href="{{ route('login') }}" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">auto_awesome</span>
                <span data-design-text-token="label-lg">Chat with your budget</span>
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
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-primary">Maya asked 2m ago</span>
                <span data-design-text-token="mono-md" class="font-mono text-mono-md text-light-secondary tabular-nums">+$128/mo</span>
              </div>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface text-pretty">
                &#34;How do we keep Saturday dinners and still trim $120 from groceries?&#34;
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
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-primary-container">Avg. monthly buffer found</span>
            </div>
            <div class="flex flex-col">
              <span data-design-text-token="mono-lg" class="font-mono text-mono-lg text-light-on-primary tabular-nums">2 min</span>
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-primary-container">To build a household plan</span>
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
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-primary">Conversational Setup</span>
              <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">Talk through your paycheck instead of tagging 400 rows</h3>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-2xl">
                Tell machinexas.net your take-home pay, rent, and weekly habits in ordinary sentences. It sketches your 50/30/20 baseline immediately and updates whenever a bill changes.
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
              <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">Learn financial concepts using your own real numbers</h3>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-2xl">
                Never wonder what &#34;high-yield APY&#34; or &#34;debt avalanche&#34; means in theory. Ask inside your chat and see the exact dollar impact on your family&#39;s next 12 months.
              </p>
            </div>
          </div>

          <!-- Staggered Row 3: Centered Offset with Shared Household Pill -->
          <div class="flex flex-col md:flex-row items-start md:items-center gap-gutter-xl md:mx-12">
            <div class="shrink-0 w-24 h-24 rounded-full bg-light-surface-variant text-light-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[36px]" aria-hidden="true">diversity_3</span>
            </div>
            <div class="flex flex-col gap-gutter-xs flex-1">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-primary">Shared Household Sync</span>
              <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">One calm place for partners to check before spending</h3>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-2xl">
                Both partners can ask the AI coach where groceries or weekend dining stand—ending Sunday-night spreadsheet check-ins for good.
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
              Test a real household question right here.
            </h2>
            <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">
              Tap any prompt chip to see how machinexas.net answers with concrete trade-offs and zero jargon.
            </p>
            <div class="flex flex-wrap gap-gutter-sm pt-gutter-sm">
              <button type="button" onclick="setEditorialPrompt(&#39;groceries&#39;)" class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm transition-colors duration-state-change">
                Trim $120 from groceries
              </button>
              <button type="button" onclick="setEditorialPrompt(&#39;debt&#39;)" class="px-4 py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-sm hover:border-light-primary transition-colors duration-state-change">
                Car loan vs. emergency fund
              </button>
              <button type="button" onclick="setEditorialPrompt(&#39;trip&#39;)" class="px-4 py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-sm hover:border-light-primary transition-colors duration-state-change">
                Afford a $2,400 August trip?
              </button>
            </div>
          </div>

          <!-- Offset Zine-Style Conversational Stage -->
          <div class="lg:w-7/12 w-full relative">
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col gap-gutter-lg">
              <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <span class="inline-block w-2.5 h-2.5 rounded-full bg-success" aria-hidden="true"></span>
                  <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Live Household Thread</span>
                </div>
                <span data-design-text-token="mono-md" class="font-mono text-mono-md text-light-secondary tabular-nums">$5,400 / mo</span>
              </div>

              <div class="flex flex-col gap-gutter-md">
                <div class="self-end bg-light-primary text-light-on-primary rounded-xl rounded-br-sm px-gutter-md py-3 max-w-md">
                  <p id="ed-q" data-design-text-token="body-md" class="font-body text-body-md">How do we trim $120/mo from groceries without sacrificing weekend dinners?</p>
                </div>
                <div class="bg-light-surface-container-low rounded-xl rounded-tl-sm p-gutter-md flex flex-col gap-gutter-sm max-w-xl">
                  <p id="ed-a" data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface text-pretty">
                    28% of your $620 grocery spend went to mid-week convenience runs. Batching two weeknight dinners and swapping three pantry staples saves ~$32/week ($128/mo) while keeping Saturday dinner untouched.
                  </p>
                  <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:underline self-start">Continue this thread in the AI Dashboard →</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Asymmetric Editorial Pricing (One Dominant Centerpiece + Hairline Flanking Columns) -->
      <section id="pricing" class="py-section">
        <div class="max-w-[1200px] mx-auto px-page-margin flex flex-col gap-12">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="max-w-2xl flex flex-col gap-gutter-xs">
              <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface">Honest pricing, no hidden tiers.</h2>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">Start free forever, or unlock shared household coaching.</p>
            </div>
            <div class="inline-flex items-center p-1 rounded-full bg-light-surface-container border border-light-outline-variant self-start">
              <button id="ed-btn-m" type="button" onclick="setEdBilling(&#39;monthly&#39;)" class="px-gutter-md py-1.5 rounded-full bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm">Monthly</button>
              <button id="ed-btn-a" type="button" onclick="setEdBilling(&#39;annual&#39;)" class="px-gutter-md py-1.5 rounded-full text-light-on-surface-variant font-label text-label-sm">Annual (-20%)</button>
            </div>
          </div>

          <div class="flex flex-col lg:flex-row items-center gap-gutter-lg">
            <!-- Left Flanking Column (Open Hairline) -->
            <div class="lg:w-4/12 w-full p-gutter-xl border-t lg:border-t-0 lg:border-r border-light-outline-variant flex flex-col gap-gutter-md">
              <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Starter</h3>
              <p data-design-text-token="mono-lg" class="font-mono text-mono-lg text-light-on-surface tabular-nums">$0 <span class="font-body text-body-sm text-light-on-surface-variant">/ month</span></p>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">25 AI coach questions/mo, manual 50/30/20 builder, and core money lessons.</p>
              <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:underline pt-gutter-sm">Start free →</a>
            </div>

            <!-- Elevated Centerpiece (Cerulean Block) -->
            <div class="lg:w-4/12 w-full rounded-xl bg-light-primary text-light-on-primary p-gutter-xl flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-primary">Household Plus</h3>
                <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Most Popular</span>
              </div>
              <p id="ed-price-plus" data-design-text-token="mono-lg" class="font-mono text-mono-lg text-light-on-primary tabular-nums">$12 <span class="font-body text-body-sm text-light-on-primary-container">/ month</span></p>
              <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
                <li>Unlimited AI budgeting &amp; Q&amp;A</li>
                <li>2 shared household member seats</li>
                <li>Weekly check-ins &amp; optional bank sync</li>
              </ul>
              <a href="{{ route('login') }}" class="mt-gutter-sm inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                Choose Household Plus
              </a>
            </div>

            <!-- Right Flanking Column (Open Hairline) -->
            <div class="lg:w-4/12 w-full p-gutter-xl border-t lg:border-t-0 lg:border-l border-light-outline-variant flex flex-col gap-gutter-md">
              <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">Family Coach</h3>
              <p id="ed-price-fam" data-design-text-token="mono-lg" class="font-mono text-mono-lg text-light-on-surface tabular-nums">$24 <span class="font-body text-body-sm text-light-on-surface-variant">/ month</span></p>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Up to 5 family profiles, teen money lessons, debt-payoff plans, and CSV exports.</p>
              <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:underline pt-gutter-sm">Choose Family Coach →</a>
            </div>
          </div>
        </div>
      </section>

      <!-- Staggered Editorial Pull-Quotes (Testimonials without Boxed Cards) -->
      <section id="stories" class="py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-[1100px] mx-auto px-page-margin flex flex-col gap-12">
          <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
            <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface">Trusted by calmer households.</h2>
            <div class="flex items-center -space-x-3">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDTJc3a_Ux73X6109rsg1k3drernh4xXP0SwpICKVVgVOq8NiI9TST0iB3nU4GUZvjKUyEAFEPBpG0Uvup47ccZlOxanihJbDfKcSG3dl8tBX-60gXGG2AFYwvLozc9jgaVAwCU7oRhEW1j4TfijEGItTmeFjUhLDxyyGU_wFJZw_TqEy9ENiEeTK_lCiUxjhgdpXYYOZ_KvUS0KwxuIMSidIHjojgZvjGxRABhodyAcKZt6qzg" alt="Maya Chen" class="w-11 h-11 rounded-full object-cover ring-2 ring-light-surface">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDZRWRMSrrtsrEY6c9RbpYq7siVHB_CzK7yLNRHGI_plnLMOOU84AYEpVmzxQVYXUSsUXwpIbSqZPlF3oTi46IQA9U6HNZi6G5lauoqYlx4lz1zcIcxClrdDy18FD7uahJ7OWUkrGreK2Fg0XE6cqVSDf7QMOHjfTH3Qd1ESn_DOZ-nSp0-WYJjtvnDIWsaWQBCx-OcXVxAgJWh1c5nqOwVZucsrT3lK-RIJZWH36d3xLs5YDmHnA" alt="David Morales" class="w-11 h-11 rounded-full object-cover ring-2 ring-light-surface">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDtp6OmO-gdldZZVZYGIecynT-DyVzrlCU8TervzHw2PAM0ryEEM23a3NP1-e0ZV3sCehDVpLG6MfJ5YEq3_Gm14k581nnG_YMaxQxfO9-2t_2_MvzM_IBN5N7kLhJt62nEww9HKKDX8vC79CjqrTgSpBkxpDSWtB6WtzbSFZfjLhMlX9EqxT7KlFAxI95L2-cTyzH-dyESE1tpslJIdABZuKQjndIDYvVIPS-zHkrcllnSw6iHZw" alt="Priya Nair" class="w-11 h-11 rounded-full object-cover ring-2 ring-light-surface">
            </div>
          </div>

          <div class="flex flex-col gap-10">
            <blockquote class="md:w-9/12 flex flex-col gap-gutter-sm border-l-2 border-light-primary pl-gutter-lg">
              <p data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface text-pretty">
                &#34;We used to argue every Sunday night over spreadsheets. Now we ask machinexas.net what is left in groceries, and we saved $3,200 in four months.&#34;
              </p>
              <footer data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Maya Chen — Pediatric Nurse, Portland</footer>
            </blockquote>

            <blockquote class="md:w-9/12 md:ml-auto flex flex-col gap-gutter-sm border-l-2 border-light-secondary pl-gutter-lg">
              <p data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface text-pretty">
                &#34;The two-minute lessons feel like talking to a patient friend. I finally understand how high-yield savings and compound interest work for us.&#34;
              </p>
              <footer data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">David Morales — High School Teacher, Austin</footer>
            </blockquote>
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
              Plainspoken details on privacy, bank linking, and how machinexas.net teaches while you budget.
            </p>
          </div>

          <div class="lg:w-8/12 w-full divide-y divide-light-outline-variant border-y border-light-outline-variant">
            <details class="group py-gutter-lg" open>
              <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none">
                <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Do I have to connect my bank account to use machinexas.net?</span>
                <span class="material-symbols-outlined text-[20px] text-light-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
              </summary>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty">
                No. You can start by typing your paycheck and main bills in plain English—or upload a CSV. Read-only bank sync is completely optional on Household Plus and Family Coach plans.
              </p>
            </details>

            <details class="group py-gutter-lg">
              <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none">
                <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Is my household financial data used to train public AI models?</span>
                <span class="material-symbols-outlined text-[20px] text-light-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
              </summary>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty">
                Never. Your conversations and budget figures stay encrypted inside your private household workspace and are never sold or used to train external AI models.
              </p>
            </details>

            <details class="group py-gutter-lg">
              <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none">
                <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Can my partner and I share one budget from different phones?</span>
                <span class="material-symbols-outlined text-[20px] text-light-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
              </summary>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty">
                Yes. Household Plus includes two seats on one shared workspace, so both partners see live grocery, dining, and savings totals in real time.
              </p>
            </details>

            <details class="group py-gutter-lg">
              <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none">
                <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">Is machinexas.net a licensed financial advisor?</span>
                <span class="material-symbols-outlined text-[20px] text-light-primary transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
              </summary>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty">
                No. machinexas.net provides financial education, plain-language explanations, and household budgeting tools—not personalized tax, legal, or licensed investment advice.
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
              Questions about setting up a shared household budget, educator discounts, or privacy? Send us a note—we reply within one business day.
            </p>
            <p data-design-text-token="mono-md" class="font-mono text-mono-md text-light-primary pt-gutter-sm">hello@machinexas.net</p>
          </div>

          <form onsubmit="handleEdContact(event)" class="lg:w-7/12 w-full bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col gap-gutter-md">
            <div class="flex flex-col md:flex-row gap-gutter-md">
              <label class="flex-1 flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface">Full name</span>
                <input type="text" required placeholder="Elena Rostova" class="w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              </label>
              <label class="flex-1 flex flex-col gap-gutter-xs">
                <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface">Email</span>
                <input type="email" required placeholder="elena@household.net" class="w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              </label>
            </div>
            <label class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface">Message</span>
              <textarea rows="3" required placeholder="How can we help your household?" class="w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
            </label>
            <div class="flex items-center justify-between gap-gutter-md pt-gutter-xs">
              <span id="ed-contact-status" data-design-text-token="body-sm" class="font-body text-body-sm text-light-secondary hidden">Message sent—we&#39;ll reply shortly.</span>
              <button type="submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="ml-auto inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span data-design-text-token="label-lg">Send message</span>
              </button>
            </div>
          </form>
        </div>
      </section>
    </main>

    <!-- Minimal Footer -->
    <footer class="border-t border-light-outline-variant py-gutter-xl bg-light-surface-container-low">
      <div class="max-w-[1200px] mx-auto px-page-margin flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-md">
        <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">machinexas.net</span>
        <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Educational financial coaching only—not licensed investment advice.</p>
        <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:underline">Open AI Dashboard →</a>
      </div>
    </footer>
  </div>

<script>
    function setEditorialPrompt(key) {
      var q = document.getElementById('ed-q');
      var a = document.getElementById('ed-a');
      if (key === 'groceries') {
        q.textContent = 'How do we trim $120/mo from groceries without sacrificing weekend dinners?';
        a.textContent = '28% of your $620 grocery spend went to mid-week convenience runs. Batching two weeknight dinners and swapping three pantry staples saves ~$32/week ($128/mo) while keeping Saturday dinner untouched.';
      } else if (key === 'debt') {
        q.textContent = 'Should we pay extra on our car loan or finish our emergency fund?';
        a.textContent = 'Your emergency fund is at 78% ($7,800 of $10,000) and your car loan APR is 4.9%. Putting your extra $250/mo into savings finishes your 3-month cushion in 9 months, then you can knock 11 months off the car loan.';
      } else if (key === 'trip') {
        q.textContent = 'Can we afford a $2,400 family trip in August?';
        a.textContent = 'Yes—setting aside $300/mo from your $1,420.50 safe-to-spend buffer covers the entire $2,400 trip in cash by August without touching your emergency cushion.';
      }
    }

    function setEdBilling(mode) {
      var m = document.getElementById('ed-btn-m');
      var a = document.getElementById('ed-btn-a');
      var p = document.getElementById('ed-price-plus');
      var f = document.getElementById('ed-price-fam');
      if (mode === 'annual') {
        a.className = 'px-gutter-md py-1.5 rounded-full bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm';
        m.className = 'px-gutter-md py-1.5 rounded-full text-light-on-surface-variant font-label text-label-sm';
        p.innerHTML = '$10 <span class="font-body text-body-sm text-light-on-primary-container">/ month</span>';
        f.innerHTML = '$19 <span class="font-body text-body-sm text-light-on-surface-variant">/ month</span>';
      } else {
        m.className = 'px-gutter-md py-1.5 rounded-full bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm';
        a.className = 'px-gutter-md py-1.5 rounded-full text-light-on-surface-variant font-label text-label-sm';
        p.innerHTML = '$12 <span class="font-body text-body-sm text-light-on-primary-container">/ month</span>';
        f.innerHTML = '$24 <span class="font-body text-body-sm text-light-on-surface-variant">/ month</span>';
      }
    }

    function handleEdContact(e) {
      e.preventDefault();
      document.getElementById('ed-contact-status').classList.remove('hidden');
    }
  </script>
@endsection
