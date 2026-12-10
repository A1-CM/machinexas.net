<footer class="site-footer border-t border-light-outline-variant bg-light-surface-container-low" id="site-footer">
  <div class="mx-auto max-w-[1200px] px-page-margin py-12">
    <div class="grid gap-10 md:grid-cols-[1.4fr_1fr_1fr]">
      <div>
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-light-on-surface" aria-label="Machinexas home">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-light-primary text-light-on-primary" aria-hidden="true"><span class="material-symbols-outlined text-[19px]">account_balance_wallet</span></span>
          <span class="font-title text-title-md">machinexas.net</span>
        </a>
        <p class="mt-4 max-w-sm font-body text-body-sm leading-6 text-light-on-surface-variant">Practical budgeting tools and plainspoken financial education for everyday decisions.</p>
      </div>
      <nav class="grid grid-cols-2 content-start gap-x-6 gap-y-3 font-label text-label-sm text-light-on-surface-variant" aria-label="Footer pages">
        <a class="hover:text-light-primary" href="{{ route('home') }}">Home</a>
        <a class="hover:text-light-primary" href="{{ route('about') }}">About</a>
        <a class="hover:text-light-primary" href="{{ route('product') }}">Product</a>
        <a class="hover:text-light-primary" href="{{ route('home') }}#contact">Contact</a>
        <a class="hover:text-light-primary" href="{{ route('privacy') }}">Privacy</a>
        <a class="hover:text-light-primary" href="{{ route('terms') }}">Terms</a>
        <button class="text-left hover:text-light-primary" type="button" data-cookie-settings>Cookie settings</button>
      </nav>
      <div class="social-area">
        <h2 class="font-label text-label-sm text-light-on-surface">Follow Machinexas</h2>
        <div id="site-social-icons" class="mt-3" aria-label="Social media links"></div>
        <p class="mt-2 font-body text-body-sm text-light-on-surface-variant">Social profiles are coming soon.</p>
      </div>
    </div>
    <div class="mt-9 border-t border-light-outline-variant pt-5">
      <p class="max-w-4xl font-body text-body-sm leading-6 text-light-on-surface-variant">Machinexas provides general financial education and budgeting tools. It is not a bank, financial adviser, or investment service. Summaries use information you enter and do not guarantee financial outcomes.</p>
      <p class="mt-4 font-body text-body-sm text-light-on-surface-variant">© {{ date('Y') }} Machinexas. All rights reserved.</p>
    </div>
  </div>
</footer>
