<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FAFAF8">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <title>@yield('title', 'Workspace — Machinexas')</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell">
    <aside class="app-sidebar">
        <a class="brand" href="{{ route('dashboard') }}" aria-label="Machinexas dashboard"><img class="brand-logo" src="{{ asset('images/machinexas-logo.webp') }}" alt="Machinexas" width="128" height="34"></a>
        <nav class="app-nav" aria-label="Workspace">
            <a @class(['active' => request()->routeIs('dashboard')]) @if (request()->routeIs('dashboard')) aria-current="page" @endif href="{{ route('dashboard') }}"><span class="material-symbols-outlined text-[18px]">space_dashboard</span>Overview</a>
            <a @class(['active' => request()->routeIs('records.*')]) @if (request()->routeIs('records.*')) aria-current="page" @endif href="{{ route('records.index') }}"><span class="material-symbols-outlined text-[18px]">receipt_long</span>Records</a>
            <a @class(['active' => request()->routeIs('activity.*')]) @if (request()->routeIs('activity.*')) aria-current="page" @endif href="{{ route('activity.index') }}"><span class="material-symbols-outlined text-[18px]">history</span>Activity</a>
            <a @class(['active' => request()->routeIs('budgets.*')]) @if (request()->routeIs('budgets.*')) aria-current="page" @endif href="{{ route('budgets.index') }}"><span class="material-symbols-outlined text-[18px]">pie_chart</span>Budgets</a>
            <a @class(['active' => request()->routeIs('goals.*')]) @if (request()->routeIs('goals.*')) aria-current="page" @endif href="{{ route('goals.index') }}"><span class="material-symbols-outlined text-[18px]">savings</span>Goals</a>
            <a @class(['active' => request()->routeIs('insights.*')]) @if (request()->routeIs('insights.*')) aria-current="page" @endif href="{{ route('insights.index') }}"><span class="material-symbols-outlined text-[18px]">query_stats</span>Insights</a>
            <a @class(['active' => request()->routeIs('coach.*')]) @if (request()->routeIs('coach.*')) aria-current="page" @endif href="{{ route('coach.index') }}"><span class="material-symbols-outlined text-[18px]">chat</span>Money Coach</a>
            <a @class(['active' => request()->routeIs('learning.*')]) @if (request()->routeIs('learning.*')) aria-current="page" @endif href="{{ route('learning.index') }}"><span class="material-symbols-outlined text-[18px]">menu_book</span>Lessons</a>
            <a @class(['active' => request()->routeIs('settings.*')]) @if (request()->routeIs('settings.*')) aria-current="page" @endif href="{{ route('settings.index') }}"><span class="material-symbols-outlined text-[18px]">settings</span>Settings</a>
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
                    <a href="{{ route('dashboard') }}">Overview</a><a href="{{ route('records.index') }}">Records</a><a href="{{ route('activity.index') }}">Activity</a><a href="{{ route('budgets.index') }}">Budgets</a><a href="{{ route('goals.index') }}">Goals</a><a href="{{ route('insights.index') }}">Insights</a><a href="{{ route('coach.index') }}">Coach</a><a href="{{ route('learning.index') }}">Lessons</a><a href="{{ route('settings.index') }}">Settings</a>@if (auth()->user()->is_admin)<a href="{{ route('admin.index') }}">Admin</a>@endif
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
