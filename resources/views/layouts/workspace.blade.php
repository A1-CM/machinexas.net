<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6fafb">
    <title>@yield('title', 'Workspace — Machinexas')</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell">
    <aside class="app-sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark" aria-hidden="true"><span class="material-symbols-outlined text-[18px]">account_balance_wallet</span></span><span class="brand-name">machinexas.net</span></a>
        <nav class="app-nav" aria-label="Workspace">
            <a class="active" href="{{ route('dashboard') }}#coach"><span class="material-symbols-outlined text-[18px]">chat_bubble</span>AI Coach</a>
            <a href="{{ route('dashboard') }}#budget"><span class="material-symbols-outlined text-[18px]">pie_chart</span>Monthly Budget</a>
            <a href="{{ route('learning.index') }}"><span class="material-symbols-outlined text-[18px]">menu_book</span>Money Lessons</a>
            <a href="{{ route('dashboard') }}#goals"><span class="material-symbols-outlined text-[18px]">savings</span>Savings Goals</a>
            <a href="{{ route('dashboard') }}#records">Income &amp; expenses</a>
            <a href="{{ route('settings.index') }}">Household settings</a>
            @if (auth()->user()->is_admin)<a href="{{ route('admin.index') }}">Administration</a><a href="{{ route('admin.users.index') }}">Manage accounts</a><a href="{{ route('admin.lessons.index') }}">Manage lessons</a>@endif
        </nav>
        <div class="account-identity">
            <span class="account-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></span>
        </div>
    </aside>
    <main class="app-main">
        <header class="app-topbar">
            <div>
                <nav class="mobile-app-menu" aria-label="Workspace">
                    <a href="{{ route('dashboard') }}">Overview</a><a href="{{ route('dashboard') }}#records">Records</a><a href="{{ route('dashboard') }}#budgets">Budgets</a><a href="{{ route('dashboard') }}#goals">Goals</a><a href="{{ route('coach.index') }}">Chat</a><a href="{{ route('learning.index') }}">Lessons</a><a href="{{ route('settings.index') }}">Settings</a>@if (auth()->user()->is_admin)<a href="{{ route('admin.index') }}">Admin</a>@endif
                </nav>
                <h1>@yield('page-title', 'Household AI Coach')</h1>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="button secondary small" type="submit">Sign out</button></form>
        </header>
        @if (session('status'))<p class="status-message" role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<div class="alert" role="alert"><ul class="form-errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <div class="app-content">@yield('content')</div>
    </main>
</div>
@include('components.cookie-consent-banner')
</body>
</html>
