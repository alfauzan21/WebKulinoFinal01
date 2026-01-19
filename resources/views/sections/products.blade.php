<!-- PRODUCT & MERCH SECTION -->
<section id="products" class="mt-20 space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4" data-aos="fade-down">
        <div>
            <p class="text-xs font-medium uppercase tracking-[0.25em] text-blue-300">Merch &amp; Product</p>
            <h2 class="mt-1 font-display text-2xl font-semibold text-white sm:text-3xl">Kulino Merch Store</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-300">Merchandise resmi dan board game eksklusif. Struktur kategori
                berbasis <span class="font-mono text-indigo-300">ID</span> siap dihubungkan dengan CRUD Laravel.</p>
        </div>
        <div class="rounded-full border border-white/10 bg-slate-900/70 px-3 py-1.5 text-[11px] text-slate-300">
            Category IDs:
            <span class="font-mono text-indigo-300">Aksesoris (#CAT-AX)</span>
            ·
            <span class="font-mono text-blue-300">Board Game (#CAT-BG)</span>
        </div>
    </div>

    <!-- Category Filter -->
    <div class="flex flex-wrap items-center gap-3" data-aos="fade-right" data-aos-delay="100">
        <button @click="setActiveCategory('all')"
            class="group inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium transition"
            :class="activeCategory === 'all' ?
                'border-indigo-400 bg-indigo-500/10 text-indigo-100 shadow shadow-indigo-500/30' :
                'border-slate-700/80 bg-slate-900/80 text-slate-300 hover:border-indigo-400/60 hover:text-indigo-100'">
            <span class="h-1.5 w-1.5 rounded-full bg-gradient-to-r from-indigo-400 to-blue-400"></span>
            All Items
        </button>
        <template x-for="category in categories" :key="category.id">
            <button @click="setActiveCategory(category.id)"
                class="group inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium transition"
                :class="activeCategory === category.id ?
                    'border-indigo-400 bg-indigo-500/10 text-indigo-100 shadow shadow-indigo-500/30' :
                    'border-slate-700/80 bg-slate-900/80 text-slate-300 hover:border-indigo-400/60 hover:text-indigo-100'">
                <span class="h-1.5 w-1.5 rounded-full" :class="category.dot"></span>
                <span x-text="category.name"></span>
                <span class="rounded-full bg-slate-900/80 px-1.5 text-[9px] font-mono" x-text="category.code"></span>
            </button>
        </template>
    </div>

    <!-- Product Grid -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
        <template x-for="(product, index) in filteredProducts" :key="product.id">
            <article data-aos="fade-up" :data-aos-delay="index * 100"
                class="group relative flex flex-col overflow-hidden rounded-[2.5rem] bg-slate-900/40 shadow-2xl backdrop-blur-md transition-all duration-500 hover:-translate-y-3 hover:shadow-[0_20px_40px_-15px_rgba(99,102,241,0.3)] border border-white/5 hover:border-indigo-500/30">

                <!-- Glow Effect -->
                <div
                    class="absolute inset-0 bg-gradient-to-br from-indigo-500/0 via-indigo-500/5 to-cyan-500/0 opacity-0 transition duration-500 group-hover:opacity-100">
                </div>

                <div class="relative aspect-[4/3] overflow-hidden" :id="'product-img-' + product.id">
                    <!-- Image Fix: Asset Storage Logic -->
                    <img :src="product.image.startsWith('http') ? product.image :
                        (product.image.startsWith('storage') ? '{{ asset('') }}' + product.image :
                            '{{ asset('storage') }}/' + product.image)"
                        :alt="product.name"
                        class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-110 group-hover:rotate-1"
                        loading="lazy" />

                    <!-- Gradient Overlay -->
                    <div
                        class="absolute inset-x-0 bottom-0 h-3/4 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent transition-opacity duration-500">
                    </div>

                    <!-- Filter Badge -->
                    <div class="absolute left-4 top-4">
                        <div
                            class="flex items-center gap-2 rounded-full border border-white/10 bg-black/30 px-3 py-1.5 text-[10px] font-medium text-white backdrop-blur-md shadow-lg">
                            <span class="h-1.5 w-1.5 rounded-full shadow-[0_0_8px_currentColor]"
                                :class="categoryDot(product.category_id)"></span>
                            <span x-text="categoryName(product.category_id)"></span>
                        </div>
                    </div>

                    <!-- Kulino Exclusive Badge -->
                    <div class="absolute right-4 top-4" x-show="product.isKulinoMerch" x-cloak>
                        <div
                            class="flex items-center gap-1.5 rounded-full border border-yellow-500/30 bg-yellow-500/10 px-3 py-1.5 text-[10px] font-bold text-yellow-200 backdrop-blur-md shadow-[0_0_15px_rgba(234,179,8,0.2)] animate-pulse">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-3 h-3">
                                <path fill-rule="evenodd"
                                    d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z"
                                    clip-rule="evenodd" />
                            </svg>
                            EXCLUSIVE
                        </div>
                    </div>
                </div>

                <div class="relative flex flex-1 flex-col justify-between p-6">
                    <div class="space-y-3">
                        <h3 class="font-display text-xl font-bold text-white transition group-hover:text-indigo-300">
                            <span x-text="product.name"></span>
                        </h3>
                        <p class="text-xs leading-relaxed text-slate-400 line-clamp-2 font-light tracking-wide"
                            x-text="product.description"></p>
                    </div>

                    <div class="mt-6 flex items-end justify-between border-t border-white/5 pt-5">
                        <div class="space-y-1">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Price</p>
                            <div class="flex flex-col">
                                <span
                                    class="font-mono text-lg font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-cyan-300"
                                    x-text="product.price_khc ? product.price_khc + ' KHC' : 'Free'"></span>
                                <span class="text-[10px] text-slate-500"
                                    x-text="product.price_usd ? '≈ $' + parseFloat(product.price_usd).toFixed(2) : ''"></span>
                            </div>
                        </div>

                        <!-- Action Button: Dispatch Logic -->
                        <button @click="$dispatch('open-buy-modal', { product: product })"
                            class="group/btn relative inline-flex items-center gap-2 overflow-hidden rounded-2xl bg-white pl-5 pr-4 py-2.5 text-xs font-bold text-slate-950 transition-all duration-300 hover:scale-105 hover:bg-indigo-50 hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] active:scale-95">
                            <span>BUY NOW</span>
                            <div class="relative h-4 w-4 overflow-hidden">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    class="absolute inset-0 h-full w-full transition-transform duration-300 group-hover/btn:-translate-y-full group-hover/btn:translate-x-full"
                                    fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    class="absolute inset-0 h-full w-full -translate-x-full translate-y-full transition-transform duration-300 group-hover/btn:translate-x-0 group-hover/btn:translate-y-0"
                                    fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </svg>
                            </div>
                        </button>
                    </div>
                </div>
            </article>
        </template>
    </div>
</section>
