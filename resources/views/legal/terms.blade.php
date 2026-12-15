@extends('layouts.prototype')

@section('title', 'Terms of Use — Machinexas')
@section('description', 'Terms for using the Machinexas budgeting and financial education service.')

@section('content')
<main class="min-h-screen bg-light-surface px-page-margin py-section">
  <article class="mx-auto max-w-4xl rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-6 md:p-12">
    <a class="font-label text-label-sm text-light-primary hover:underline" href="{{ route('home') }}">← Machinexas home</a>
    <h1 class="mt-6 font-display text-headline-lg text-light-on-surface">Terms of use</h1>
    <p class="font-body text-body-sm text-light-on-surface-variant">Last updated: December 15, 2026</p>
    <p class="mt-6 font-body text-body-md text-light-on-surface-variant">These terms apply when you use Machinexas, a budgeting workspace and financial education service. By creating an account or using the service, you agree to these terms. If you do not agree, do not use the service.</p>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">Company and contact</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Machinexas Innovations (Pvt) Ltd and Machinexas Innovations Inc. operate the Machinexas service for users in Sri Lanka and the United States. These Terms apply to use of the service provided by either or both companies. For help or a question about these terms, email <a class="text-light-primary underline" href="mailto:hello@machinexas.net">hello@machinexas.net</a>.</p>
      <div class="grid gap-4 md:grid-cols-2">
        <div class="rounded-lg border border-light-outline-variant p-4"><h3 class="font-title text-title-md">Sri Lanka</h3><p class="font-body text-body-sm text-light-on-surface-variant">Machinexas Innovations (Pvt) Ltd<br>Cemetery Road, Ettukala,<br>Negombo 11500, Sri Lanka<br><a href="tel:+94127191202">+94 12 719 1202</a></p></div>
        <div class="rounded-lg border border-light-outline-variant p-4"><h3 class="font-title text-title-md">United States</h3><p class="font-body text-body-sm text-light-on-surface-variant">Machinexas Innovations Inc.<br>600 Congress Avenue,<br>Austin, TX 78701, USA<br><a href="tel:+15123470102">+1 512-347-0102</a></p></div>
      </div>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">What the service does</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Machinexas lets you enter and review income, expenses, budgets, savings goals, and general learning questions. You are responsible for the information you enter and for reviewing calculations before relying on them. The service does not connect to banks, move money, provide credit scores, or act as a financial institution.</p>
      <p class="font-body text-body-md text-light-on-surface-variant">All lessons, summaries, chatbot replies, and examples are general education. They are not individualized financial, investment, tax, legal, or credit advice, and do not account for your complete circumstances. Consult a qualified professional for advice about a decision affecting you.</p>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">AI coach and your account</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">The signed-in AI coach and public landing-site chatbot may use Groq to generate responses when configured. Your current question and up to eight recent turns may be sent to that provider. Neither chatbot automatically inspects your saved budget or records; public chatbot messages are not saved to an account conversation history. Responses can be incomplete, inaccurate, or unsuitable, so check important information independently. Do not submit passwords, bank credentials, full card or account numbers, or government identifiers.</p>
      <p class="font-body text-body-md text-light-on-surface-variant">Keep your sign-in details private and provide accurate account information. You are responsible for activity under your account. Tell us promptly if you believe your account has been accessed without permission. You may request account closure by emailing hello@machinexas.net; our Privacy Notice explains how to make a deletion request. You may not misuse the service, interfere with its operation, attempt unauthorized access, or use it unlawfully.</p>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">Plans and Stripe test checkout</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Plan prices are processed by Stripe Checkout. This installation accepts Stripe test-mode keys only, so checkout uses Stripe’s test environment and does not move real money. You enter payment details directly on Stripe; Machinexas does not receive or store card numbers or security codes. We store your selected plan, billing interval, Stripe customer and subscription identifiers, and subscription status. Paid product entitlements are not currently enabled by a successful test checkout.</p>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">Service availability and third parties</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">We may update, suspend, or discontinue features and may restrict access where needed to protect users or the service. The service depends on third-party infrastructure such as hosting, authentication, Stripe for hosted test checkout, and—when configured—AI processing. Those providers may have their own terms and privacy practices. We do not guarantee uninterrupted or error-free access.</p>
    </section>

    <section id="cookies" class="mt-8 space-y-3"><h2 class="font-title text-title-lg">Cookies</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Essential session and security cookies support sign-in and protect forms. The notice preference is stored in local storage on your device. Machinexas does not currently use optional analytics or advertising cookies. If that changes, this notice and the cookie controls will be updated before optional cookies are used.</p>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">Content, suspension, and liability</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">You keep ownership of information you submit. You give Machinexas permission to process it only as needed to operate and support the service, as described in the <a class="text-light-primary underline" href="{{ route('privacy') }}">Privacy Notice</a>. Machinexas retains its service, branding, and educational content. We may suspend or close an account for a serious or repeated breach of these terms, security concerns, or a legal requirement.</p>
      <p class="font-body text-body-md text-light-on-surface-variant">To the extent permitted by law, Machinexas is not responsible for indirect losses or decisions made in reliance on general educational content, incomplete user-entered records, or temporary service interruptions. Nothing in these terms removes rights or remedies that applicable law does not allow us to exclude, including liability that cannot legally be limited.</p>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">Changes and questions</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">We may revise these terms as the service changes. The updated date above shows when this page was last revised. Continued use after a material change means you accept the updated terms where permitted by law. These terms do not select a governing law or limit mandatory consumer protections that apply where you live.</p>
      <p class="font-body text-body-md text-light-on-surface-variant">Founded September 8, 2024. Contact <a class="text-light-primary underline" href="mailto:hello@machinexas.net">hello@machinexas.net</a> for help or questions.</p>
    </section>
  </article>
</main>
@endsection
