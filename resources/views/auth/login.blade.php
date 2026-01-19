<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Kulino House</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <style>
        :root {
            color-scheme: dark;
        }

        body {
            font-family: "Inter", sans-serif;
            background: radial-gradient(circle at top, #1e293b 0, #020617 45%, #000 100%);
        }

        .font-display {
            font-family: "Space Grotesk", sans-serif;
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="flex min-h-screen items-center justify-center p-4">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 h-96 w-96 rounded-full bg-indigo-500/20 blur-[100px]"></div>
        <div class="absolute bottom-1/4 right-1/4 h-96 w-96 rounded-full bg-blue-500/10 blur-[100px]"></div>
    </div>

    <div
        class="relative w-full max-w-sm overflow-hidden rounded-3xl border border-white/10 bg-slate-900/80 p-6 sm:p-8 shadow-2xl shadow-indigo-500/10 backdrop-blur-xl">
        <div class="mb-8 text-center sm:mb-10">
            <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center">
                <img src="{{ asset('images/logo.png') }}" alt="Kulino House Logo"
                    class="h-full w-full object-contain drop-shadow-2xl">
            </div>
            <h1 class="font-display text-2xl font-bold text-white">Admin Portal</h1>
            <p class="mt-2 text-xs text-slate-400">Secure access for Kulino House administrators.</p>
        </div>

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div class="space-y-1.5">
                <label class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Username</label>
                <div
                    class="group relative rounded-xl bg-slate-950/50 p-0.5 ring-1 ring-white/10 transition focus-within:ring-indigo-500/50">
                    <input type="text" name="username"
                        class="w-full bg-transparent px-4 py-2.5 text-sm text-white placeholder-slate-600 outline-none transition"
                        placeholder="Enter username" required autofocus>
                </div>
                @error('username')
                    <p class="text-[10px] text-red-400">{{ $message }}</p>
                @enderror
            </div>
            <div class="space-y-1.5" x-data="{ show: false }">
                <label class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Password</label>
                <div
                    class="group relative rounded-xl bg-slate-950/50 p-0.5 ring-1 ring-white/10 transition focus-within:ring-indigo-500/50">
                    <input :type="show ? 'text' : 'password'" name="password"
                        class="w-full bg-transparent pl-4 pr-10 py-2.5 text-sm text-white placeholder-slate-600 outline-none transition"
                        placeholder="••••••••" required>
                    <button type="button" @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 focus:outline-none">
                        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg x-show="show" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="group mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:shadow-indigo-500/40 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                <span>Sign In to Dashboard</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    class="h-4 w-4 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-xs text-slate-500">
                I don't have an account?
                <a href="{{ route('register') }}"
                    class="text-indigo-400 hover:text-indigo-300 font-medium transition">Create one</a>
            </p>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('home') }}"
                class="group inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-slate-300">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    class="h-3 w-3 transition group-hover:-translate-x-0.5" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Return to Website
            </a>
        </div>
    </div>
</body>

</html>
