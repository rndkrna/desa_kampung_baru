<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Event;
use App\Models\MarketListing;
use App\Models\News;
use App\Models\ServiceRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Halaman Utama Dashboard Admin
     */
    public function index(): View
    {
        // 1. Kartu Ringkasan
        $stats = [
            'total_berita'      => News::count(),
            'berita_published'  => News::published()->count(),
            'agenda_mendatang'  => Event::upcoming()->count(),
            'aspirasi_baru'     => Aspiration::where('status', 'baru')->count(),
            'layanan_pending'   => ServiceRequest::where('status', 'diajukan')->count(),
            'total_lapak'       => MarketListing::count(),
            'total_views'       => News::sum('views'),
        ];

        // 2. Data Terbaru
        $recentAspirations = Aspiration::orderBy('created_at', 'desc')->take(5)->get();
        $recentServiceRequests = ServiceRequest::with('service')->orderBy('created_at', 'desc')->take(5)->get();

        // 3. Tren 6 Bulan Terakhir (Placeholder Dataset Siap Pakai)
        $months = [];
        $aspirationCounts = [];
        $serviceCounts = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthKey = $date->translatedFormat('M Y');
            $months[] = $monthKey;

            // Hitung data aktual
            $aspirationCounts[] = Aspiration::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $serviceCounts[] = ServiceRequest::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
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
