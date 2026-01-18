<!-- GAME LIST SECTION -->
<section id="games" class="mt-16 space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-medium uppercase tracking-[0.25em] text-indigo-300">Game Hub</p>
            <h2 class="mt-1 font-display text-2xl font-semibold text-white sm:text-3xl">Play, Earn, &amp; Evolve</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-300">Mulai dari party game santai sampai strategy arena kompetitif, semua terhubung dengan Kulino House Coin.</p>
        </div>
        <div class="flex items-center gap-2 text-[11px] text-slate-400">
            <span class="inline-flex h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
            Live on-chain
        </div>
    </div>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        <template x-for="game in games" :key="game.id">
            <article class="group relative overflow-hidden rounded-3xl border border-white/8 bg-gradient-to-br from-slate-900/90 via-slate-950 to-slate-950 shadow-lg shadow-black/60 transition hover:-translate-y-1 hover:border-indigo-400/60 hover:shadow-indigo-500/30">
                <div class="relative h-40 overflow-hidden sm:h-44">
                    <img :src="game.thumbnail" :alt="game.title" class="h-full w-full object-cover transition duration-500 group-hover:scale-110" loading="lazy" />
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                    <div class="absolute left-3 top-3 flex items-center gap-1.5 rounded-full bg-slate-950/80 px-2 py-1 text-[10px] font-medium text-slate-200 backdrop-blur">
                        <span class="inline-flex h-2 w-2 rounded-full" :class="game.statusColor"></span>
                        <span x-text="game.status"></span>
                    </div>
                </div>
                <div class="flex flex-col justify-between gap-4 p-4">
                    <div class="space-y-2">
                        <h3 class="font-display text-base font-semibold text-white">
                            <span x-text="game.title"></span>
                        </h3>
                        <p class="text-xs text-slate-300" x-text="game.description"></p>
                        <div class="flex flex-wrap items-center gap-2 text-[10px] text-slate-400">
                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-900/80 px-2 py-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <path d="M9 3v12l-4-4m10-8v12l4-4" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <span x-text="game.mode"></span>
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-900/80 px-2 py-0.5">
                                <span class="h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                                <span x-text="game.reward"></span>
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <button aclass="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-gradient-to-r from-indigo-400 via-blue-500 to-indigo-400 px-3 py-1.5 text-xs font-semibold text-slate-950 shadow-md shadow-indigo-500/30 transition group-hover:from-indigo-300 group-hover:via-blue-400 group-hover:to-indigo-300">
                            Play Now
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </button>
                        <button class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-700/80 bg-slate-900/90 text-slate-300 transition hover:border-indigo-400/80 hover:text-indigo-200">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M12 6v6l3 3" stroke-linecap="round" stroke-linejoin="round"></path>
                                <circle cx="12" cy="12" r="9"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
            </article>
        </template>
    </div>
</section>