<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Kulino House</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            color-scheme: dark;
        }

        body {
            font-family: "Inter", sans-serif;
            background: #020617;
        }

        .font-display {
            font-family: "Space Grotesk", sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="flex min-h-screen" x-data="{ sidebarOpen: false }">
    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-20 bg-slate-950/80 backdrop-blur-sm lg:hidden"
        @click="sidebarOpen = false"></div>

    <!-- Sidebar -->
    <aside
        class="fixed inset-y-0 left-0 z-30 w-64 border-r border-white/5 bg-slate-950 transition-transform duration-300 lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        <div class="flex h-16 items-center justify-between px-6 border-b border-white/5">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-10 object-contain">
                <span class="font-display text-lg font-bold text-white">Kulino Admin</span>
            </div>
            <!-- Mobile Close Button -->
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <nav class="p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-500/10 text-indigo-300 ring-1 ring-inset ring-indigo-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                Dashboard
            </a>
            <div class="pt-4 pb-2">
                <p class="px-4 text-[10px] font-semibold uppercase tracking-wider text-slate-500">Analytics</p>
            </div>
            <a href="{{ route('admin.visitors.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.visitors.*') ? 'bg-indigo-500/10 text-indigo-300 ring-1 ring-inset ring-indigo-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                Visitor Dashboard
            </a>
            <div class="pt-4 pb-2">
                <p class="px-4 text-[10px] font-semibold uppercase tracking-wider text-slate-500">Content Management</p>
            </div>
            <a href="{{ route('admin.games.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.games.*') ? 'bg-indigo-500/10 text-indigo-300 ring-1 ring-inset ring-indigo-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                Game Hub
            </a>
            <a href="{{ route('admin.products.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.products.*') ? 'bg-indigo-500/10 text-indigo-300 ring-1 ring-inset ring-indigo-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                Merch Store
            </a>
            <a href="{{ route('admin.articles.index') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.articles.*') ? 'bg-indigo-500/10 text-indigo-300 ring-1 ring-inset ring-indigo-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                Newsroom
            </a>
        </nav>
        <div class="absolute bottom-0 w-full border-t border-white/5 p-4 space-y-2">
            <a href="{{ route('home') }}"
                class="flex w-full items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                Exit to Home
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex w-full items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-red-500/10 hover:text-red-400">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <main class="flex-1 lg:pl-64 transition-all duration-300">
        <div
            class="border-b border-white/5 bg-slate-950/50 backdrop-blur-md sticky top-0 z-10 px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="text-slate-400 hover:text-white lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <h2 class="text-sm font-medium text-slate-300">@yield('header', 'Overview')</h2>
            </div>
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-indigo-500 to-blue-500"></div>
                <span class="text-sm font-medium text-white hidden sm:block">{{ Auth::user()->name }}</span>
            </div>
        </div>

        <div class="p-6 lg:p-10 space-y-8">
            @yield('content')
        </div>
    </main>
    @stack('scripts')
</body>

</html>
