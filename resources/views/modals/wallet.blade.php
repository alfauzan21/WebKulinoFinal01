<!-- CONNECT WALLET MODAL -->
<div x-show="walletModalOpen" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur">
    <div @click.outside="walletModalOpen=false" x-transition.scale.origin.center.duration.200ms
        class="relative w-full max-w-md overflow-hidden rounded-3xl border border-indigo-400/40 bg-slate-950/95 shadow-2xl shadow-indigo-500/40">
        <div
            class="absolute inset-x-10 -top-24 h-40 rounded-full bg-gradient-to-b from-indigo-500/25 via-blue-500/10 to-transparent blur-3xl">
        </div>
        <div class="relative space-y-4 p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-[0.25em] text-indigo-300">Connect Wallet</p>
                    <h3 class="mt-1 font-display text-lg font-semibold text-white">Pilih wallet favorit kamu</h3>
                    <p class="mt-1 text-xs text-slate-300">Integrasi siap untuk MetaMask, Phantom, OKX Wallet, dan wallet
                        EVM/Solana lain melalui Laravel + library blockchain.</p>
                </div>
                <button @click="walletModalOpen=false"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-slate-900/80 text-slate-400 transition hover:bg-slate-800 hover:text-indigo-200">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                        stroke="currentColor" stroke-width="1.6">
                        <path d="M6 6l12 12M6 18L18 6" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <template x-for="wallet in wallets" :key="wallet.id">
                    <button @click="connectWallet(wallet)"
                        class="group flex flex-col items-start gap-1 rounded-2xl border border-slate-700/80 bg-slate-900/80 px-3 py-3 text-left text-slate-200 shadow-sm shadow-black/60 transition hover:border-indigo-400 hover:bg-slate-900/90">
                        <div class="flex items-center gap-2">
                            <div class="flex h-7 w-7 items-center justify-center rounded-xl bg-slate-950/90">
                                <span class="h-3 w-3 rounded-full" :class="wallet.color"></span>
                            </div>
                            <span class="text-[11px] font-medium" x-text="wallet.name"></span>
                        </div>
                        <span class="text-[10px] text-slate-400" x-text="wallet.desc"></span>
                    </button>
                </template>
            </div>

            <div class="rounded-2xl border border-indigo-500/30 bg-indigo-500/5 px-3 py-2 text-[11px] text-indigo-100">
                <p class="font-medium">Tidak ada wallet?</p>
                <p class="text-indigo-200/80">Install MetaMask atau Phantom, lalu hubungkan ke akun Kulino House.
                    Integrasi backend Laravel dapat memverifikasi signature dan menyimpan wallet address user.</p>
            </div>
        </div>
    </div>
</div>
