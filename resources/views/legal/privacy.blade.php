@extends('layouts.prototype')

@section('title', 'Privacy Notice — Machinexas')
@section('description', 'How Machinexas handles account, budgeting, chat, and contact information.')

@section('content')
<main class="min-h-screen bg-light-surface px-page-margin py-section">
  <article class="mx-auto max-w-4xl rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-6 md:p-12">
    <a class="font-label text-label-sm text-light-primary hover:underline" href="{{ route('home') }}">← Machinexas home</a>
    <h1 class="mt-6 font-display text-headline-lg text-light-on-surface">Privacy notice</h1>
    <p class="font-body text-body-sm text-light-on-surface-variant">Last updated: December 15, 2026</p>
    <p class="mt-6 font-body text-body-md text-light-on-surface-variant">This notice describes how the Machinexas budgeting and financial education service handles information. The product is designed for information you enter yourself. It does not connect to bank accounts, score credit, or provide individualized financial advice. Subscription checkout is hosted by Stripe in test mode.</p>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">Who to contact</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Machinexas Innovations (Pvt) Ltd and Machinexas Innovations Inc. operate the Machinexas service and are responsible for handling personal information described in this notice. The service is intended for users in Sri Lanka and the United States. For privacy questions or requests to either company, write to <a class="text-light-primary underline" href="mailto:hello@machinexas.net">hello@machinexas.net</a>. Include the account email and the request you want us to review.</p>
      <div class="grid gap-4 md:grid-cols-2">
        <div class="rounded-lg border border-light-outline-variant p-4"><h3 class="font-title text-title-md">Sri Lanka</h3><p class="font-body text-body-sm text-light-on-surface-variant">Machinexas Innovations (Pvt) Ltd<br>Cemetery Road, Ettukala,<br>Negombo 11500, Sri Lanka<br><a href="tel:+94127191202">+94 12 719 1202</a></p></div>
        <div class="rounded-lg border border-light-outline-variant p-4"><h3 class="font-title text-title-md">United States</h3><p class="font-body text-body-sm text-light-on-surface-variant">Machinexas Innovations Inc.<br>600 Congress Avenue,<br>Austin, TX 78701, USA<br><a href="tel:+15123470102">+1 512-347-0102</a></p></div>
      </div>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">Information we handle</h2>
      <ul class="list-disc space-y-2 pl-6 font-body text-body-md text-light-on-surface-variant">
        <li><strong>Account details:</strong> your name, email, password hash, account preferences, and—if you choose Google sign-in—the Google account identifier needed to sign you in.</li>
        <li><strong>Budgeting information:</strong> income, expense, and savings entries; descriptions and dates; category budgets; and savings goals you create.</li>
        <li><strong>Coach conversations:</strong> the questions and responses saved in your account, plus basic activity events such as sending a chat message.</li>
        <li><strong>Public chatbot messages:</strong> messages and the recent turns sent from the landing-site chatbot while you use it. These messages are not saved to an account conversation history.</li>
        <li><strong>Contact requests:</strong> the name, email, subject, and message you submit through the contact form.</li>
        <li><strong>Subscription records:</strong> your selected plan and billing interval, subscription status, and Stripe checkout, customer, and subscription identifiers. Card numbers and security codes are entered on Stripe and are not received or stored by Machinexas.</li>
        <li><strong>Technical and security data:</strong> session identifiers and the IP address and browser user agent associated with a session, which may be used to maintain sign-in and protect the service.</li>
      </ul>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">How we use it</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">We use information to provide and secure accounts, display the records and calculations you request, save your learning conversations, manage subscription test records, respond to support requests, and maintain the service. We do not sell personal information. We do not use your budgeting records to make credit decisions.</p>
      <p class="font-body text-body-md text-light-on-surface-variant">Where a privacy law requires a legal basis, processing may be necessary to provide the service you request, to pursue legitimate interests in operating and securing the app and responding to support, to meet legal obligations, or based on your consent where consent is required. You may withdraw consent for future processing where applicable.</p>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">AI coach and service providers</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">When a Groq API key is configured, the signed-in coach sends your current question and up to eight recent messages from that saved conversation to Groq. The public landing-site chatbot also sends your current question and up to eight recent turns in that browser chat to Groq; it does not save those chats to an account conversation history. Financial entries, budgets, and savings goals are not automatically sent by either chatbot. Do not include passwords, bank credentials, full account or card numbers, or government identifiers in chat.</p>
      <p class="font-body text-body-md text-light-on-surface-variant">Groq processes prompts to provide inference. Its <a class="text-light-primary underline" href="https://console.groq.com/docs/your-data" rel="noopener noreferrer" target="_blank">published data notice</a> says inference data is not retained by default, while limited operational or abuse-prevention logs may be retained for up to 30 days; Groq describes its data storage location as the United States. Stripe receives checkout information, including your email, selected plan, and the payment details you enter on its hosted page. The app receives Stripe identifiers and subscription events, but not your card number or security code. This installation is configured to use Stripe test mode only. We cannot control providers’ independent infrastructure or future policy changes. Other providers may include the hosting, database, email, Google sign-in, Google Fonts, and Cloudflare Turnstile services used by this installation. Google-hosted fonts and page images may cause your browser to connect directly to those providers. If Turnstile is enabled on the contact form, Cloudflare receives the challenge token and the request IP address to verify the submission.</p>
      <p class="font-body text-body-md text-light-on-surface-variant">We may also disclose information if needed to meet a legal obligation, respond to a valid legal request, protect users or service security, or address fraud or abuse. If ownership or operation of the service changes, information may be transferred as part of that change subject to this notice and applicable law.</p>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">Cookies and local storage</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">The app uses essential session and security cookies needed for sign-in and form protection. The cookie notice preference is stored in your browser’s local storage. We do not currently install analytics or advertising cookies. See <a class="text-light-primary underline" href="{{ route('terms') }}#cookies">cookie details</a>.</p>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">Retention, security, and your choices</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Account records and saved conversations remain while the account is active. The current application does not have an automatic deletion schedule for account records or contact submissions. You may ask us to access, correct, export, or delete information by emailing hello@machinexas.net. We will review the request and apply any retention required for security, dispute handling, or law. You can also update some profile information in account settings.</p>
      <p class="font-body text-body-md text-light-on-surface-variant">We use access controls and standard application security measures, but no internet transmission or storage system can be guaranteed completely secure. Depending on where you live, local privacy laws may give you rights to access, correct, delete, restrict, object to, or receive a copy of your data, or to complain to a privacy regulator. Contact us to exercise a right; we may need to verify your request.</p>
    </section>

    <section class="mt-8 space-y-3"><h2 class="font-title text-title-lg">International processing and changes</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Machinexas operates with contacts in Sri Lanka and the United States. Service providers may process information in other countries, including the United States. The safeguards and rights applicable to a transfer depend on the service provider and applicable law. We will update this notice when our information practices materially change.</p>
      <p class="font-body text-body-md text-light-on-surface-variant">Founded September 8, 2024. For questions, contact <a class="text-light-primary underline" href="mailto:hello@machinexas.net">hello@machinexas.net</a>.</p>
    </section>
  </article>
</main>
@endsection
