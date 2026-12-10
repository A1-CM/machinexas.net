<div class="w-full bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col gap-gutter-md">
  <span class="font-label text-label-sm text-light-primary">CONTACT</span>
  <p class="font-headline text-headline-md text-light-on-surface">Tell us what would make budgeting clearer for you.</p>
  @if (session('contact_status'))<p role="status" class="font-body text-body-sm text-light-secondary">{{ session('contact_status') }}</p>@endif
  @if ($errors->has('checkout'))<p role="alert" class="font-body text-body-sm text-light-error">{{ $errors->first('checkout') }}</p>@endif
  @if ($errors->any() && ! $errors->has('checkout'))<div role="alert" class="rounded bg-light-error-container p-gutter-md font-body text-body-sm text-light-on-error-container"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  @if (config('services.turnstile.site_key') && config('services.turnstile.secret_key'))
    <form method="POST" action="{{ route('contact.store') }}" class="flex flex-col gap-gutter-md">@csrf
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-lg">Full name</span><input name="name" value="{{ old('name') }}" autocomplete="name" maxlength="120" required class="w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-lg">Email address</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required class="w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-lg">Subject</span><input name="subject" value="{{ old('subject') }}" maxlength="160" required class="w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-lg">Message</span><textarea name="message" rows="5" maxlength="5000" required class="w-full rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ old('message') }}</textarea></label>
      <div class="sr-only" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
      <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
      <button type="submit" class="self-start inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Send message</button>
    </form>
    @once
      <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce
  @else
    <p class="font-body text-body-sm text-light-on-surface-variant">The secure contact form is not configured yet. Email the team directly and we’ll be glad to help.</p>
    <a href="mailto:hello@machinexas.net" class="self-start inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Email hello@machinexas.net</a>
  @endif
</div>
