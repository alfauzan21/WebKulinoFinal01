@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <!-- Stats Card -->
        <div class="rounded-2xl border border-white/5 bg-slate-900/50 p-6 shadow-xl shadow-black/20">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-400">Total Games</p>
                    <h3 class="mt-2 text-3xl font-display font-bold text-white">{{ \App\Models\Game::count() }}
                    </h3>
                </div>
                <div class="rounded-lg bg-green-500/10 p-2 text-green-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-white/5 bg-slate-900/50 p-6 shadow-xl shadow-black/20">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-400">Products</p>
                    <h3 class="mt-2 text-3xl font-display font-bold text-white">
                        {{ \App\Models\Product::count() }}</h3>
                </div>
                <div class="rounded-lg bg-indigo-500/10 p-2 text-indigo-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-white/5 bg-slate-900/50 p-6 shadow-xl shadow-black/20">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-400">News Articles</p>
                    <h3 class="mt-2 text-3xl font-display font-bold text-white">
                        {{ \App\Models\Article::count() }}</h3>
                </div>
                <div class="rounded-lg bg-violet-500/10 p-2 text-violet-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Security Locked Admin Data -->
    <div x-data="{ locked: true, code: '', error: false }" class="mt-8 mb-8">
        <template x-if="locked">
            <div
                class="relative overflow-hidden rounded-2xl border border-red-500/20 bg-red-950/20 p-8 text-center backdrop-blur-sm">
                <div
                    class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-red-500/10 text-red-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="h-8 w-8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                </div>
                <h3 class="mb-2 text-xl font-bold text-white">Restricted Access</h3>
                <p class="mb-6 text-sm text-slate-400">Enter security code to view Admin Credentials.</p>

                <div class="mx-auto max-w-xs">
                    <input type="password" x-model="code"
                        @keydown.enter="if(code === '{{ env('ADMIN_LOCK_CODE', '090909') }}') { locked = false; error = false; } else { error = true; code = ''; }"
                        class="w-full rounded-lg border border-white/10 bg-slate-900 px-4 py-3 text-center text-white tracking-widest focus:border-red-500 focus:outline-none focus:ring-1 focus:ring-red-500"
                        placeholder="ENTER CODE">
                    <p x-show="error" class="mt-2 text-xs text-red-500 font-bold animate-pulse">ACCESS DENIED: INVALID CODE
                    </p>
                    <button
                        @click="if(code === '{{ env('ADMIN_LOCK_CODE', '090909') }}') { locked = false; error = false; } else { error = true; code = ''; }"
                        class="mt-4 w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">
                        Unlock Data
                    </button>
                </div>
            </div>
        </template>

        <template x-if="!locked">
            <div class="rounded-2xl border border-white/5 bg-slate-900/50 p-6 shadow-xl shadow-black/20">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white">Admin Credentials</h3>
                        <p class="text-xs text-slate-400">List of authorized administrators.</p>
                    </div>
                    <button @click="locked = true; code = ''"
                        class="rounded-lg bg-slate-800 px-3 py-1 text-xs text-slate-400 hover:text-white">
                        Lock Access
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-400">
                        <thead class="text-xs uppercase text-slate-500 bg-slate-950/50">
                            <tr>
                                <th class="px-4 py-3 rounded-l-lg">Admin Name</th>
                                <th class="px-4 py-3">Username</th>
                                <th class="px-4 py-3">Email (Gmail)</th>
                                <th class="px-4 py-3 rounded-r-lg text-right">Password (Plain)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($admins as $admin)
                                <tr class="hover:bg-white/5 transition">
                                    <td class="px-4 py-3 font-medium text-white">{{ $admin->name }}</td>
                                    <td class="px-4 py-3">{{ $admin->username }}</td>
                                    <td class="px-4 py-3">{{ $admin->email }}</td>
                                    <td class="px-4 py-3 text-right font-mono text-xs text-red-400 bg-red-500/5 rounded">
                                        {{ $admin->plain_password ?? 'Encrypted' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </template>
    </div>

    <!-- Empty State / Welcome -->
    <div class="rounded-2xl border border-dashed border-slate-800 bg-slate-900/30 p-12 text-center">
        <div class="mx-auto mb-4 h-12 w-12 rounded-full bg-slate-800 flex items-center justify-center text-slate-500">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
            </svg>
        </div>
        <h3 class="text-white font-medium">Ready to Manage</h3>
        <p class="text-slate-500 mt-1 max-w-sm mx-auto text-sm">Select a module from the sidebar to start
            managing your game ecosystem contents.</p>
    </div>
@endsection
