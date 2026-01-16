<section id="hero" class="relative grid gap-10 lg:grid-cols-[minmax(0,1.35fr)_minmax(0,1fr)] lg:items-center">
    <div class="space-y-8">
        <!-- Partnership strip -->
        <div class="overflow-hidden rounded-full border border-white/10 bg-slate-900/80 px-4 py-2 shadow-lg shadow-slate-950/80">
            <div class="flex items-center gap-3 text-xs uppercase tracking-[0.2em] text-slate-400">
                <span class="inline-flex items-center gap-1 rounded-full bg-indigo-500/10 px-2 py-0.5 text-[10px] font-semibold text-indigo-300">
                    LIVE
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-indigo-300 opacity-75"></span>
                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-indigo-300"></span>
                    </span>
                </span>
                <span>PARTNERED WITH</span>
                <div class="relative flex-1 overflow-hidden">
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
                        <template x-for="partner in partners" :key="'dup-'+partner.id">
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

        <!-- Headline -->
        <div class="space-y-5">
            <h1 class="font-display text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                The Future of
                <span class="bg-gradient-to-r from-indigo-300 via-blue-300 to-indigo-200 bg-clip-text text-transparent">
                    Gaming
                </span>
            </h1>
            <p class="max-w-xl text-sm text-slate-300 sm:text-base">
                Kulino House menggabungkan dunia <span class="text-indigo-300">crypto</span>, <span class="text-blue-300">gaming</span>, dan <span class="text-indigo-200">merchandise premium</span> dalam satu ekosistem. Claim reward, main game, dan koleksi merch eksklusif menggunakan <span class="font-mono text-indigo-300">Kulino House Coin</span>.
            </p>

            <!-- Contract + actions -->
            <div class="space-y-3 rounded-2xl border border-white/10 bg-slate-950/70 p-4 shadow-xl shadow-slate-950/80">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-[0.22em] text-slate-400">KULINO HOUSE COIN</p>
                        <p class="mt-1 font-mono text-[11px] text-slate-300 lg:text-xs">
                            <span class="text-slate-500">Contract:</span>
                            <span class="select-all" x-text="coinContract"></span>
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button @click="copyContract" class="inline-flex items-center gap-1.5 rounded-full border border-indigo-500/60 bg-indigo-500/10 px-3 py-1.5 text-[11px] font-medium text-indigo-100 transition hover:bg-indigo-500/20">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="9" y="9" width="10" height="10" rx="2" ry="2"></rect>
                                <path d="M7 15H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v1" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span x-text="copiedContract ? 'Copied!' : 'Copy Address'"></span>
                        </button>
                        <button @click="openWalletModal" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-indigo-400 via-blue-500 to-indigo-400 px-4 py-1.5 text-[11px] font-semibold text-slate-950 shadow-lg shadow-indigo-500/30 transition hover:from-indigo-300 hover:via-blue-400 hover:to-indigo-300">
                            <span>Connect Wallet</span>
                        </button>
                    </div>
                </div>
                <p class="text-[11px] text-slate-500">
                    Didukung oleh MetaMask, Phantom, Trust Wallet, dan wallet populer lainnya. Siap diintegrasikan ke <span class="font-mono text-slate-300">Laravel</span> &amp; smart contract mainnet.
                </p>
            </div>

            <!-- CTAs -->
            <div class="flex flex-wrap items-center gap-3">
                <a href="#games" class="inline-flex items-center gap-2 rounded-full bg-slate-50 px-5 py-2.5 text-sm font-semibold text-slate-950 shadow-lg shadow-slate-100/20 transition hover:-translate-y-0.5 hover:bg-white">
                    Explore Games
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </a>
                <a href="#products" class="inline-flex items-center gap-2 rounded-full border border-slate-600/70 bg-slate-900/70 px-4 py-2 text-xs font-medium text-slate-100 shadow shadow-slate-900/60 transition hover:border-indigo-400/80 hover:text-indigo-100">
                    View Merchandise
                </a>
            </div>
        </div>
    </div>

    <!-- Right column: Video + quick stats -->
    <div class="space-y-4">
        <!-- Video Card -->
        <div class="group relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900 via-slate-900 to-slate-950 p-2 shadow-2xl shadow-indigo-500/10">
            <div class="relative video-thumb overflow-hidden rounded-2xl bg-black/80">
                <video class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" autoplay muted loop playsinline>
                    <source src="https://videos.pexels.com/video-files/6898853/6898853-sd_640_360_30fps.mp4" type="video/mp4" />
                </video>
                <!-- overlay -->
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/10 to-transparent"></div>
                <!-- Content overlay -->
                <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-3">
                    <div>
                        <p class="text-[11px] font-medium uppercase tracking-[0.25em] text-indigo-300">Gameplay Preview</p>
                        <h2 class="font-display text-sm font-semibold text-white sm:text-base">Kulino Multiverse Arena</h2>
                        <p class="mt-0.5 text-[11px] text-slate-300">Real-time PvP dengan reward Kulino Coin.</p>
                    </div>
                    <button class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white shadow-lg shadow-black/50 backdrop-blur transition hover:bg-white/20">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-3 text-center text-[11px] text-slate-300 sm:text-xs">
            <div class="rounded-2xl border border-indigo-500/40 bg-indigo-500/10 px-3 py-2.5 shadow shadow-indigo-500/30">
                <p class="font-mono text-xs font-semibold text-indigo-300">+24K</p>
                <p class="text-[10px] text-indigo-100/80">Active Players</p>
            </div>
            <div class="rounded-2xl border border-blue-500/40 bg-blue-500/10 px-3 py-2.5 shadow shadow-blue-500/30">
                <p class="font-mono text-xs font-semibold text-blue-300">1.2M+</p>
                <p class="text-[10px] text-blue-100/80">KHC Staked</p>
            </div>
            <div class="rounded-2xl border border-violet-500/40 bg-violet-500/10 px-3 py-2.5 shadow shadow-violet-500/30">
                <p class="font-mono text-xs font-semibold text-violet-300">48h</p>
                <p class="text-[10px] text-violet-100/80">New Season</p>
            </div>
        </div>
    </div>
</section>