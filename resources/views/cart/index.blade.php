<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Kulino House</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;700&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        slate: {
                            850: '#151e2e',
                            900: '#0f172a',
                            950: '#020617',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        /* CustomScrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>
</head>

<body class="bg-slate-950 text-slate-200 antialiased" x-data="cartApp()">

    <!-- Navbar Simple -->
    <header class="sticky top-0 z-40 border-b border-white/5 bg-slate-950/80 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" class="h-8 w-8 object-contain" alt="Logo">
                <span class="font-display text-lg font-bold text-white">Kulino House</span>
            </a>
            <div class="flex items-center gap-4">
                <span class="font-display text-sm font-semibold text-slate-400">Keranjang anda</span>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl p-4 sm:p-6 lg:p-8 pb-32">

        <!-- Top Info Alert -->
        <div class="mb-6 rounded-xl border border-blue-500/20 bg-blue-500/10 p-4">
            <h3 class="flex items-center gap-2 text-sm font-semibold text-blue-400">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor">
                    <path
                        d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm-1-11v6h2v-6h-2zm0-4v2h2V7h-2z" />
                </svg>
                Informasi
            </h3>
            <p class="mt-1 text-xs text-slate-300">Cek kembali produk yang akan dibeli dan langsung checkout. Jangan
                lupa isi kontak untuk pengiriman!</p>
        </div>

        <!-- FORM WRAPPER FOR CHECKOUT -->
        <form action="{{ route('cart.checkout') }}" method="POST" id="checkoutForm">
            @csrf
            <div class="space-y-6">

                <!-- CART ITEMS SECTION -->
                <div class="rounded-3xl border border-white/5 bg-slate-900/50 p-5 shadow-xl">
                    <div class="mb-4 flex items-center justify-between border-b border-white/5 pb-4">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" checked
                                class="h-4 w-4 rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500/50">
                            <h2 class="font-display text-sm font-semibold text-white">Periksa Keranjang</h2>
                            <span class="text-xs text-slate-400">Pilih Semua</span>
                        </div>
                        <button type="button" @click="clearCart"
                            class="text-xs font-medium text-slate-400 hover:text-white">Hapus
                            semua</button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(item, index) in cartItems" :key="item.id">
                            <div
                                class="relative flex gap-4 rounded-xl border border-white/5 bg-slate-950/30 p-4 transition hover:border-indigo-500/30">
                                <!-- Checkbox -->
                                <div class="flex items-center">
                                    <input type="checkbox" x-model="item.selected"
                                        class="h-4 w-4 rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500/50">
                                </div>

                                <!-- Image -->
                                <div class="h-12 w-12 flex-shrink-0 overflow-hidden rounded-lg bg-slate-800">
                                    <img :src="item.image" class="h-full w-full object-cover" alt="Product">
                                </div>

                                <!-- Details -->
                                <div class="flex flex-1 flex-col justify-center">
                                    <h3 class="text-sm font-bold text-white" x-text="item.name"></h3>
                                    <p class="text-[10px] text-slate-500" x-text="item.description"></p>
                                    <div class="mt-1 font-mono text-xs text-slate-400">
                                        <span x-text="formatKHC(item.price)"></span> x <span x-text="item.qty"></span>
                                        =
                                        <span class="text-white" x-text="formatKHC(item.price * item.qty)"></span>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex flex-col items-end justify-between">
                                    <button type="button" @click="removeItem(item.id, index)"
                                        class="text-slate-500 hover:text-red-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                    <div
                                        class="flex items-center gap-2 rounded-lg bg-slate-900 border border-white/5 p-1">
                                        <button type="button" @click="decreaseQty(index)"
                                            class="flex h-5 w-5 items-center justify-center rounded bg-slate-800 text-slate-400 hover:text-white">-</button>
                                        <span class="w-4 text-center text-xs font-medium text-white"
                                            x-text="item.qty"></span>
                                        <button type="button" @click="increaseQty(index)"
                                            class="flex h-5 w-5 items-center justify-center rounded bg-slate-800 text-slate-400 hover:text-white">+</button>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <div x-show="cartItems.length === 0" class="py-8 text-center text-xs text-slate-500">
                            Keranjang belanja Anda kosong.
                        </div>
                    </div>

                    <!-- Warning Alert inside Cart Section -->
                    <div class="mt-4 rounded border-l-2 border-yellow-500 bg-yellow-500/10 px-4 py-3">
                        <p class="text-xs text-yellow-500">Ada produk yang akan dikirim manual</p>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-white/5 pt-4">
                        <div>
                            <p class="text-xs text-slate-400">Total Item</p>
                            <p class="font-display text-lg font-bold text-white" x-text="selectedItemsCount"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-400">Subtotal</p>
                            <p class="font-display text-lg font-bold text-white" x-text="formatKHC(subtotal)"></p>
                        </div>
                    </div>
                </div>

                <!-- VOUCHER -->
                <div class="rounded-3xl border border-white/5 bg-slate-900/50 p-5 shadow-xl">
                    <h2 class="mb-3 font-display text-sm font-semibold text-white">Gunakan Voucher</h2>
                    <div class="space-y-3">
                        <div class="flex gap-2">
                            <input type="text" placeholder="Masukkan kode voucher..."
                                class="flex-1 rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-xs text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <button type="button"
                                class="rounded-xl bg-white px-6 py-2.5 text-xs font-bold text-slate-950 transition hover:bg-slate-200">Gunakan</button>
                        </div>
                        <p class="text-[10px] text-slate-500">Masukkan kode voucher untuk mendapatkan diskon.</p>
                        <button type="button"
                            class="flex items-center gap-2 rounded-lg bg-indigo-600 py-2 px-4 text-xs font-medium text-white transition hover:bg-indigo-500 w-fit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 9a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zm7-11a1 1 0 00-1 1v1h-1a1 1 0 000 2h1v1a1 1 0 002 0V6h1a1 1 0 000-2h-1V3a1 1 0 00-1-1zm0 9a1 1 0 00-1 1v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1v-1a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            Cek Promo Tersedia
                        </button>
                    </div>
                </div>

                <!-- PAYMENT METHODS ACCORDION -->
                <div class="rounded-3xl border border-white/5 bg-slate-900/50 p-5 shadow-xl">
                    <h2 class="mb-4 font-display text-sm font-semibold text-white">Pilih Pembayaran</h2>
                    <input type="hidden" name="payment_method" :value="selectedPayment || 'qris'">
                    <div class="space-y-2">

                        <!-- 1. INSTANT (Dummy) -->
                        <div class="overflow-hidden rounded-xl border border-white/5 bg-slate-950/30">
                            <button type="button" @click="togglePayment('instant')"
                                class="flex w-full items-center justify-between p-4 text-left transition hover:bg-white/5">
                                <span class="text-xs font-bold text-white uppercase tracking-wider">BAYAR CEPAT
                                    (REKOMENDASI)</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400 transition"
                                    :class="selectedPayment === 'instant' ? 'rotate-180' : ''" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="selectedPayment === 'instant'" x-collapse
                                class="border-t border-white/5 p-4">
                                <label
                                    class="flex cursor-pointer items-center gap-3 rounded-lg border border-indigo-500/50 bg-indigo-500/10 p-3">
                                    <input type="radio" value="instant" x-model="selectedPayment" class="hidden">
                                    <div class="flex h-8 w-8 items-center justify-center rounded bg-slate-800 p-1">
                                        <img src="{{ asset('images/logo.png') }}" class="h-full w-full object-contain"
                                            alt="Kulino">
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-white">Kulino Instant</p>
                                        <p class="text-xs text-slate-400">Terhubung otomatis</p>
                                    </div>
                                    <div class="ml-auto h-4 w-4 rounded-full border border-indigo-500 bg-indigo-500">
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- 2. QRIS (Main Request) -->
                        <div class="overflow-hidden rounded-xl border border-white/5 bg-slate-950/30">
                            <button type="button" @click="togglePayment('qris')"
                                class="flex w-full items-center justify-between p-4 text-left transition hover:bg-white/5">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-white uppercase tracking-wider">SCAN
                                        QRIS</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400 transition"
                                    :class="selectedPayment === 'qris' ? 'rotate-180' : ''" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="selectedPayment === 'qris'" x-collapse class="border-t border-white/5 p-4">
                                <label
                                    class="block cursor-pointer rounded-xl border-2 border-indigo-500 bg-indigo-500/10 p-4 transition">
                                    <input type="radio" value="qris" x-model="selectedPayment" class="hidden">
                                    <div class="flex items-start gap-4">
                                        <div
                                            class="flex h-12 w-12 items-center justify-center rounded-lg bg-white p-1">
                                            <img src="{{ asset('images/qris.png') }}"
                                                class="h-full w-full object-contain" alt="QRIS">
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex justify-between">
                                                <div>
                                                    <p class="font-display text-sm font-bold text-blue-400">QRIS KULINO
                                                    </p>
                                                    <p class="font-mono text-lg font-bold text-white"
                                                        x-text="formatKHC(grandTotal)"></p>
                                                </div>
                                            </div>
                                            <p class="mt-1 text-[10px] text-slate-400">Minimal Transaksi Rp100 dan
                                                Maksimal
                                                Rp5.000.000</p>

                                            <div class="mt-3 rounded border border-blue-500/20 bg-blue-500/10 p-2">
                                                <p class="text-[10px] text-blue-300">Biaya +Rp. 250 dan 0.70%</p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- 3. Virtual Account (Dummy) -->
                        <div class="overflow-hidden rounded-xl border border-white/5 bg-slate-950/30">
                            <button type="button" @click="togglePayment('va')"
                                class="flex w-full items-center justify-between p-4 text-left transition hover:bg-white/5">
                                <span class="text-xs font-bold text-white uppercase tracking-wider">VIRTUAL
                                    ACCOUNT</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400 transition"
                                    :class="selectedPayment === 'va' ? 'rotate-180' : ''" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="selectedPayment === 'va'" x-collapse class="border-t border-white/5 p-4">
                                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                                    <template
                                        x-for="bank in [
                                        { name: 'BCA', logo: '{{ asset('images/bca.png') }}' },
                                        { name: 'BNI', logo: '{{ asset('images/bni.png') }}' },
                                        { name: 'BRI', logo: '{{ asset('images/bri.png') }}' },
                                        { name: 'Mandiri', logo: '{{ asset('images/mandiri.png') }}' }
                                    ]">
                                        <button type="button"
                                            class="flex h-12 w-full items-center justify-center rounded-xl border border-white/10 bg-white p-2 transition hover:bg-slate-200">
                                            <img :src="bank.logo" :alt="bank.name"
                                                class="h-full max-w-full object-contain">
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CONTACT INFO SECTION -->
                <div class="rounded-3xl border border-white/5 bg-slate-900/50 p-5 shadow-xl">
                    <h2 class="mb-3 font-display text-sm font-semibold text-white">Kontak Penerima</h2>
                    <div class="relative">
                        <input type="email" name="email" placeholder="example@gmail.com"
                            class="w-full rounded-xl border border-white/10 bg-slate-950 px-4 py-3 text-xs text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            required>
                        <button type="button" class="absolute right-3 top-3 text-slate-500 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                    <p class="mt-2 text-[10px] text-slate-500">Diperlukan untuk mengirim informasi pesanan melalui
                        email.
                        Pastikan email Anda aktif, dapat menerima pesan, dan storage email tidak penuh.</p>
                </div>
            </div>

            <!-- Floating Bottom Button (or Sticky Bottom) -->
            <div class="mt-8 flex justify-center">
                <button type="submit"
                    class="flex items-center gap-2 rounded-xl bg-white px-8 py-3 font-display text-sm font-bold text-slate-950 shadow-lg shadow-white/10 transition hover:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                    </svg>
                    Order Sekarang
                </button>
            </div>
        </form>

    </main>

    <script>
        function cartApp() {
            return {
                selectedPayment: 'qris', // Default open
                cartItems: @json($cartItems),

                get selectedItems() {
                    return this.cartItems.filter(item => item.selected);
                },

                get selectedItemsCount() {
                    return this.selectedItems.length;
                },

                get subtotal() {
                    return this.selectedItems.reduce((acc, item) => acc + (item.price * item.qty), 0);
                },

                get grandTotal() {
                    return this.subtotal;
                },

                get subtotalIDR() {
                    return this.selectedItems.reduce((acc, item) => acc + (item.price_idr * item.qty), 0);
                },

                get grandTotalIDR() {
                    return this.subtotalIDR;
                },

                formatKHC(val) {
                    return val + ' KHC';
                },

                formatIDR(val) {
                    return new Intl.NumberFormat('id-ID').format(val);
                },

                togglePayment(id) {
                    this.selectedPayment = this.selectedPayment === id ? null : id;
                },

                increaseQty(index) {
                    this.cartItems[index].qty++;
                },

                decreaseQty(index) {
                    if (this.cartItems[index].qty > 1) {
                        this.cartItems[index].qty--;
                    }
                },

                async removeItem(id, index) {
                    if (confirm('Hapus item ini?')) {
                        // Optimistic UI update
                        this.cartItems.splice(index, 1);

                        // Backend Sync
                        await fetch('/cart/remove', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                id: id
                            })
                        });
                    }
                },

                async clearCart() {
                    if (confirm('Hapus semua item?')) {
                        this.cartItems = [];
                        await fetch('/cart/clear', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        });
                    }
                }
            }
        }
    </script>
</body>

</html>
