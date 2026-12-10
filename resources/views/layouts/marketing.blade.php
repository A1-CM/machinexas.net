<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6fafb">
    <meta name="description" content="@yield('description', 'A calmer way to learn everyday money skills and organize your household budget.')">
    <title>@yield('title', 'Machinexas — money clarity, one step at a time')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header" data-site-header>
        <div class="container nav-row">
            <a class="brand" href="{{ route('home') }}" aria-label="Machinexas home">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 7h16M6 7v11h12V7M9 11h6M9 14h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span class="brand-name">machinexas.net</span>
            </a>
            <nav class="nav-links" aria-label="Main navigation">
                <a href="{{ route('home') }}#features">What you can do</a>
                <a href="{{ route('home') }}#how-it-works">How it works</a>
                <a href="{{ route('home') }}#pricing">Plans</a>
                <a href="{{ route('home') }}#faq">FAQs</a>
            </nav>
            <div class="nav-actions">
                <a class="text-link" href="{{ route('login') }}">Sign in</a>
                <a class="button" href="{{ route('register') }}">Get started</a>
            </div>
            <button class="mobile-menu" type="button" data-menu-toggle aria-label="Toggle navigation" aria-expanded="false">☰</button>
        </div>
    </header>
    @yield('content')
    <footer class="site-footer">
        <div class="container">
            <div class="footer-row">
                <div>
                    <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 7h16M6 7v11h12V7M9 11h6M9 14h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span><span class="brand-name">machinexas.net</span></a>
                    <p class="footer-copy">Plainspoken financial education and practical budgeting tools for everyday life.</p>
                </div>
                <nav class="footer-links" aria-label="Footer navigation">
                    <a href="{{ route('home') }}#features">Features</a>
                    <a href="{{ route('home') }}#pricing">Plans</a>
                    <a href="{{ route('home') }}#faq">FAQs</a>
                    <a href="mailto:hello@machinexas.net">Contact</a>
                </nav>
            </div>
            <p class="disclaimer">Machinexas provides general financial education and budgeting tools. It is not a bank, financial adviser, or investment service. Summaries use information you enter and are not a guarantee of financial outcomes.</p>
        </div>
    </footer>
    @include('components.cookie-consent-banner')
</body>
</html>
