<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = News::published()
                    ->with('user')
                    ->orderBy('published_at', 'desc')
                    ->paginate(12);

        // Group per kategori untuk filter
        $categories = News::published()->get()->groupBy('category')->keys();

        return view('member.news.index', compact('news', 'categories'));
    }

    public function show(News $news): View
    {
        abort_if(! $news->is_published, 404);

        // Berita terkait (kategori sama, bukan yang sedang dibaca)
        $related = News::published()
                       ->with('user')
                       ->where('id', '!=', $news->id)
                       ->where('category', $news->category)
                       ->take(3)
                       ->get();

        return view('member.news.show', compact('news', 'related'));
    }
}