<!-- NEWS / BLOG SECTION -->
<section id="news" class="mt-20 space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4" data-aos="fade-down">
        <div>
            <p class="text-xs font-medium uppercase tracking-[0.25em] text-violet-300">Newsroom</p>
            <h2 class="mt-1 font-display text-2xl font-semibold text-white sm:text-3xl">Latest from Kulino House</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-300">Update seputar season baru, drop merchandise, dan fitur
                blockchain terbaru.</p>
        </div>
        <a href="#" class="text-xs font-medium text-blue-300 hover:text-blue-200">View all articles →</a>
    </div>

    <div class="grid gap-5 md:grid-cols-3">
        <template x-for="item in news" :key="item.id">
            <article
                class="group flex flex-col justify-between rounded-3xl border border-white/8 bg-slate-950/90 p-4 shadow-lg shadow-black/60 transition hover:-translate-y-1 hover:border-indigo-400/60 hover:shadow-indigo-500/30">
                <div class="space-y-2">
                    <p class="text-[10px] font-medium uppercase tracking-[0.2em] text-slate-400" x-text="item.tag"></p>
                    <h3 class="font-display text-sm font-semibold text-white group-hover:text-indigo-200"
                        x-text="item.title"></h3>
                    <p class="text-xs text-slate-300" x-text="item.excerpt"></p>
                </div>
                <div class="mt-3 flex items-center justify-between text-[11px] text-slate-400">
                    <span x-text="item.date"></span>
                    <span class="inline-flex items-center gap-1 text-indigo-300">
                        Read
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3 w-3" fill="none"
                            stroke="currentColor" stroke-width="1.7">
                            <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                </div>
            </article>
        </template>
    </div>
</section>
