<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Daftar Berita & Kabar Desa (dengan filter kategori & pencarian)
     */
    public function index(Request $request): View
    {
        $categories = NewsCategory::withCount(['news' => function ($query) {
            $query->published();
        }])->get();

        $query = News::published()->latestPublished()->with(['category', 'author']);

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        // Pencarian kata kunci
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                  ->orWhere('ringkasan', 'like', "%{$keyword}%")
                  ->orWhere('isi', 'like', "%{$keyword}%");
            });
        }

        $newsList = $query->paginate(9)->withQueryString();
        $featuredNews = News::published()->latestPublished()->first();

        return view('public.news.index', compact('newsList', 'categories', 'featuredNews'));
    }

    /**
     * Detail Berita & Artikel
     */
    public function show(string $slug): View
    {
        $news = News::where('slug', $slug)->published()->firstOrFail();

        // Increment counter pembaca (views)
        $news->increment('views');

        // Berita terkait dalam kategori yang sama
        $relatedNews = News::published()
            ->where('news_category_id', $news->news_category_id)
            ->where('id', '!=', $news->id)
            ->latestPublished()
            ->take(3)
            ->get();

        // Berita populer
        $popularNews = News::published()
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        $categories = NewsCategory::withCount(['news' => function ($query) {
            $query->published();
        }])->get();

        return view('public.news.show', compact('news', 'relatedNews', 'popularNews', 'categories'));
    }
}
