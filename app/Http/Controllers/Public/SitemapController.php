<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BudgetReport;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $staticUrls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('profile.index'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('profile.officials'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('news.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('events.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('gallery.index'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => route('statistics.index'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('budget.index'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('market.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('services.manual'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('services.penduduk-tidak-tetap'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('services.rekap'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => route('aspirations.index'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('contact.index'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        $news = News::published()
            ->select(['slug', 'updated_at'])
            ->latest('published_at')
            ->get();

        $galleries = Gallery::published()
            ->select(['slug', 'updated_at'])
            ->latest()
            ->get();

        $budgets = BudgetReport::published()
            ->select(['tahun_anggaran', 'updated_at'])
            ->get();

        $services = Service::active()
            ->select(['slug', 'updated_at'])
            ->get();

        return response()
            ->view('public.sitemap', compact('staticUrls', 'news', 'galleries', 'budgets', 'services'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
