<header class="sticky top-0 z-40 border-b border-white/5 bg-slate-950/70 backdrop-blur-xl">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 lg:px-6">
        <!-- Logo -->
        <a href="#hero" class="group flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Kulino House Logo"
                class="h-12 w-12 object-contain transition group-hover:-translate-y-0.5" />
            <div class="flex flex-col leading-tight">
                <span class="font-display text-lg font-semibold tracking-tight text-white">
                    Kulino House
                </span>
                <span class="text-[11px] uppercase tracking-[0.18em] text-slate-400">
                    {{ __('Crypto · Gaming · Merch') }}
                </span>
            </div>
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden items-center gap-8 text-sm font-medium text-slate-200 md:flex">
            <a href="#games" class="relative py-1 transition hover:text-indigo-300">
                <span>{{ __('Game') }}</span>
                <span
                    class="absolute inset-x-0 -bottom-1 h-px origin-left scale-x-0 bg-gradient-to-r from-indigo-400 via-blue-400 to-indigo-300 transition group-hover:scale-x-100 md:group-hover:scale-x-100"></span>
            </a>
            <a href="#products" class="relative py-1 transition hover:text-indigo-300">
                <span>{{ __('Product') }}</span>
                <span
                    class="absolute inset-x-0 -bottom-1 h-px origin-left scale-x-0 bg-gradient-to-r from-indigo-400 via-blue-400 to-indigo-300 transition group-hover:scale-x-100 md:group-hover:scale-x-100"></span>
            </a>
            <a href="#news" class="relative py-1 transition hover:text-indigo-300">
                <span>{{ __('News') }}</span>
                <span
                    class="absolute inset-x-0 -bottom-1 h-px origin-left scale-x-0 bg-gradient-to-r from-indigo-400 via-blue-400 to-indigo-300 transition group-hover:scale-x-100 md:group-hover:scale-x-100"></span>
            </a>
        </nav>

        <!-- Wallet Button -->
        <div class="flex items-center gap-2">
            @auth
                <a href="{{ route('admin.dashboard') }}"
                    class="hidden md:inline-flex items-center gap-1.5 rounded-full border border-indigo-500/30 bg-slate-900/60 px-4 py-2 text-sm font-medium text-indigo-300 transition duration-300 hover:scale-105 hover:bg-slate-800 hover:text-white hover:shadow-lg hover:shadow-indigo-500/10">
                    {{ __('Dashboard') }}
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="hidden md:inline-flex items-center gap-1.5 rounded-full border border-red-500/30 bg-red-900/10 px-4 py-2 text-sm font-medium text-red-300 transition duration-300 hover:scale-105 hover:bg-red-900/20 hover:text-red-200">
                        {{ __('Logout') }}
                    </button>
                </form>
            @else
                <a href="{{ route('admin.login') }}"
                    class="hidden md:inline-flex items-center gap-1.5 rounded-full border border-slate-600/30 bg-slate-900/60 px-4 py-2 text-sm font-medium text-slate-300 transition duration-300 hover:scale-105 hover:bg-slate-800 hover:text-white hover:shadow-lg hover:shadow-slate-500/10">
                    {{ __('Login') }}
                </a>
                <a href="{{ route('register') }}"
                    class="hidden md:inline-flex items-center gap-1.5 rounded-full border border-indigo-500/60 bg-indigo-500/10 px-4 py-2 text-sm font-medium text-indigo-300 transition duration-300 hover:scale-105 hover:bg-indigo-500/20 hover:text-white hover:shadow-lg hover:shadow-indigo-500/20">
                    {{ __('Sign Up') }}
                </a>
            @endauth
            <button @click="openWalletModal"
                class="relative hidden items-center gap-2 overflow-hidden rounded-full border border-indigo-500/60 bg-gradient-to-r from-indigo-500/15 via-slate-900 to-blue-500/20 px-4 py-2 text-sm font-medium text-indigo-50 shadow-lg shadow-indigo-500/20 transition duration-300 hover:scale-105 hover:-translate-y-0.5 hover:border-indigo-400 hover:shadow-xl hover:shadow-indigo-400/30 md:inline-flex">
                <span class="relative flex h-2 w-2">
                    <span
                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-indigo-300"></span>
                </span>
                <span x-text="connectedWalletLabel"></span>
            </button>

            <!-- Language Dropdown -->
            <div class="relative hidden md:block" x-data="{ langOpen: false }">
                <button @click="langOpen = !langOpen" @click.outside="langOpen = false"
                    class="flex items-center gap-1 rounded-full border border-white/10 p-2 text-slate-300 transition hover:bg-white/5 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" y1="12" x2="22" y2="12"></line>
                        <path
                            d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z">
                        </path>
                    </svg>
                    <span class="text-xs font-medium uppercase">{{ app()->getLocale() }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
                <div x-show="langOpen" x-transition.origin.top.right x-cloak
                    class="absolute right-0 mt-2 w-32 overflow-hidden rounded-xl border border-white/10 bg-slate-900 shadow-xl backdrop-blur-md">
                    <div class="flex flex-col py-1">
                        @foreach ([
        'id' => 'Indonesia',
        'en' => 'English',
        'ar' => 'Arabic',
        'zh' => 'China',
        'de' => 'German',
        'nl' => 'Belanda',
        'es' => 'Spanyol',
    ] as $code => $name)
                            <a href="{{ route('lang.switch', $code) }}"
                                class="px-4 py-2 text-xs font-medium text-slate-300 hover:bg-white/10 hover:text-white {{ app()->getLocale() == $code ? 'bg-indigo-500/20 text-indigo-300' : '' }}">
                                {{ $name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Mobile menu button -->
            <button @click="mobileNavOpen = !mobileNavOpen"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/10 bg-slate-900/80 text-slate-200 shadow-sm shadow-slate-900/60 transition hover:border-indigo-400/70 hover:text-indigo-200 md:hidden">
                <svg x-show="!mobileNavOpen" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5"
                    fill="none" stroke="currentColor" stroke-width="1.6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-show="mobileNavOpen" x-cloak xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M6 18L18 6" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Nav Panel -->
    <div x-show="mobileNavOpen" x-transition.opacity.duration.200ms
        class="border-t border-white/5 bg-slate-950/95 px-4 pb-4 pt-2 md:hidden">
        <nav class="flex flex-col gap-2 text-sm font-medium text-slate-200">
            <a href="#games" @click="mobileNavOpen=false"
                class="rounded-lg px-3 py-2 transition hover:bg-slate-800/80 hover:text-indigo-300">Game</a>
            <a href="#products" @click="mobileNavOpen=false"
                class="rounded-lg px-3 py-2 transition hover:bg-slate-800/80 hover:text-indigo-300">Product</a>
            <a href="#news" @click="mobileNavOpen=false"
                class="rounded-lg px-3 py-2 transition hover:bg-slate-800/80 hover:text-indigo-300">News</a>

            <div class="my-2 h-px bg-white/5"></div>

            @auth
                <a href="{{ route('admin.dashboard') }}"
                    class="rounded-lg px-3 py-2 text-indigo-300 transition hover:bg-indigo-500/10">Dashboard</a>
                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="w-full text-left rounded-lg px-3 py-2 text-red-300 transition hover:bg-red-500/10">Logout</button>
                </form>
            @else
                <a href="{{ route('admin.login') }}"
                    class="rounded-lg px-3 py-2 text-slate-300 transition hover:bg-slate-800">Login</a>
                <a href="{{ route('register') }}"
                    class="rounded-lg px-3 py-2 text-indigo-300 transition hover:bg-indigo-500/10">Sign Up</a>
            @endauth

            <button @click="openWalletModal"
                class="mt-2 inline-flex items-center justify-center gap-2 rounded-full border border-indigo-500/70 bg-gradient-to-r from-indigo-500/15 via-slate-900 to-blue-500/25 px-3 py-2 text-xs font-medium text-indigo-50 shadow-lg shadow-indigo-500/20 transition hover:border-indigo-400 hover:text-indigo-100">
                <span class="relative flex h-2 w-2">
                    <span
                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-indigo-300"></span>
                </span>
                <span x-text="connectedWalletLabel"></span>
            </button>
        </nav>
    </div>
</header>
