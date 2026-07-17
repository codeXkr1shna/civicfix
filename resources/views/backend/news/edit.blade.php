@section('title', 'Edit News Article')
@extends('backend.layouts.master')
@section('content')
<div class="p-8 max-w-container-max mx-auto w-full">
    <div class="mb-8">
        <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-1 text-sm text-on-surface-variant hover:text-primary transition-colors mb-4">
            <span class="material-symbols-outlined text-sm">arrow_back</span> Back to News
        </a>
        <h2 class="text-3xl font-bold text-on-background">Edit News Article</h2>
        <p class="text-on-surface-variant mt-1">Update the article details.</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.news.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-outline-variant p-8 shadow-sm">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="text-sm font-medium text-on-surface mb-1.5 block">Title <span class="text-red-500">*</span></label>
                <input name="title" type="text" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" value="{{ old('title', $article->title) }}" required />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium text-on-surface mb-1.5 block">Excerpt</label>
                <textarea name="excerpt" rows="2" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" placeholder="Short summary shown in news cards">{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium text-on-surface mb-1.5 block">Content <span class="text-red-500">*</span></label>
                <textarea name="content" rows="12" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white font-mono" required>{{ old('content', $article->content) }}</textarea>
            </div>
            <div>
                <label class="text-sm font-medium text-on-surface mb-1.5 block">Category</label>
                <input name="category" type="text" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" value="{{ old('category', $article->category) }}" placeholder="e.g. Policy, Sanitation, Water" />
            </div>
            <div>
                <label class="text-sm font-medium text-on-surface mb-1.5 block">Featured Image</label>
                @if($article->image)
                    <div class="mb-2">
                        <img src="{{ asset($article->image) }}" class="h-24 rounded-lg object-cover" />
                    </div>
                @endif
                <input name="image" type="file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="w-full px-4 py-3 border border-outline-variant rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white" />
                <p class="text-xs text-on-surface-variant mt-1">Max 10MB, JPG/PNG/WebP. Leave empty to keep current image.</p>
            </div>
            <div class="flex items-center gap-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input name="is_featured" type="checkbox" value="1" {{ $article->is_featured ? 'checked' : '' }} class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary" />
                    <span class="text-sm font-medium text-on-surface">Featured article</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input name="is_published" type="checkbox" value="1" {{ $article->is_published ? 'checked' : '' }} class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary" />
                    <span class="text-sm font-medium text-on-surface">Published</span>
                </label>
            </div>
        </div>
        <div class="mt-8 flex gap-3">
            <button type="submit" class="px-6 py-3 bg-primary text-white font-semibold rounded-xl hover:bg-primary-container transition-colors shadow-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">save</span> Update Article
            </button>
            <a href="{{ route('admin.news.index') }}" class="px-6 py-3 border border-outline-variant text-secondary font-semibold rounded-xl hover:bg-surface-container transition-colors">Cancel</a>
        </div>
    </form>
</div>
@endsection