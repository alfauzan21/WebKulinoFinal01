<!-- SPECIAL KULINO MERCH MODAL -->
<div x-show="kulinoMerchModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur">
    <div @click.outside="kulinoMerchModalOpen=false" x-transition.scale.origin.center.duration.220ms class="relative w-full max-w-lg overflow-hidden rounded-3xl border border-indigo-400/60 bg-slate-950/95 shadow-[0_0_50px_rgba(99,102,241,0.6)]">
        <div class="pointer-events-none absolute inset-0 opacity-60" aria-hidden="true">
            <div class="absolute -left-10 top-10 h-40 w-40 rounded-full bg-indigo-500/10 blur-3xl"></div>
            <div class="absolute -right-10 bottom-10 h-40 w-40 rounded-full bg-blue-500/10 blur-3xl"></div>
        </div>
        <div class="relative space-y-4 p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[10px] font-medium uppercase tracking-[0.3em] text-indigo-300">Kulino Signature</p>
                    <h3 class="mt-1 font-display text-xl font-semibold text-white">Kulino Merchandise Purchase</h3>
                    <p class="mt-1 text-xs text-slate-300">Kamu baru saja memproses pembelian merchandise resmi Kulino House. Tim kami akan mengonfirmasi detail pengiriman dan pembayaran sesuai metode yang kamu pilih.</p>
                </div>
                <button @click="kulinoMerchModalOpen=false" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-slate-900/80 text-slate-400 transition hover:bg-slate-800 hover:text-indigo-200">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M6 6l12 12M6 18L18 6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>
            </div>

            <div class="rounded-2xl border border-white/10 bg-slate-950/90 p-4 text-xs text-slate-200">
                <p class="font-medium text-indigo-200">Order Snapshot</p>
                <div class="mt-2 grid gap-2 md:grid-cols-2">
                    <div class="space-y-0.5">
                        <p class="text-slate-400">Item</p>
                        <p class="font-mono text-[11px] text-slate-100" x-text="selectedProduct?.name"></p>
                    </div>
                    <div class="space-y-0.5">
                        <p class="text-slate-400">Qty</p>
                        <p class="font-mono text-[11px] text-slate-100" x-text="buyForm.qty"></p>
                    </div>
                    <div class="space-y-0.5">
                        <p class="text-slate-400">Payment</p>
                        <p class="font-mono text-[11px] text-slate-100" x-text="getPaymentLabel(buyForm.payment)"></p>
                    </div>
                    <div class="space-y-0.5">
                        <p class="text-slate-400">Total</p>
                        <p class="font-mono text-[11px] text-indigo-300" x-text="subtotalLabel"></p>
                    </div>
                </div>
                <p class="mt-3 text-[11px] text-slate-400">Integrasi Laravel dapat mengarahkan pembayaran ke gateway resmi (ATM/QRIS) atau mengirim auto DM ke admin untuk verifikasi manual.</p>
            </div>

            <button @click="kulinoMerchModalOpen=false" class="flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-indigo-400 via-blue-500 to-indigo-400 px-4 py-2 text-xs font-semibold text-slate-950 shadow-lg shadow-indigo-500/40 transition hover:from-indigo-300 hover:via-blue-400 hover:to-indigo-300">
                Back to Store
            </button>
        </div>
    </div>
</div>