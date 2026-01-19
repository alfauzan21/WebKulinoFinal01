@extends('layouts.admin')

@section('header', 'Add New Game')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="space-y-4 rounded-xl border border-white/5 bg-slate-900/50 p-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-300">Game Title</label>
                    <input type="text" name="title" id="title" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                        placeholder="e.g. Cyber Duel">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-300">Description</label>
                    <textarea name="description" id="description" rows="3" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                        placeholder="Brief description of the game..."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Reward -->
                    <div>
                        <label for="reward" class="block text-sm font-medium text-slate-300">Reward</label>
                        <input type="text" name="reward" id="reward" required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            placeholder="e.g. 500 KHC">
                    </div>
                    <!-- Mode -->
                    <div>
                        <label for="mode" class="block text-sm font-medium text-slate-300">Mode</label>
                        <input type="text" name="mode" id="mode" required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            placeholder="e.g. PVP / PVE">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-300">Status</label>
                        <select name="status" id="status" required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="Live">Live</option>
                            <option value="Maintenance">Maintenance</option>
                            <option value="Coming Soon">Coming Soon</option>
                        </select>
                    </div>
                    <!-- Status Color -->
                    <div>
                        <label for="status_color" class="block text-sm font-medium text-slate-300">Status Color
                            (Tailwind)</label>
                        <select name="status_color" id="status_color"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="bg-green-400">Green (Live)</option>
                            <option value="bg-yellow-400">Yellow (Maintenance)</option>
                            <option value="bg-slate-400">Gray (Coming Soon)</option>
                            <option value="bg-red-400">Red (Offline)</option>
                        </select>
                    </div>
                </div>

                <!-- Game File -->
                <div>
                    <label for="game_file" class="block text-sm font-medium text-slate-300">Game File (ZIP / HTML)</label>
                    <input type="file" name="game_file" id="game_file" accept=".zip,.rar,.html"
                        class="mt-1 block w-full text-sm text-slate-400 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-500/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-400 hover:file:bg-indigo-500/20">
                    <p class="mt-1 text-xs text-slate-500">Upload .zip for game folder or single .html file.</p>
                </div>

                <!-- Thumbnail -->
                <div>
                    <label for="thumbnail" class="block text-sm font-medium text-slate-300">Thumbnail Image</label>
                    <input type="file" name="thumbnail" id="thumbnail" accept="image/*" required
                        class="mt-1 block w-full text-sm text-slate-400 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-500/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-400 hover:file:bg-indigo-500/20">
                    <p class="mt-1 text-xs text-slate-500">Recommended size: 400x400px</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.games.index') }}"
                    class="px-4 py-2 text-sm font-medium text-slate-400 hover:text-white transition">Cancel</a>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 transition">
                    Create Game
                </button>
            </div>
        </form>
    </div>
@endsection
