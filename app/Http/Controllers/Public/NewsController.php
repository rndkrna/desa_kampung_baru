<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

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

    /**
     * Gambar Open Graph ringan (JPEG < 300 KB) khusus preview WhatsApp/Facebook/Telegram.
     */
    public function ogImage(string $slug): Response
    {
        $news = News::where('slug', $slug)->published()->firstOrFail();

        $sourcePath = null;
        if ($news->foto_utama && Storage::disk('public')->exists($news->foto_utama)) {
            $sourcePath = Storage::disk('public')->path($news->foto_utama);
        } elseif (file_exists(public_path('images/default-news.jpg'))) {
            $sourcePath = public_path('images/default-news.jpg');
        }

        if (!$sourcePath || !is_file($sourcePath)) {
            abort(404);
        }

        if (!extension_loaded('gd')) {
            return response()->file($sourcePath, [
                'Cache-Control' => 'public, max-age=604800',
            ]);
        }

        $cacheDir = storage_path('app/public/news-og');
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }

        $cacheKey = md5($news->id . '|' . ($news->foto_utama ?? 'default') . '|' . ($news->updated_at?->timestamp ?? 0));
        $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . $cacheKey . '.jpg';

        if (!is_file($cacheFile)) {
            $raw = @file_get_contents($sourcePath);
            $src = $raw !== false ? @imagecreatefromstring($raw) : false;

            if (!$src) {
                return response()->file($sourcePath, [
                    'Cache-Control' => 'public, max-age=604800',
                ]);
            }

            $srcW = imagesx($src);
            $srcH = imagesy($src);
            $maxW = 1200;
            $maxH = 630;
            $scale = min($maxW / max(1, $srcW), $maxH / max(1, $srcH), 1);
            $dstW = max(1, (int) round($srcW * $scale));
            $dstH = max(1, (int) round($srcH * $scale));

            $dst = imagecreatetruecolor($dstW, $dstH);
            $white = imagecolorallocate($dst, 255, 255, 255);
            imagefill($dst, 0, 0, $white);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

            @imagejpeg($dst, $cacheFile, 78);

            // Pastikan ukuran file tetap ramah batas preview WhatsApp (< 250 KB)
            if (is_file($cacheFile) && filesize($cacheFile) > 250 * 1024) {
                @imagejpeg($dst, $cacheFile, 58);
            }

            imagedestroy($dst);
            imagedestroy($src);
        }

        if (!is_file($cacheFile)) {
            return response()->file($sourcePath, [
                'Cache-Control' => 'public, max-age=604800',
            ]);
        }

        return response()->file($cacheFile, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
