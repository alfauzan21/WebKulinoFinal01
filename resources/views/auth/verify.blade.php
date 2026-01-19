@extends('layouts.app')

@section('content')
    <div class="min-h-screen pt-24 pb-12 flex flex-col items-center justify-center px-4">
        <div class="max-w-md w-full bg-slate-900/50 backdrop-blur-xl border border-white/5 rounded-2xl p-8 shadow-2xl">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-500/10 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-400" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-white mb-2">Verify Email</h2>
                <p class="text-slate-400">
                    We've sent a 6-digit verification code to <br />
                    <span class="text-white font-medium">{{ session('email') ?? ($email ?? 'your email') }}</span>
                </p>
            </div>

            <form action="{{ route('verify.post') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="email" value="{{ session('email') ?? $email }}">

                <div>
                    <label for="code" class="block text-sm font-medium text-slate-300 mb-2">Verification Code</label>
                    <input type="text" name="code" id="code" required maxlength="6"
                        class="block w-full text-center text-3xl tracking-[0.5em] font-bold rounded-lg border border-white/10 bg-slate-950 px-3 py-4 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                        placeholder="000000">
                    @error('code')
                        <span class="text-xs text-red-500 mt-2 block text-center">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg font-semibold transition shadow-lg shadow-indigo-500/20">
                    Verify & Login
                </button>
            </form>
        </div>
    </div>
@endsection
