<header class="sticky top-0 z-40 border-b border-white/5 bg-slate-950/70 backdrop-blur-xl">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 lg:px-6">
      <!-- Logo -->
      <a href="#hero" class="group flex items-center gap-3">
        <div class="relative h-10 w-10 overflow-hidden rounded-2xl bg-slate-900/80 ring-2 ring-indigo-500/60 ring-offset-2 ring-offset-slate-950 transition group-hover:-translate-y-0.5 group-hover:ring-indigo-400/80">
          <!-- Simple cube-like logo icon -->
          <div class="absolute inset-0 grid place-items-center">
            <div class="relative h-6 w-6">
              <span class="absolute inset-0 rounded-lg border border-indigo-400/60 bg-indigo-500/10"></span>
              <span class="absolute -left-1 -top-1 h-3 w-3 rounded-md border border-blue-400/70 bg-blue-500/40 blur-[2px]"></span>
              <span class="absolute -right-1 -bottom-1 h-3 w-3 rounded-full border border-indigo-300/70 bg-indigo-400/60 blur-[1px]"></span>
            </div>
          </div>
        </div>
        <div class="flex flex-col leading-tight">
          <span class="font-display text-lg font-semibold tracking-tight text-white">
            Kulino House
          </span>
          <span class="text-[11px] uppercase tracking-[0.18em] text-slate-400">
            Crypto · Gaming · Merch
          </span>
        </div>
      </a>

      <!-- Desktop Nav -->
      <nav class="hidden items-center gap-8 text-sm font-medium text-slate-200 md:flex">
        <a href="#games" class="relative py-1 transition hover:text-indigo-300">
          <span>Game</span>
          <span class="absolute inset-x-0 -bottom-1 h-px origin-left scale-x-0 bg-gradient-to-r from-indigo-400 via-blue-400 to-indigo-300 transition group-hover:scale-x-100 md:group-hover:scale-x-100"></span>
        </a>
        <a href="#products" class="relative py-1 transition hover:text-indigo-300">
          <span>Product</span>
          <span class="absolute inset-x-0 -bottom-1 h-px origin-left scale-x-0 bg-gradient-to-r from-indigo-400 via-blue-400 to-indigo-300 transition group-hover:scale-x-100 md:group-hover:scale-x-100"></span>
        </a>
        <a href="#news" class="relative py-1 transition hover:text-indigo-300">
          <span>News</span>
          <span class="absolute inset-x-0 -bottom-1 h-px origin-left scale-x-0 bg-gradient-to-r from-indigo-400 via-blue-400 to-indigo-300 transition group-hover:scale-x-100 md:group-hover:scale-x-100"></span>
        </a>
      </nav>

      <!-- Wallet Button -->
      <div class="flex items-center gap-2">
        <button @click="openWalletModal" class="relative hidden items-center gap-2 overflow-hidden rounded-full border border-indigo-500/60 bg-gradient-to-r from-indigo-500/15 via-slate-900 to-blue-500/20 px-4 py-2 text-sm font-medium text-indigo-50 shadow-lg shadow-indigo-500/20 transition hover:-translate-y-0.5 hover:border-indigo-400 hover:shadow-xl hover:shadow-indigo-400/30 md:inline-flex">
          <span class="relative flex h-2 w-2">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-indigo-400 opacity-75"></span>
            <span class="relative inline-flex h-2 w-2 rounded-full bg-indigo-300"></span>
          </span>
          <span x-text="connectedWalletLabel"></span>
        </button>

        <!-- Mobile menu button -->
        <button @click="mobileNavOpen = !mobileNavOpen" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/10 bg-slate-900/80 text-slate-200 shadow-sm shadow-slate-900/60 transition hover:border-indigo-400/70 hover:text-indigo-200 md:hidden">
          <svg x-show="!mobileNavOpen" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
          </svg>
          <svg x-show="mobileNavOpen" x-cloak xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M6 18L18 6" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Nav Panel -->
    <div x-show="mobileNavOpen" x-transition.opacity.duration.200ms class="border-t border-white/5 bg-slate-950/95 px-4 pb-4 pt-2 md:hidden">
      <nav class="flex flex-col gap-2 text-sm font-medium text-slate-200">
        <a href="#games" @click="mobileNavOpen=false" class="rounded-lg px-3 py-2 transition hover:bg-slate-800/80 hover:text-indigo-300">Game</a>
        <a href="#products" @click="mobileNavOpen=false" class="rounded-lg px-3 py-2 transition hover:bg-slate-800/80 hover:text-indigo-300">Product</a>
        <a href="#news" @click="mobileNavOpen=false" class="rounded-lg px-3 py-2 transition hover:bg-slate-800/80 hover:text-indigo-300">News</a>
        <button @click="openWalletModal" class="mt-1 inline-flex items-center justify-center gap-2 rounded-full border border-indigo-500/70 bg-gradient-to-r from-indigo-500/15 via-slate-950 to-blue-500/25 px-3 py-2 text-xs font-medium text-indigo-50 shadow-lg shadow-indigo-500/20 transition hover:border-indigo-400 hover:text-indigo-100">
          <span class="relative flex h-2 w-2">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-indigo-400 opacity-75"></span>
            <span class="relative inline-flex h-2 w-2 rounded-full bg-indigo-300"></span>
          </span>
          <span x-text="connectedWalletLabel"></span>
        </button>
      </nav>
    </div>
  </header>