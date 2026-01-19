@extends('layouts.admin')

@section('header', 'Write New Article')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.articles.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="space-y-4 rounded-xl border border-white/5 bg-slate-900/50 p-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-300">Article Title</label>
                    <input type="text" name="title" id="title" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                        placeholder="e.g. Kulino Network Launch">
                </div>

                <!-- Excerpt -->
                <div>
                    <label for="excerpt" class="block text-sm font-medium text-slate-300">Excerpt / Content</label>
                    <textarea name="excerpt" id="excerpt" rows="5" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                        placeholder="Write your article summary here..."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Tag -->
                    <div>
                        <label for="tag" class="block text-sm font-medium text-slate-300">Tag / Category</label>
                        <input type="text" name="tag" id="tag" required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            placeholder="e.g. Ecosystem">
                    </div>
                    <!-- Published At -->
                    <div>
                        <label for="published_at" class="block text-sm font-medium text-slate-300">Publish Date</label>
                        <input type="date" name="published_at" id="published_at" required
                            class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <!-- External Link -->
                <div>
                    <label for="link" class="block text-sm font-medium text-slate-300">Read More URL</label>
                    <input type="url" name="link" id="link"
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                        placeholder="https://testnet.kulino.id/news/123">
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-300">Status</label>
                    <select name="status" id="status" required
                        class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-white focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.articles.index') }}"
                    class="px-4 py-2 text-sm font-medium text-slate-400 hover:text-white transition">Cancel</a>
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 transition">
                    Publish Article
                </button>
            </div>
        </form>
    </div>
@endsection
