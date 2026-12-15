@extends('layouts.workspace')
@section('title', 'Preferences — Machinexas')
@section('page-title', 'Account preferences')
@section('content')
<section class="panel" style="max-width:720px">
    <h2 style="font-size:14px;margin-top:0">Account currency</h2>
    <p style="font-size:12px;color:#566267;line-height:1.7">Choose the currency you use before adding records or plans. All amounts in your workspace use this one currency code. Machinexas does not convert values between currencies.</p>
    @if ($hasAmounts)<p class="status-message">Currency is locked because this account already has financial records or plans. This keeps existing amounts from being reinterpreted.</p>@else
        <form method="POST" action="{{ route('settings.update') }}">@csrf @method('PUT')
            <div class="field"><label for="name">Name</label><input id="name" name="name" maxlength="120" value="{{ auth()->user()->name }}" required></div>
            <div class="field"><label for="currency">Choose a currency before adding records</label><select name="currency" id="currency">@foreach ($currencies as $currency)<option value="{{ $currency }}" @selected(auth()->user()->currency === $currency)>{{ $currency }}</option>@endforeach</select></div>
            <button class="button" type="submit">Save preferences</button>
        </form>
    @endif
    <p style="font-size:11px;color:#68787d;margin-top:22px">Signed in as {{ auth()->user()->email }}.</p>
</section>
<section class="panel" style="max-width:720px">
    <h2 style="font-size:14px;margin-top:0">Change password</h2>
    <form method="POST" action="{{ route('settings.password.update') }}">@csrf @method('PUT')
        <div class="field"><label for="current_password">Current password</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required></div>
        <div class="field"><label for="password">New password</label><input id="password" name="password" type="password" autocomplete="new-password" required></div>
        <div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
        <button class="button" type="submit">Change password</button>
    </form>
</section>
@endsection
