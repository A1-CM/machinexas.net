<header class="sticky top-0 z-30 border-b border-light-outline-variant bg-light-surface/95 backdrop-blur" data-marketing-header>
  <div class="mx-auto flex h-16 max-w-[1200px] items-center justify-between gap-4 px-page-margin">
    <a href="{{ route('home') }}" class="flex items-center gap-2 text-light-on-surface" aria-label="Machinexas home">
      <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-light-primary text-light-on-primary" aria-hidden="true">
        <span class="material-symbols-outlined text-[19px]">account_balance_wallet</span>
      </span>
      <span class="font-title text-title-md">machinexas.net</span>
    </a>
    <button class="marketing-menu-toggle" type="button" data-marketing-menu-toggle aria-label="Open navigation menu" aria-expanded="false">
      <span class="material-symbols-outlined" aria-hidden="true">menu</span>
    </button>
    <nav class="marketing-nav" data-marketing-nav aria-label="Primary navigation">
      <a href="{{ route('product') }}">Product</a>
      <a href="{{ route('about') }}">About</a>
      <a href="{{ route('home') }}#story-features">Approach</a>
      <a href="{{ route('home') }}#pricing">Pricing</a>
      <a href="{{ route('home') }}#contact">Contact</a>
    </nav>
    <div class="marketing-nav-actions">
      <a class="marketing-sign-in" href="{{ route('login') }}">Sign in</a>
      <a class="marketing-nav-cta" href="{{ route('product') }}">Explore product <span aria-hidden="true">↗</span></a>
    </div>
  </div>
</header>
