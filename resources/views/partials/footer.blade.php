<footer class="border-t border-white/5 bg-slate-950/98">
    <div class="mx-auto max-w-6xl px-4 pb-6 pt-10 lg:px-6 lg:pt-14">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)_minmax(0,1fr)]">
            <!-- Brand & Mission -->
            <div class="space-y-4">
                <a href="#hero" class="inline-flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Kulino House Logo" class="h-12 w-12 object-contain" />
                    <span class="font-display text-xl font-semibold text-white tracking-tight">
                        Kulino House
                    </span>
                </a>

                <p class="text-sm leading-relaxed text-slate-300">
                    Membawa pengalaman gaming & crypto yang mudah diakses, terintegrasi, dan futuristik. Koleksi merch
                    eksklusif, ecosystem token, dan game premium dalam satu platform.
                </p>

                <p class="text-xs text-slate-400">
                    Headquartered in Jakarta, Indonesia · Registered at <span class="font-mono text-indigo-300">Kulino
                        Digital Labs Inc.</span>
                </p>
            </div>

            <!-- Quick Links -->
            <div class="space-y-4">
                <h4 class="font-display text-sm font-semibold uppercase tracking-[0.25em] text-indigo-300">
                    Quick Links
                </h4>
                <ul class="flex flex-col gap-2 text-sm text-slate-300">
                    <li class="transition">
                        <a href="#games" class="inline-flex items-center gap-2 hover:text-indigo-300">
                            <span class="inline-flex h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                            Game Hub
                        </a>
                    </li>
                    <li class="transition">
                        <a href="#products" class="inline-flex items-center gap-2 hover:text-indigo-300">
                            <span class="inline-flex h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                            Merchandise
                        </a>
                    </li>
                    <li class="transition">
                        <a href="#news" class="inline-flex items-center gap-2 hover:text-indigo-300">
                            <span class="inline-flex h-1.5 w-1.5 rounded-full bg-violet-400"></span>
                            News & Updates
                        </a>
                    </li>
                    <li class="transition">
                        <a href="#" class="inline-flex items-center gap-2 hover:text-indigo-300">
                            <span class="inline-flex h-1.5 w-1.5 rounded-full bg-sky-400"></span>
                            Kulino House Coin
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Social & Support -->
            <div class="space-y-4">
                <h4 class="font-display text-sm font-semibold uppercase tracking-[0.25em] text-blue-300">
                    Connect & Support
                </h4>
                <div class="flex flex-col gap-3 text-sm text-slate-300">
                    <!-- Social media -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <a href="#"
                            class="flex flex-col items-center gap-1 rounded-2xl border border-slate-700/80 bg-slate-900/80 px-3 py-2 text-center text-[11px] transition duration-300 hover:scale-105 hover:border-indigo-400 hover:bg-slate-900 hover:shadow-lg hover:shadow-indigo-500/30">
                            <span
                                class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-purple-600">
                                <span class="text-[14px] font-semibold">X</span>
                            </span>
                            <span>Twitter</span>
                        </a>
                        <a href="#"
                            class="flex flex-col items-center gap-1 rounded-2xl border border-slate-700/80 bg-slate-900/80 px-3 py-2 text-center text-[11px] transition duration-300 hover:scale-105 hover:border-blue-400 hover:bg-slate-900 hover:shadow-lg hover:shadow-blue-500/30">
                            <span
                                class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-sky-500 to-blue-600">
                                <span class="text-[14px] font-semibold">D</span>
                            </span>
                            <span>Discord</span>
                        </a>
                        <a href="#"
                            class="flex flex-col items-center gap-1 rounded-2xl border border-slate-700/80 bg-slate-900/80 px-3 py-2 text-center text-[11px] transition duration-300 hover:scale-105 hover:border-pink-400 hover:bg-slate-900 hover:shadow-lg hover:shadow-pink-500/30">
                            <span
                                class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-pink-500 to-rose-600">
                                <span class="text-[14px] font-semibold">I</span>
                            </span>
                            <span>Instagram</span>
                        </a>
                        <a href="#"
                            class="flex flex-col items-center gap-1 rounded-2xl border border-slate-700/80 bg-slate-900/80 px-3 py-2 text-center text-[11px] transition duration-300 hover:scale-105 hover:border-purple-400 hover:bg-slate-900 hover:shadow-lg hover:shadow-purple-500/30">
                            <span
                                class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-600">
                                <span class="text-[14px] font-semibold">T</span>
                            </span>
                            <span>Telegram</span>
                        </a>
                    </div>
                    <!-- Support email -->
                    <p class="text-xs text-slate-400">
                        Need help? <a href="mailto:support@kulino.house"
                            class="font-mono text-blue-300 hover:text-blue-200">support@kulino.house</a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="mt-10 border-t border-slate-800/80 pt-5">
            <div class="flex flex-col items-center justify-between gap-3 text-xs text-slate-400 sm:flex-row">
                <p>
                    © <span id="year"></span> Kulino House. All rights reserved.
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="font-mono text-slate-300">KHC v1.4.0</span>
                    <span class="h-4 w-px bg-slate-700/80"></span>
                    <a href="#" class="hover:text-blue-300">Terms of Use</a>
                    <a href="#" class="hover:text-blue-300">Privacy Policy</a>
                    <a href="#" class="hover:text-blue-300">Cookie Notice</a>
                </div>
            </div>
        </div>
    </div>
</footer>
