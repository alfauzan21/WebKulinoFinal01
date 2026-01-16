<!-- PRODUCT & MERCH SECTION -->
<section id="products" class="mt-20 space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-medium uppercase tracking-[0.25em] text-blue-300">Merch &amp; Product</p>
            <h2 class="mt-1 font-display text-2xl font-semibold text-white sm:text-3xl">Kulino Merch Store</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-300">Merchandise resmi dan board game eksklusif. Struktur kategori berbasis <span class="font-mono text-indigo-300">ID</span> siap dihubungkan dengan CRUD Laravel.</p>
        </div>
        <div class="rounded-full border border-white/10 bg-slate-900/70 px-3 py-1.5 text-[11px] text-slate-300">
            Category IDs:
            <span class="font-mono text-indigo-300">Aksesoris (#CAT-AX)</span>
            ·
            <span class="font-mono text-blue-300">Board Game (#CAT-BG)</span>
        </div>
    </div>

    <!-- Category Filter -->
    <div class="flex flex-wrap items-center gap-3">
        <button @click="setActiveCategory('all')" class="group inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium transition" :class="activeCategory === 'all' ? 'border-indigo-400 bg-indigo-500/10 text-indigo-100 shadow shadow-indigo-500/30' : 'border-slate-700/80 bg-slate-900/80 text-slate-300 hover:border-indigo-400/60 hover:text-indigo-100'">
            <span class="h-1.5 w-1.5 rounded-full bg-gradient-to-r from-indigo-400 to-blue-400"></span>
            All Items
        </button>
        <template x-for="category in categories" :key="category.id">
            <button @click="setActiveCategory(category.id)" class="group inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium transition" :class="activeCategory === category.id ? 'border-indigo-400 bg-indigo-500/10 text-indigo-100 shadow shadow-indigo-500/30' : 'border-slate-700/80 bg-slate-900/80 text-slate-300 hover:border-indigo-400/60 hover:text-indigo-100'">
                <span class="h-1.5 w-1.5 rounded-full" :class="category.dot"></span>
                <span x-text="category.name"></span>
                <span class="rounded-full bg-slate-900/80 px-1.5 text-[9px] font-mono" x-text="category.code"></span>
            </button>
        </template>
    </div>

    <!-- Product Grid -->
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <template x-for="product in filteredProducts" :key="product.id">
            <article class="group relative flex flex-col overflow-hidden rounded-3xl border border-white/8 bg-gradient-to-br from-slate-900/95 via-slate-950 to-slate-950 shadow-xl shadow-black/70 transition hover:-translate-y-1 hover:border-indigo-400/70 hover:shadow-indigo-500/30">
                <div class="relative overflow-hidden" :id="'product-img-' + product.id">
                    <img :src="product.image" :alt="product.name" :class="'w-full object-cover transition duration-500 group-hover:scale-110 ' + (product.imageRatioClass || 'product-img-ratio-default')" loading="lazy" />
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/50 to-transparent"></div>
                    <div class="absolute left-3 top-3 flex items-center gap-1.5 rounded-full bg-slate-950/80 px-2 py-1 text-[10px] font-medium text-slate-200 backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full" :class="categoryDot(product.category_id)"></span>
                        <span x-text="categoryName(product.category_id)"></span>
                    </div>
                    <div class="absolute right-3 top-3 rounded-full bg-indigo-500/90 px-2 py-0.5 text-[10px] font-semibold text-slate-950 shadow shadow-indigo-500/40" x-show="product.isKulinoMerch" x-cloak>
                        Kulino Merch
                    </div>
                </div>
                <div class="flex flex-1 flex-col justify-between gap-3 p-4">
                    <div class="space-y-1.5">
                        <h3 class="font-display text-sm font-semibold text-white">
                            <span x-text="product.name"></span>
                        </h3>
                        <p class="text-xs text-slate-300" x-text="product.description"></p>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-xs">
                        <div class="space-y-0.5">
                            <p class="font-mono text-[11px] text-indigo-300" x-text="product.priceLabel"></p>
                            <p class="text-[11px] text-slate-400">Est. <span class="font-mono" x-text="product.fiatLabel"></span></p>
                        </div>
                        <button @click="openBuyProduct(product)" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-indigo-400 via-blue-500 to-indigo-400 px-3 py-1.5 text-[11px] font-semibold text-slate-950 shadow-md shadow-indigo-500/40 transition group-hover:from-indigo-300 group-hover:via-blue-400 group-hover:to-indigo-300">
                            Buy Now
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </article>
        </template>
    </div>
</section>