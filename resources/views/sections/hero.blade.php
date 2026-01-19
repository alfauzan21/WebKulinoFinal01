<section id="hero" class="relative flex flex-col gap-10 items-center overflow-hidden">

    <!-- Partnership strip (Centered) -->
    <div data-aos="fade-down"
        class="max-w-4xl mx-auto overflow-hidden rounded-full border border-white/10 bg-slate-900/80 px-4 py-2 shadow-lg shadow-slate-950/80">
        <div class="flex items-center gap-3 text-xs uppercase tracking-[0.2em] text-slate-400">
            <span
                class="inline-flex items-center gap-1 rounded-full bg-indigo-500/10 px-2 py-0.5 text-[10px] font-semibold text-indigo-300">
                LIVE
                <span class="relative flex h-1.5 w-1.5">
                    <span
                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-indigo-300 opacity-75"></span>
                    <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-indigo-300"></span>
                </span>
            </span>
            <span>PARTNERED WITH</span>
            <div class="relative flex-1 overflow-hidden w-full">
                <div class="flex min-w-max gap-6 marquee-track">
                    <template x-for="partner in partners" :key="partner.id">
                        <div class="flex items-center gap-2 text-[10px] font-medium text-slate-300/90">
                            <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-slate-800/90">
                                <span class="h-2 w-2 rounded-full" :class="partner.color"></span>
                            </span>
                            <span x-text="partner.name"></span>
                        </div>
                    </template>
                    <!-- duplicate for seamless loop -->
                    <template x-for="partner in partners" :key="'dup-' + partner.id">
                        <div class="flex items-center gap-2 text-[10px] font-medium text-slate-300/90">
                            <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-slate-800/90">
                                <span class="h-2 w-2 rounded-full" :class="partner.color"></span>
                            </span>
                            <span x-text="partner.name"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Loop Card (Centered & Full Width Container) -->
    <div data-aos="zoom-in" data-aos-delay="100"
        class="relative w-full max-w-7xl overflow-hidden rounded-2xl border border-white/10 bg-slate-900/50 p-1.5 shadow-2xl shadow-indigo-500/20 backdrop-blur-sm z-20">
        <div class="group relative aspect-[3/1] overflow-hidden rounded-xl bg-slate-950">
            <div
                class="absolute inset-0 z-10 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-60 transition duration-500 group-hover:opacity-40">
            </div>

            <img src="{{ asset('gif/gif-kulino.gif') }}" alt="Kulino Loop"
                class="h-full w-full object-cover opacity-90 transition duration-700 group-hover:scale-105 group-hover:opacity-100" />

            <!-- Overlay Content -->
            <div class="absolute bottom-0 left-0 z-20 p-4">
                <div class="flex items-center gap-2">
                    <span class="relative flex h-2 w-2">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-red-500"></span>
                    </span>
                    <p class="font-display text-xs font-bold uppercase tracking-wider text-white">Animation Kulino
                    </p>
                </div>
                <p class="mt-1 text-[10px] text-slate-300">Join 5,400+ players worldwide</p>
            </div>

            <!-- Play Button Icon (Decoration) -->
            <div
                class="absolute center inset-0 z-20 flex items-center justify-center opacity-0 transition duration-300 group-hover:opacity-100">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white/10 backdrop-blur-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 24 24"
                        fill="currentColor">
                        <path d="M8 5v14l11-7z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="w-full lg:grid lg:grid-cols-[minmax(0,1.35fr)_minmax(0,1fr)] lg:items-center gap-10">

        <!-- Left Column: Headline & Contract -->
        <div class="space-y-8">
            <!-- Headline -->
            <div class="space-y-5">
                <h1 class="font-display text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    {{ __('The Future of Gaming') }}
                    <span
                        class="bg-gradient-to-r from-indigo-300 via-blue-300 to-indigo-200 bg-clip-text text-transparent">
                        {{ __('Gaming') }}
                    </span>
                </h1>
                <p class="max-w-xl text-sm text-slate-300 sm:text-base">
                    {{ __('Kulino House menggabungkan dunia crypto, gaming, dan merchandise premium dalam satu ekosistem. Claim reward, main game, dan koleksi merch eksklusif menggunakan Kulino House Coin.') }}
                </p>

                <!-- Contract + actions -->
                <div data-aos="zoom-in" data-aos-delay="200"
                    class="space-y-3 rounded-2xl border border-white/10 bg-slate-950/70 p-4 shadow-xl shadow-slate-950/80">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-[0.22em] text-slate-400">KULINO HOUSE COIN
                            </p>
                            <p class="mt-1 font-mono text-[11px] text-slate-300 lg:text-xs">
                                <span class="text-slate-500">Contract:</span>
                                <span class="select-all" x-text="coinContract"></span>
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button @click="copyContract"
                                class="inline-flex items-center gap-1.5 rounded-full border border-indigo-500/60 bg-indigo-500/10 px-3 py-1.5 text-[11px] font-medium text-indigo-100 transition duration-300 hover:scale-105 hover:bg-indigo-500/20 hover:shadow-lg hover:shadow-indigo-500/20 active:scale-95">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3.5 w-3.5"
                                    fill="none" stroke="currentColor" stroke-width="1.5">
                                    <rect x="9" y="9" width="10" height="10" rx="2" ry="2">
                                    </rect>
                                    <path d="M7 15H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v1"
                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span x-text="copiedContract ? 'Copied!' : 'Copy Address'"></span>
                            </button>
                            <button @click="openWalletModal"
                                class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-indigo-400 via-blue-500 to-indigo-400 px-4 py-1.5 text-[11px] font-semibold text-slate-950 shadow-lg shadow-indigo-500/30 transition duration-300 hover:scale-105 hover:shadow-indigo-500/50 active:scale-95 hover:from-indigo-300 hover:via-blue-400 hover:to-indigo-300">
                                <span>{{ __('Connect Wallet') }}</span>
                            </button>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-500" x-show="!connectedWallet">
                        Didukung oleh MetaMask, Phantom, Trust Wallet, dan Bybit Wallet. Siap diintegrasikan ke
                        <span class="font-mono text-slate-300">Laravel</span> &amp; smart contract mainnet.
                    </p>

                    <!-- Balance Card (Visible only when connected) -->
                    <div x-show="connectedWallet" x-transition.opacity.duration.500ms
                        class="mt-4 rounded-xl border border-indigo-500/20 bg-gradient-to-r from-indigo-500/5 to-blue-500/5 p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-900 border border-white/5"
                                    :class="connectedWallet?.color + '/20'">
                                    <!-- Dynamic logo based on wallet type -->
                                    <svg x-show="connectedWallet?.id === 'metamask'" class="h-6 w-6 text-orange-500"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M21.93 5.48a.5.5 0 0 0-.27-.37l-6.06-2.58a.49.49 0 0 0-.42 0L9.12 5.11a.51.51 0 0 0-.26.37L8.43 12c0 .17.07.33.2.46l5.51 5.51a.5.5 0 0 0 .71 0l5.51-5.51a.5.5 0 0 0 .2-.46l-.43-6.52ZM12 16.59l-4.8-4.8.37-5.57L12 4.35l4.43 1.87.37 5.57-4.8 4.8Z" />
                                    </svg>
                                    <svg x-show="connectedWallet?.id === 'phantom'" class="h-6 w-6 text-purple-500"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <circle cx="12" cy="12" r="10" />
                                    </svg>
                                    <svg x-show="connectedWallet?.id === 'okx'" class="h-6 w-6 text-white"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <rect x="2" y="2" width="20" height="20" rx="4" />
                                        <path
                                            d="M7 7h2v2H7V7zm6 0h4v2h-4V7zM7 11h2v2H7v-2zm8 0h2v2h-2v-2zM7 15h4v2H7v-2zm6 0h4v2h-4v-2z"
                                            fill="black" />
                                    </svg>
                                    <svg x-show="connectedWallet?.id === 'bybit'" class="h-6 w-6 text-yellow-500"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M12 2L2 7l10 5 10-5-10-5zm0 9l2-1-2-1-2 1 2 1zm0 2l-10-5v9l10 5 10-5v-9l-10 5z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-medium uppercase tracking-wider text-slate-400"
                                        x-text="connectedWallet?.name"></p>
                                    <p class="font-mono text-sm text-white" x-text="connectedWallet?.shortAddress">
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] uppercase tracking-wider text-slate-400">Balance</p>
                                <p class="font-display text-lg font-bold text-white">
                                    <span x-text="connectedWallet?.balance || '0.00'"></span>
                                    <span class="text-xs font-normal text-indigo-300"
                                        x-text="connectedWallet?.currency || 'ETH'"></span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CTAs -->
                <div class="flex flex-wrap items-center gap-3" data-aos="fade-up" data-aos-delay="300">
                    <a href="#games"
                        class="inline-flex items-center gap-2 rounded-full bg-slate-50 px-5 py-2.5 text-sm font-semibold text-slate-950 shadow-lg shadow-slate-100/20 transition hover:-translate-y-0.5 hover:bg-white">
                        {{ __('Explore Games') }}
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </a>
                    <a href="#products"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-600/70 bg-slate-900/70 px-4 py-2 text-xs font-medium text-slate-100 shadow shadow-slate-900/60 transition hover:border-indigo-400/80 hover:text-indigo-100">
                        {{ __('View Merchandise') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Column: Swap Widget & Stats -->
        <div class="space-y-4" data-aos="fade-left" data-aos-delay="400">
            <!-- Token Swap Widget -->
            <div
                class="group relative overflow-hidden rounded-3xl border border-white/10 bg-slate-900/80 p-5 shadow-2xl shadow-indigo-500/10 backdrop-blur-md">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h3 class="font-display text-lg font-bold text-white">Swap Token</h3>
                        <p class="text-[11px] text-slate-400">Instant swap to Kulino House Coin</p>
                    </div>
                    <div class="rounded-full bg-indigo-500/20 p-2 text-indigo-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                </div>

                <!-- Swap Input -->
                <div class="space-y-3" x-data="{ tokenOpen: false }">
                    <div class="rounded-2xl bg-slate-950/50 p-3 border border-white/5">
                        <div class="flex justify-between text-[11px] text-slate-400 mb-1">
                            <span>From</span>
                            <span>Balance: <span
                                    x-text="connectedWallet ? connectedWallet.balance : '0.00'"></span></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <!-- Token Dropdown -->
                            <div class="relative">
                                <button @click="tokenOpen = !tokenOpen" @click.outside="tokenOpen = false"
                                    class="flex items-center gap-2 rounded-full bg-slate-900 px-2 py-1 pr-3 border border-white/10 transition hover:bg-slate-800">
                                    <img :src="selectedSwapToken.logo" class="h-5 w-5 rounded-full object-contain">
                                    <span class="font-bold text-xs text-white"
                                        x-text="selectedSwapToken.symbol"></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-slate-400 transition"
                                        :class="tokenOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <!-- Dropdown Menu -->
                                <div x-show="tokenOpen" x-transition.origin.top.left x-cloak
                                    class="absolute left-0 top-full mt-2 z-20 max-h-60 w-40 overflow-y-auto rounded-xl border border-white/10 bg-slate-900 p-1 shadow-xl shadow-black/50">
                                    <template x-for="token in swapTokens" :key="token.id">
                                        <button
                                            @click="swapForm.fromToken = token.symbol; tokenOpen = false; calculateSwap()"
                                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-slate-300 transition hover:bg-white/10 hover:text-white"
                                            :class="swapForm.fromToken === token.symbol ? 'bg-indigo-500/20 text-indigo-300' :
                                                ''">
                                            <img :src="token.logo" class="h-4 w-4 rounded-full object-contain">
                                            <span x-text="token.symbol"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <input type="number" x-model="swapForm.fromAmount" @input="calculateSwap"
                                class="w-full bg-transparent text-right font-mono text-lg font-bold text-white focus:outline-none"
                                placeholder="0.0">
                        </div>
                    </div>

                    <div class="flex justify-center -my-2 relative z-10">
                        <div class="rounded-full bg-slate-800 border border-slate-700 p-1.5 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-slate-950/50 p-3 border border-white/5">
                        <div class="flex justify-between text-[11px] text-slate-400 mb-1">
                            <span>To (Estimated)</span>
                            <span>Balance: 0.00</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div
                                class="flex items-center gap-2 rounded-full bg-slate-900 px-2 py-1 border border-white/10">
                                <img src="{{ asset('images/logo.png') }}" class="h-4 w-4 object-contain">
                                <span class="font-bold text-xs text-white">KHC</span>
                            </div>
                            <input type="number" x-model="swapForm.toAmount" readonly
                                class="w-full bg-transparent text-right font-mono text-lg font-bold text-indigo-300 focus:outline-none"
                                placeholder="0.0">
                        </div>
                    </div>

                    <button @click="executeSwap"
                        class="w-full rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-500/25 transition hover:scale-[1.02] active:scale-[0.98]">
                        <span x-text="swapButtonLabel"></span>
                    </button>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-3 gap-3 text-center text-[11px] text-slate-300 sm:text-xs">
                <div
                    class="rounded-2xl border border-indigo-500/40 bg-indigo-500/10 px-3 py-2.5 shadow shadow-indigo-500/30">
                    <p class="font-mono text-xs font-semibold text-indigo-300">+24K</p>
                    <p class="text-[10px] text-indigo-100/80">{{ __('Active Players') }}</p>
                </div>
                <div
                    class="rounded-2xl border border-blue-500/40 bg-blue-500/10 px-3 py-2.5 shadow shadow-blue-500/30">
                    <p class="font-mono text-xs font-semibold text-blue-300">1.2M+</p>
                    <p class="text-[10px] text-blue-100/80">{{ __('KHC Staked') }}</p>
                </div>
                <div
                    class="rounded-2xl border border-violet-500/40 bg-violet-500/10 px-3 py-2.5 shadow shadow-violet-500/30">
                    <p class="font-mono text-xs font-semibold text-violet-300">48h</p>
                    <p class="text-[10px] text-violet-100/80">{{ __('New Season') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
