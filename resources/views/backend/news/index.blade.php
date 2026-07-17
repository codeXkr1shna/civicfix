@section('title', 'News Management')
@extends('backend.layouts.master')
@section('content')
<div class="p-8 max-w-container-max mx-auto w-full">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-3xl font-bold text-on-background">News Management</h2>
            <p class="text-on-surface-variant mt-1">Publish and manage government updates and announcements.</p>
        </div>
        <a href="{{ route('admin.news.create') }}" class="px-5 py-2.5 bg-primary text-white font-semibold rounded-lg hover:bg-primary-container transition-colors flex items-center gap-2 shadow-sm">
            <span class="material-symbols-outlined text-sm">add</span> New Article
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-outline-variant overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Title</th>
                        <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Category</th>
                        <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Author</th>
                        <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Featured</th>
                        <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Published</th>
                        <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-xs font-semibold text-on-surface-variant uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($news as $article)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-on-surface max-w-xs truncate">{{ $article->title }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($article->category)
                                <span class="px-2 py-1 bg-gray-100 text-gray-700 text-[10px] font-bold rounded uppercase">{{ $article->category }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $article->author ?? '—' }}</td>
                        <td class="px-6 py-4">
                            @if($article->is_featured)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Featured</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($article->is_published)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Published</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Draft</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $article->published_at?->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('news.show', $article->slug) }}" target="_blank" class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="View">
                                    <span class="material-symbols-outlined text-sm">visibility</span>
                                </a>
                                <a href="{{ route('admin.news.edit', $article->id) }}" class="p-2 text-on-surface-variant hover:text-primary transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-sm">edit</span>
                                </a>
                                <form method="POST" action="{{ route('admin.news.destroy', $article->id) }}" onsubmit="return confirm('Delete this article?')" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 text-on-surface-variant hover:text-red-600 transition-colors" title="Delete">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-on-surface-variant text-sm">No news articles yet. <a href="{{ route('admin.news.create') }}" class="text-primary font-semibold hover:underline">Create one</a>.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">
        {{ $news->links() }}
    </div>
</div>
@endsection