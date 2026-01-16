<!-- BUY PRODUCT MODAL (ID: BUY_PRODUCT_MODAL_MAIN) -->
<div x-show="buyModalOpen" x-cloak id="BUY_PRODUCT_MODAL_MAIN" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur">
    <div @click.outside="closeBuyProduct" x-transition.scale.origin.center.duration.220ms class="relative w-full max-w-lg overflow-hidden rounded-3xl border border-white/10 bg-slate-950/95 shadow-2xl shadow-indigo-500/40">
        <div class="absolute inset-x-10 -top-24 h-40 rounded-full bg-gradient-to-b from-blue-500/30 via-indigo-500/10 to-transparent blur-3xl"></div>
        <div class="relative flex flex-col gap-4 p-5 md:flex-row">
            <!-- Preview -->
            <div class="w-full md:w-5/12">
                <div class="overflow-hidden rounded-2xl border border-white/10 bg-slate-900/80">
                    <img :src="selectedProduct?.image" :alt="selectedProduct?.name" class="h-40 w-full object-cover" x-show="selectedProduct" />
                    <div class="p-3 text-xs text-slate-200">
                        <p class="font-display text-sm font-semibold" x-text="selectedProduct?.name"></p>
                        <p class="mt-1 text-[11px] text-slate-400" x-text="selectedProduct?.description"></p>
                        <p class="mt-2 font-mono text-[11px] text-indigo-300" x-text="selectedProduct?.priceLabel"></p>
                        <p class="text-[11px] text-slate-500">Est. <span class="font-mono" x-text="selectedProduct?.fiatLabel"></span></p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="w-full space-y-3 md:w-7/12">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-medium uppercase tracking-[0.25em] text-slate-400">Buy Product</p>
                        <h3 class="font-display text-lg font-semibold text-white">Checkout</h3>
                    </div>
                    <button @click="closeBuyProduct" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-slate-900/80 text-slate-400 transition hover:bg-slate-800 hover:text-indigo-200">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6">
                            <path d="M6 6l12 12M6 18L18 6" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>

                <div class="grid gap-2 text-xs md:grid-cols-2">
                    <label class="space-y-1">
                        <span class="text-slate-300">Quantity</span>
                        <input type="number" min="1" x-model.number="buyForm.qty" class="w-full rounded-xl border border-slate-700/80 bg-slate-900/80 px-3 py-2 text-xs text-slate-100 outline-none ring-indigo-500/50 focus:border-indigo-400 focus:ring" />
                    </label>
                    <label class="space-y-1">
                        <span class="text-slate-300">Size (opsional)</span>
                        <select x-model="buyForm.size" class="w-full rounded-xl border border-slate-700/80 bg-slate-900/80 px-3 py-2 text-xs text-slate-100 outline-none ring-indigo-500/50 focus:border-indigo-400 focus:ring">
                            <option value="">Select size</option>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                        </select>
                    </label>
                </div>

                <div class="space-y-2 text-xs">
                    <p class="text-slate-300">Payment Method</p>
                    <div class="grid gap-2 md:grid-cols-3">
                        <template x-for="method in paymentMethods" :key="method.id">
                            <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-slate-700/80 bg-slate-900/80 px-2 py-2 text-[11px] text-slate-200 transition hover:border-indigo-400/80">
                                <input type="radio" class="h-3 w-3 border-slate-500 bg-slate-900 text-indigo-500" :value="method.id" x-model="buyForm.payment" />
                                <div class="flex items-center gap-1.5">
                                    <img :src="method.logo" :alt="method.name" class="h-3.5 w-3.5 object-contain" />
                                    <span x-text="method.label"></span>
                                </div>
                            </label>
                        </template>
                    </div>
                </div>

                <div class="flex items-center justify-between text-[11px] text-slate-300">
                    <span>Subtotal</span>
                    <div class="text-right">
                        <p class="font-mono text-indigo-300" x-text="subtotalLabel"></p>
                        <p class="text-slate-400" x-text="subtotalFiatLabel"></p>
                    </div>
                </div>

                <button @click="submitBuy" class="flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-indigo-400 via-blue-500 to-indigo-400 px-4 py-2 text-xs font-semibold text-slate-950 shadow-lg shadow-indigo-500/40 transition hover:from-indigo-300 hover:via-blue-400 hover:to-indigo-300">
                    <span x-text="selectedProduct?.isKulinoMerch ? 'Buy Kulino Merchandise' : 'Confirm Purchase'"></span>
                </button>

                <p class="text-[10px] text-slate-500">ID Modal: <span class="font-mono text-slate-300">BUY_PRODUCT_MODAL_MAIN</span> · Siap dihubungkan dengan controller Laravel untuk membuat transaksi &amp; log pembayaran.</p>
            </div>
        </div>
    </div>
</div>