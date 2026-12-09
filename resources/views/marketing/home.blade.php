@extends('layouts.marketing')

@section('title', 'Machinexas — a clearer view of your everyday money')
@section('description', 'Learn everyday money skills, record what comes in and goes out, and shape a budget that fits your life.')

@section('content')
<main>
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">A little more clarity, every day</span>
                <h1>Make room for <em>money clarity.</em></h1>
                <p class="lead">Learn the basics, keep your spending in view, and make a plan for what matters to you. One calm place to work with the numbers you choose to enter.</p>
                <div class="hero-actions">
                    <a class="button" href="{{ route('register') }}">Start your budget <span aria-hidden="true">→</span></a>
                    <a class="button secondary" href="#how-it-works">See how it works</a>
                </div>
                <p class="fine-print">No bank connection required. You stay in control of the information you add.</p>
            </div>
            <div class="hero-art" aria-label="Example monthly budget overview">
                <div class="preview-card">
                    <div class="preview-top"><span class="preview-title">A simple monthly view</span><span class="period">Illustrative example</span></div>
                    <div class="metric-row">
                        <div class="metric"><small>Income recorded</small><strong>$4,200</strong></div>
                        <div class="metric"><small>Expenses recorded</small><strong>$2,760</strong></div>
                    </div>
                    <div class="spend-head"><span>Spending by category</span><span>This month</span></div>
                    <div class="spend-list">
                        <div class="spend-item"><span>Home &amp; bills</span><span>$1,450 / $1,600</span><div class="progress"><i style="width:91%"></i></div></div>
                        <div class="spend-item"><span>Food &amp; groceries</span><span>$510 / $650</span><div class="progress"><i style="width:78%"></i></div></div>
                        <div class="spend-item"><span>Getting around</span><span>$240 / $320</span><div class="progress"><i style="width:75%"></i></div></div>
                    </div>
                    <div class="preview-note">Example figures only. Your workspace reflects the records and budgets you add.</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="features">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Made for everyday money</span>
                <h2>Small habits. A clearer picture.</h2>
                <p>Keep the moving parts of your personal budget together, with explanations that make financial concepts easier to approach.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">↗</span><h3>Know what comes in and goes out</h3><p>Record income and expenses with a date, category, and note. Review your entries whenever you need a clearer picture.</p></article>
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">▤</span><h3>Give your spending a plan</h3><p>Set monthly category limits and see how recorded spending compares as the month moves along.</p></article>
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">◎</span><h3>Keep a goal in sight</h3><p>Create savings targets, add contributions you have made, and follow your progress over time.</p></article>
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">✳</span><h3>Ask a money question</h3><p>Explore plain-language explanations of budgeting, saving, and common personal finance terms.</p></article>
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">▥</span><h3>Review your month</h3><p>See summaries calculated from the financial records you enter, including category totals and remaining budget.</p></article>
                <article class="feature-card"><span class="feature-icon" aria-hidden="true">⌂</span><h3>Keep your information yours</h3><p>Your workspace is private to your account. Machinexas does not need a bank connection to help you organize a budget.</p></article>
            </div>
        </div>
    </section>

    <section class="manifesto">
        <div class="container manifesto-row">
            <h2>No guilt, no confusing jargon. Just your numbers and a next step you can understand.</h2>
            <p>Machinexas is a personal finance learning and budgeting workspace. It does not move money or make financial decisions for you.</p>
        </div>
    </section>

    <section class="section soft" id="how-it-works">
        <div class="container">
            <div class="section-heading"><span class="eyebrow">A simple starting point</span><h2>Build a money routine that fits.</h2><p>Start with what you know today, then add detail when it is useful.</p></div>
            <div class="steps">
                <article class="step"><h3>Add the basics</h3><p>Record your income, regular bills, and everyday spending. Everything is entered by you.</p></article>
                <article class="step"><h3>Choose a plan</h3><p>Set a spending limit for the categories that matter to your household and adjust as life changes.</p></article>
                <article class="step"><h3>Learn and review</h3><p>Check your progress, explore a short lesson, or ask for a general explanation of a money topic.</p></article>
            </div>
        </div>
    </section>

    <section class="section" id="pricing">
        <div class="container">
            <div class="section-heading"><span class="eyebrow">Plans</span><h2>Start simple. Grow at your pace.</h2><p>Plan names and prices are still being shaped. No subscriptions or payments are available in this early release.</p></div>
            <div class="pricing-grid">
                <article class="price-card"><span class="price-label">For getting started</span><h3>Everyday</h3><div class="price">Free</div><p class="price-description">A straightforward place to begin organizing your personal budget.</p><ul><li>Income and expense records</li><li>Monthly category budgets</li><li>Basic learning resources</li></ul><a class="button secondary" href="{{ route('register') }}">Create an account</a></article>
                <article class="price-card featured"><span class="price-label">A possible next step</span><h3>Plus</h3><div class="price">Planned</div><p class="price-description">Expanded learning and reporting ideas are under consideration.</p><ul><li>More detailed budget summaries</li><li>Additional learning paths</li><li>Flexible planning periods</li></ul><a class="button light" href="#contact">Share your interest</a></article>
                <article class="price-card"><span class="price-label">For shared learning</span><h3>Household</h3><div class="price">Planned</div><p class="price-description">Household and group features may be explored in a future release.</p><ul><li>Shared planning concepts</li><li>Guided learning resources</li><li>Flexible goal tracking</li></ul><a class="button secondary" href="#contact">Share your interest</a></article>
            </div>
        </div>
    </section>

    <section class="section soft" id="faq">
        <div class="container">
            <div class="section-heading"><span class="eyebrow">Good to know</span><h2>Questions, answered plainly.</h2></div>
            <div class="faq-grid">
                <article class="faq-card"><h3>Do I need to connect a bank account?</h3><p>No. The initial product is designed around information you enter yourself. Bank synchronization is not included.</p></article>
                <article class="faq-card"><h3>Is the chatbot a financial adviser?</h3><p>No. Chat responses are intended for general education and budgeting guidance, not individualized or regulated advice.</p></article>
                <article class="faq-card"><h3>Will it make payments or move money?</h3><p>No. Machinexas is an educational and organizational tool, not a banking or payment service.</p></article>
                <article class="faq-card"><h3>Are the numbers in the preview real?</h3><p>No. The dashboard figures on this page are illustrative examples. Your summaries will be calculated from the records you add.</p></article>
            </div>
        </div>
    </section>

    <section class="cta-band" id="contact">
        <div class="container cta-row">
            <div><h2>Ready for a calmer money check-in?</h2><p>Create a private workspace and start with one category or one question.</p></div>
            <a class="button" href="{{ route('register') }}">Get started <span aria-hidden="true">→</span></a>
        </div>
    </section>
</main>
@endsection
