@extends('layouts.admin')

@section('header', 'Edit Game')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.games.update', $game) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-4 rounded-xl border border-white/5 bg-slate-900/50 p-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-300">Game Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $game->title) }}" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-300">Description</label>
                    <textarea name="description" id="description" rows="3" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('description', $game->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Reward -->
                    <div>
                        <label for="reward" class="block text-sm font-medium text-slate-300">Reward</label>
                        <input type="text" name="reward" id="reward" value="{{ old('reward', $game->reward) }}"
                            required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <!-- Mode -->
                    <div>
                        <label for="mode" class="block text-sm font-medium text-slate-300">Mode</label>
                        <input type="text" name="mode" id="mode" value="{{ old('mode', $game->mode) }}" required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-300">Status</label>
                        <select name="status" id="status" required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="Live" {{ old('status', $game->status) == 'Live' ? 'selected' : '' }}>Live
                            </option>
                            <option value="Maintenance"
                                {{ old('status', $game->status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="Coming Soon"
                                {{ old('status', $game->status) == 'Coming Soon' ? 'selected' : '' }}>Coming Soon</option>
                        </select>
                    </div>
                    <!-- Status Color -->
                    <div>
                        <label for="status_color" class="block text-sm font-medium text-slate-300">Status Color</label>
                        <select name="status_color" id="status_color"
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="bg-green-400"
                                {{ old('status_color', $game->status_color) == 'bg-green-400' ? 'selected' : '' }}>Green
                                (Live)</option>
                            <option value="bg-yellow-400"
                                {{ old('status_color', $game->status_color) == 'bg-yellow-400' ? 'selected' : '' }}>Yellow
                                (Maintenance)</option>
                            <option value="bg-slate-400"
                                {{ old('status_color', $game->status_color) == 'bg-slate-400' ? 'selected' : '' }}>Gray
                                (Coming Soon)</option>
                            <option value="bg-red-400"
                                {{ old('status_color', $game->status_color) == 'bg-red-400' ? 'selected' : '' }}>Red
                                (Offline)</option>
                        </select>
                    </div>
                </div>

                <!-- Game File -->
                <div>
                    <label for="game_file" class="block text-sm font-medium text-slate-300">Game File (ZIP / HTML)</label>
                    @if ($game->game_path)
                        <div class="mb-2 text-xs text-indigo-400">
                            Current File: {{ basename($game->game_path) }}
                        </div>
                    @endif
                    <input type="file" name="game_file" id="game_file" accept=".zip,.rar,.html"
                        class="mt-1 block w-full text-sm text-slate-400 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-500/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-400 hover:file:bg-indigo-500/20">
                    <p class="mt-1 text-xs text-slate-500">Upload .zip to replace content.</p>
                </div>

                <!-- Thumbnail -->
                <div>
                    <label for="thumbnail" class="block text-sm font-medium text-slate-300">Thumbnail Image</label>
                    @if ($game->thumbnail)
                        <div class="mb-2">
                            <img src="{{ asset($game->thumbnail) }}" alt="Current Thumbnail"
                                class="h-16 w-16 rounded-lg object-cover bg-slate-800">
                        </div>
                    @endif
                    <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                        class="mt-1 block w-full text-sm text-slate-400 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-500/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-400 hover:file:bg-indigo-500/20">
                    <p class="mt-1 text-xs text-slate-500">Leave empty to keep current image.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.games.index') }}"
                    class="px-4 py-2 text-sm font-medium text-slate-400 hover:text-white transition">Cancel</a>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 transition">
                    Update Game
                </button>
            </div>
        </form>
    </div>
@endsection
