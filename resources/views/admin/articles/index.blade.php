@extends('layouts.admin')

@section('header', 'Newsroom Management')

@section('content')
    <div class="flex justify-between items-center">
        <h3 class="text-xl font-semibold text-white">All Articles</h3>
        <a href="{{ route('admin.articles.create') }}"
            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-medium transition">
            Add New Article
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-white/5 bg-slate-900/50">
        <table class="w-full text-left text-sm text-slate-400">
            <thead class="bg-slate-950/50 text-xs uppercase text-slate-300">
                <tr>
                    <th class="p-4">Title</th>
                    <th class="p-4">Tag</th>
                    <th class="p-4">Published At</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($articles as $article)
                    <tr class="hover:bg-white/5 transition">
                        <td class="p-4 font-medium text-white">{{ $article->title }}</td>
                        <td class="p-4">
                            <span
                                class="inline-flex items-center rounded-md bg-indigo-500/10 px-2 py-1 text-xs font-medium text-indigo-400">
                                {{ $article->tag }}
                            </span>
                        </td>
                        <td class="p-4">{{ $article->published_at ? $article->published_at->format('M d, Y') : '-' }}
                        </td>
                        <td class="p-4">
                            <span
                                class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium 
                                {{ $article->status === 'published' ? 'bg-green-500/10 text-green-400' : '' }}
                                {{ $article->status === 'draft' ? 'bg-slate-500/10 text-slate-400' : '' }}
                                {{ $article->status === 'archived' ? 'bg-yellow-500/10 text-yellow-400' : '' }}">
                                {{ ucfirst($article->status) }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.articles.edit', $article) }}"
                                    class="p-2 text-slate-400 hover:text-white transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                        class="w-5 h-5">
                                        <path
                                            d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                                        <path
                                            d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25v-5.5a.75.75 0 00-1.5 0v5.5a1.25 1.25 0 01-1.25 1.25h-9.5a1.25 1.25 0 01-1.25-1.25v-9.5z" />
                                    </svg>
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST"
                                    onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-red-400 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                            class="w-5 h-5">
                                            <path fill-rule="evenodd"
                                                d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-500">
                            No articles found. Start by writing one!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
@endsection
