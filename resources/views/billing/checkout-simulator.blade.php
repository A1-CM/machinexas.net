@extends('layouts.prototype')
@section('title', 'Test checkout — Machinexas')
@section('content')
<main class="min-h-screen flex items-center justify-center px-page-margin py-section">
  <section class="w-full max-w-xl bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col gap-gutter-lg">
    <div class="flex flex-col gap-gutter-xs">
      <p class="font-label text-label-sm uppercase tracking-wide text-light-primary">Local test environment</p>
      <h1 class="font-headline text-headline-md text-light-on-surface">Checkout</h1>
      <p class="font-body text-body-md text-light-on-surface-variant">{{ $plan['name'] }} · {{ $interval === 'year' ? 'Annual' : 'Monthly' }} · {{ $interval === 'year' ? $plan['annual_display'].' / month, billed '.$plan['annual_total'].' yearly' : $plan['monthly_display'].' / month' }}</p>
    </div>

    <div class="rounded-lg bg-light-secondary-container p-gutter-md font-body text-body-sm text-light-on-secondary-container">
      This local-only test checks card number format with a Luhn checksum. Card fields are used only for this request, are not saved, and are never sent to a payment gateway. No payment is processed.
    </div>

    @if ($errors->any())
      <div role="alert" class="rounded-lg bg-light-error-container p-gutter-md font-body text-body-sm text-light-on-error-container">
        <p>Please review the checkout details.</p>
        <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
      </div>
    @endif

    <form id="test-checkout-form" method="POST" action="{{ route('checkout.test.complete', ['plan' => $planKey, 'interval' => $interval]) }}" class="flex flex-col gap-gutter-md" autocomplete="off">
      @csrf
      <label class="flex flex-col gap-1 font-label text-label-sm text-light-on-surface">
        Name on card
        <input type="text" name="cardholder_name" required maxlength="120" autocomplete="off" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-3 font-body text-body-md">
      </label>
      <label class="flex flex-col gap-1 font-label text-label-sm text-light-on-surface">
        Card number
        <input id="test-card-number" type="text" name="card_number" required inputmode="numeric" maxlength="23" autocomplete="off" placeholder="4242 4242 4242 4242" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-3 font-mono text-body-md">
      </label>
      <div class="grid grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-1 font-label text-label-sm text-light-on-surface">
          Expiry
          <input type="month" name="expiry" required autocomplete="off" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-3 font-body text-body-md">
        </label>
        <label class="flex flex-col gap-1 font-label text-label-sm text-light-on-surface">
          Security code
          <input type="password" name="security_code" required inputmode="numeric" minlength="3" maxlength="4" autocomplete="new-password" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-3 font-body text-body-md">
        </label>
      </div>
      <p id="card-number-feedback" aria-live="polite" class="font-body text-body-sm text-light-on-surface-variant">Use a test number that passes the Luhn checksum.</p>
      <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Complete test checkout</button>
    </form>
    <a href="{{ route('home') }}#pricing" class="font-label text-label-sm text-light-primary hover:underline">Return to plans</a>
  </section>
</main>
<script>
  document.getElementById('test-checkout-form').addEventListener('submit', function (event) {
    const input = document.getElementById('test-card-number');
    const digits = input.value.replace(/\D/g, '');
    let sum = 0;
    let doubleDigit = false;

    for (let index = digits.length - 1; index >= 0; index -= 1) {
      let digit = Number(digits[index]);

      if (doubleDigit) {
        digit *= 2;
        if (digit > 9) digit -= 9;
      }

      sum += digit;
      doubleDigit = !doubleDigit;
    }

    if (digits.length < 12 || digits.length > 19 || sum % 10 !== 0) {
      event.preventDefault();
      input.setCustomValidity('Enter a test number with a valid Luhn checksum.');
      input.reportValidity();
      return;
    }

    input.setCustomValidity('');
    document.getElementById('card-number-feedback').textContent = 'Card number checksum passed. Completing the local test checkout.';
  });

  document.getElementById('test-card-number').addEventListener('input', function () {
    this.setCustomValidity('');
  });
</script>
@endsection
