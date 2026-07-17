<?php

namespace App\Http\Controllers;

use App\News;

class NewsController extends Controller
{
    public function index()
    {
        $featured = News::published()->featured()->latest('published_at')->first();
        $news = News::published()
            ->when($featured, fn($q) => $q->where('id', '!=', $featured->id))
            ->latest('published_at')
            ->paginate(9);

        return view('frontend.news', compact('featured', 'news'));
    }

    public function show($slug)
    {
        $article = News::published()->where('slug', $slug)->firstOrFail();
        $latest = News::published()->where('id', '!=', $article->id)->latest('published_at')->take(3)->get();

        return view('frontend.news-single', compact('article', 'latest'));
    }
}
