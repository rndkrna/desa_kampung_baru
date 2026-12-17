<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Event;
use App\Models\MarketListing;
use App\Models\News;
use App\Models\ServiceRequest;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Halaman Utama Dashboard Admin
     */
    public function index(): View
    {
        $newsAggregate = News::selectRaw('COUNT(*) as total, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as published, COALESCE(SUM(views), 0) as views', ['published'])->first();

        $stats = [
            'total_berita'     => (int) ($newsAggregate->total ?? 0),
            'berita_published' => (int) ($newsAggregate->published ?? 0),
            'agenda_mendatang' => Event::upcoming()->count(),
            'aspirasi_baru'    => Aspiration::where('status', 'baru')->count(),
            'layanan_pending'  => ServiceRequest::where('status', 'diajukan')->count(),
            'total_lapak'      => MarketListing::count(),
            'total_views'      => (int) ($newsAggregate->views ?? 0),
        ];

        $recentAspirations = Aspiration::orderBy('created_at', 'desc')->take(5)->get();
        $recentServiceRequests = ServiceRequest::with('service')->orderBy('created_at', 'desc')->take(5)->get();

        // Tren 6 bulan terakhir dengan 2 query (bukan 12 query di dalam loop)
        $startDate = now()->subMonths(5)->startOfMonth();
        $aspirationRows = Aspiration::where('created_at', '>=', $startDate)
            ->get(['created_at'])
            ->groupBy(fn ($item) => Carbon::parse($item->created_at)->format('Y-m'))
            ->map->count();

        $serviceRows = ServiceRequest::where('created_at', '>=', $startDate)
            ->get(['created_at'])
            ->groupBy(fn ($item) => Carbon::parse($item->created_at)->format('Y-m'))
            ->map->count();

        $months = [];
        $aspirationCounts = [];
        $serviceCounts = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $ym = $date->format('Y-m');
            $months[] = $date->translatedFormat('M Y');
            $aspirationCounts[] = (int) ($aspirationRows[$ym] ?? 0);
            $serviceCounts[] = (int) ($serviceRows[$ym] ?? 0);
        }

        $chartTrends = [
            'labels'      => $months,
            'aspirations' => $aspirationCounts,
            'services'    => $serviceCounts,
        ];

        return view('admin.dashboard', compact(
            'stats',
            'recentAspirations',
            'recentServiceRequests',
            'chartTrends'
        ));
    }
}
