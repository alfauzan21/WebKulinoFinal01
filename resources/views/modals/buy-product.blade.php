<!-- BUY PRODUCT MODAL (ID: BUY_PRODUCT_MODAL_MAIN) -->
<div x-show="buyModalOpen" x-cloak id="BUY_PRODUCT_MODAL_MAIN"
    @open-buy-modal.window="openBuyProduct($event.detail.product)"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm">

    <!-- Modal Container -->
    <div @click.outside="closeBuyProduct" x-transition.opacity.duration.300ms
        class="relative w-full max-w-5xl overflow-hidden rounded-[2rem] border border-white/10 bg-[#0f172a] shadow-2xl shadow-indigo-500/20 flex flex-col md:flex-row h-auto max-h-[90vh] md:h-[85vh]">

        <!-- Close Button (Absolute Top Right) -->
        <button @click="closeBuyProduct"
            class="absolute right-4 top-4 z-20 flex h-8 w-8 items-center justify-center rounded-full bg-black/50 text-white backdrop-blur transition hover:bg-white hover:text-black">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                    clip-rule="evenodd" />
            </svg>
        </button>

        <!-- LEFT COLUMN: IMAGES -->
        <!-- LEFT COLUMN: IMAGES -->
        <div
            class="w-full bg-slate-900 md:h-full md:w-3/5 relative flex items-center justify-center p-6 shrink-0 h-auto min-h-[300px] md:min-h-0">
            <!-- Slider Container -->
            <div class="relative h-full w-full max-h-[500px] flex flex-col">
                <!-- Main Image -->
                <div class="flex-1 relative overflow-hidden rounded-2xl mb-4 group">
                    <template x-if="selectedProduct?.images && selectedProduct.images.length > 0">
                        <div class="h-full w-full">
                            <template x-for="(img, index) in selectedProduct.images" :key="index">
                                <div x-show="currentSlide === index" x-transition.opacity.duration.300ms
                                    class="absolute inset-0 flex items-center justify-center bg-slate-800">
                                    <img :src="img.startsWith('http') ? img : (img.startsWith('storage') ? '{{ asset('') }}' +
                                        img : '{{ asset('storage') }}/' + img)"
                                        :alt="selectedProduct?.name" class="h-full w-full object-contain"
                                        onerror="this.src='https://ui-avatars.com/api/?name=Product&background=random&color=fff&size=512';" />
                                </div>
                            </template>

                            <!-- Arrows -->
                            <button x-show="selectedProduct.images.length > 1"
                                @click="currentSlide = (currentSlide === 0) ? selectedProduct.images.length - 1 : currentSlide - 1"
                                class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/50 p-2 text-white opacity-0 transition group-hover:opacity-100 hover:bg-black">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button x-show="selectedProduct.images.length > 1"
                                @click="currentSlide = (currentSlide === selectedProduct.images.length - 1) ? 0 : currentSlide + 1"
                                class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/50 p-2 text-white opacity-0 transition group-hover:opacity-100 hover:bg-black">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </template>
                    <!-- Fallback Single Image -->
                    <template
                        x-if="selectedProduct && (!selectedProduct.images || selectedProduct.images.length === 0)">
                        <div class="h-full w-full flex items-center justify-center bg-slate-800">
                            <img :src="selectedProduct.image && selectedProduct.image.startsWith('http') ? selectedProduct.image :
                                (selectedProduct.image && selectedProduct.image.startsWith('storage') ?
                                    '{{ asset('') }}' + selectedProduct.image : '{{ asset('storage') }}/' + (
                                        selectedProduct.image || 'default.png'))"
                                :alt="selectedProduct.name" class="h-full w-full object-contain"
                                onerror="this.src='https://ui-avatars.com/api/?name=Product&background=random&color=fff&size=512';" />
                        </div>
                    </template>
                </div>

                <!-- Thumbnails -->
                <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide justify-center"
                    x-show="selectedProduct?.images?.length > 1">
                    <template x-for="(img, index) in selectedProduct.images" :key="index">
                        <button @click="currentSlide = index"
                            class="h-14 w-14 flex-shrink-0 overflow-hidden rounded-lg border-2 transition"
                            :class="currentSlide === index ? 'border-indigo-500 opacity-100' :
                                'border-transparent opacity-50 hover:opacity-100'">
                            <img :src="img.startsWith('http') ? img : (img.startsWith('storage') ? '{{ asset('') }}' + img :
                                '{{ asset('storage') }}/' + img)"
                                class="h-full w-full object-cover" />
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: DETAILS -->
        <!-- RIGHT COLUMN: DETAILS -->
        <div class="w-full flex-1 overflow-y-auto bg-[#0f172a] p-6 md:h-full md:w-2/5 md:p-8">
            <div class="flex h-full flex-col">

                <!-- Header -->
                <div class="mb-6">
                    <div class="flex items-center gap-2 text-xs font-medium text-slate-400 mb-2">
                        <span>Shop</span>
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                        <span class="text-indigo-400">Details</span>
                    </div>
                    <h2 class="font-display text-3xl font-bold text-white leading-tight" x-text="selectedProduct?.name">
                    </h2>

                    <!-- Fake Rating -->
                    <div class="mt-2 flex items-center gap-2">
                        <div class="flex text-yellow-400">
                            <template x-for="i in 5">
                                <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </template>
                        </div>
                        <span class="text-xs text-slate-400">4.8 (124 reviews)</span>
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-slate-400" x-text="selectedProduct?.description"></p>
                </div>

                <!-- Options -->
                <div class="space-y-6 flex-1">

                    <!-- Size Selector -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-semibold text-white">Select Size</span>
                            <span class="text-xs text-indigo-400 cursor-pointer hover:underline">Size Guide</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="size in ['S', 'M', 'L', 'XL']">
                                <button @click="buyForm.size = size"
                                    class="h-10 w-12 rounded-lg border text-sm font-medium transition-all"
                                    :class="buyForm.size === size ?
                                        'border-indigo-500 bg-indigo-500 text-white shadow-lg shadow-indigo-500/25' :
                                        'border-slate-700 bg-slate-800 text-slate-400 hover:border-slate-500 hover:text-white'">
                                    <span x-text="size"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Quantity Counter -->
                    <div>
                        <span class="text-sm font-semibold text-white mb-2 block">Quantity</span>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center rounded-xl bg-slate-800 p-1 border border-slate-700">
                                <button @click="if(buyForm.qty > 1) buyForm.qty--"
                                    class="h-8 w-8 flex items-center justify-center rounded-lg text-slate-400 hover:bg-slate-700 hover:text-white transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 12H4" />
                                    </svg>
                                </button>
                                <span class="w-10 text-center font-mono text-sm text-white"
                                    x-text="buyForm.qty"></span>
                                <button @click="buyForm.qty++"
                                    class="h-8 w-8 flex items-center justify-center rounded-lg text-slate-400 hover:bg-slate-700 hover:text-white transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>
                            <span class="text-xs text-slate-500" x-show="buyForm.qty > 5">Max order optimized</span>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <span class="text-sm font-semibold text-white mb-2 block">Payment Method</span>
                        <div class="grid grid-cols-1 gap-2">
                            <template x-for="method in paymentMethods" :key="method.id">
                                <label
                                    class="flex cursor-pointer items-center justify-between rounded-xl border p-3 transition-all"
                                    :class="buyForm.payment === method.id ?
                                        'border-indigo-500 bg-indigo-500/10' :
                                        'border-slate-700 bg-slate-800/50 hover:border-slate-600'">
                                    <div class="flex items-center gap-3">
                                        <div class="h-5 w-5 rounded-full border border-slate-600 flex items-center justify-center"
                                            :class="buyForm.payment === method.id ? 'border-indigo-500 bg-indigo-500' : ''">
                                            <div class="h-2 w-2 bg-white rounded-full opacity-0"
                                                :class="buyForm.payment === method.id ? 'opacity-100' : ''"></div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <img :src="method.logo" class="h-5 w-5 object-contain opacity-80" />
                                            <span class="text-xs font-medium text-slate-300"
                                                x-text="method.label"></span>
                                        </div>
                                    </div>
                                    <input type="radio" :value="method.id" x-model="buyForm.payment"
                                        class="hidden" />
                                </label>
                            </template>
                        </div>
                    </div>

                </div>

                <!-- Footer / Action Area -->
                <div class="mt-8 pt-6 border-t border-white/10">
                    <div class="flex items-end justify-between mb-4">
                        <div>
                            <span class="text-xs text-slate-400">Total Price</span>
                            <div class="flex items-baseline gap-2">
                                <span class="font-display text-2xl font-bold text-white"
                                    x-text="subtotalLabel"></span>
                                <span class="text-sm text-slate-500" x-text="subtotalFiatLabel"></span>
                            </div>
                        </div>
                    </div>
                    <button @click="submitBuy"
                        class="group relative w-full overflow-hidden rounded-xl bg-indigo-600 py-4 font-bold text-white shadow-lg shadow-indigo-500/30 transition hover:bg-indigo-500 hover:scale-[1.02] active:scale-[0.98]">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Add to Cart
                            <svg class="h-5 w-5 transition group-hover:translate-x-1" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </span>
                    </button>
                    <p class="mt-3 text-center text-[10px] text-slate-500">Secure transaction encrypted by KulinoPay
                    </p>
                </div>

            </div>
        </div>

    </div>
</div>
