@extends('layouts.admin')

@section('header', 'Edit Article')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.articles.update', $article) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-4 rounded-xl border border-white/5 bg-slate-900/50 p-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-300">Article Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <!-- Excerpt -->
                <div>
                    <label for="excerpt" class="block text-sm font-medium text-slate-300">Excerpt / Content</label>
                    <textarea name="excerpt" id="excerpt" rows="5" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('excerpt', $article->excerpt) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Tag -->
                    <div>
                        <label for="tag" class="block text-sm font-medium text-slate-300">Tag / Category</label>
                        <input type="text" name="tag" id="tag" value="{{ old('tag', $article->tag) }}" required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <!-- Published At -->
                    <div>
                        <label for="published_at" class="block text-sm font-medium text-slate-300">Publish Date</label>
                        <input type="date" name="published_at" id="published_at"
                            value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d') : '') }}"
                            required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <!-- External Link -->
                <div>
                    <label for="link" class="block text-sm font-medium text-slate-300">Read More URL</label>
                    <input type="url" name="link" id="link" value="{{ old('link', $article->link) }}"
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                        placeholder="https://testnet.kulino.id/news/123">
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-300">Status</label>
                    <select name="status" id="status" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="published" {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>
                            Published</option>
                        <option value="draft" {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>Draft
                        </option>
                        <option value="archived" {{ old('status', $article->status) == 'archived' ? 'selected' : '' }}>
                            Archived</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.articles.index') }}"
                    class="px-4 py-2 text-sm font-medium text-slate-400 hover:text-white transition">Cancel</a>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 transition">
                    Update Article
                </button>
            </div>
        </form>
    </div>
@endsection
