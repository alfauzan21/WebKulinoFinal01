<!-- GAME LIST SECTION -->
<section id="games" class="mt-16 space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4" data-aos="fade-down">
        <div>
            <p class="text-xs font-medium uppercase tracking-[0.25em] text-indigo-300">Game Hub</p>
            <h2 class="mt-1 font-display text-2xl font-semibold text-white sm:text-3xl">Play, Earn, &amp; Evolve</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-300">Mulai dari party game santai sampai strategy arena
                kompetitif, semua terhubung dengan Kulino House Coin.</p>
        </div>
        <div class="flex items-center gap-2 text-[11px] text-slate-400">
            <span class="inline-flex h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
            Live on-chain
        </div>
    </div>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        <template x-for="(game, index) in games" :key="game.id">
            <article data-aos="zoom-in" :data-aos-delay="index * 100"
                class="group relative overflow-hidden rounded-3xl border border-white/8 bg-gradient-to-br from-slate-900/90 via-slate-950 to-slate-950 shadow-lg shadow-black/60 transition duration-500 hover:-translate-y-2 hover:border-indigo-400/60 hover:shadow-2xl hover:shadow-indigo-500/40">
                <div class="relative h-40 overflow-hidden sm:h-44">
                    <img :src="game.thumbnail" :alt="game.title"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                        loading="lazy" />
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                    <div
                        class="absolute left-3 top-3 flex items-center gap-1.5 rounded-full bg-slate-950/80 px-2 py-1 text-[10px] font-medium text-slate-200 backdrop-blur">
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
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3 w-3"
                                    fill="none" stroke="currentColor" stroke-width="1.6">
                                    <path d="M9 3v12l-4-4m10-8v12l4-4" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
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
                        <!-- Dynamic Buttons based on Status -->
                        <template x-if="game.status === 'Live'">
                            <a :href="game.game_path || '/WebUnity/index.html'"
                                class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-gradient-to-r from-indigo-400 via-blue-500 to-indigo-400 px-3 py-1.5 text-xs font-semibold text-slate-950 shadow-md shadow-indigo-500/30 transition group-hover:from-indigo-300 group-hover:via-blue-400 group-hover:to-indigo-300 hover:scale-105 active:scale-95">
                                Play Now
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3.5 w-3.5"
                                    fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </svg>
                            </a>
                        </template>

                        <template x-if="game.status === 'Maintenance'">
                            <button disabled
                                class="inline-flex flex-1 items-cursor-not-allowed center justify-center gap-2 rounded-full bg-slate-800/80 border border-yellow-500/30 px-3 py-1.5 text-xs font-semibold text-yellow-500/90 cursor-not-allowed">
                                Maintenance
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3.5 w-3.5"
                                    fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                                </svg>
                            </button>
                        </template>

                        <template x-if="game.status === 'Coming Soon'">
                            <button disabled
                                class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-slate-800/80 border border-slate-600/30 px-3 py-1.5 text-xs font-semibold text-slate-400 cursor-not-allowed">
                                Coming Soon
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3.5 w-3.5"
                                    fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </button>
                        </template>
                        <button
                            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-700/80 bg-slate-900/90 text-slate-300 transition hover:border-indigo-400/80 hover:text-indigo-200">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3.5 w-3.5"
                                fill="none" stroke="currentColor" stroke-width="1.7">
                            </svg>
                        </button>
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
