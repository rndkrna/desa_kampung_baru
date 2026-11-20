<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PopulationStatistic;
use Illuminate\View\View;

class StatisticController extends Controller
{
    /**
     * Halaman Data & Statistik Kependudukan Agregat
     */
    public function index(): View
    {
        $statistics = PopulationStatistic::latestRecord()->first();

        // Data JSON siap untuk Chart.js di Blade
        $chartGender = [
            'labels' => ['Laki-laki', 'Perempuan'],
            'data'   => [
                $statistics?->laki_laki ?? 2470,
                $statistics?->perempuan ?? 2380,
            ],
            'colors' => ['#1D4ED8', '#E11D48'],
        ];

        $chartUsia = [
            'labels' => array_column($statistics?->data_usia ?? [], 'label'),
            'data'   => array_column($statistics?->data_usia ?? [], 'jumlah'),
        ];

        $chartPendidikan = [
            'labels' => array_column($statistics?->data_pendidikan ?? [], 'label'),
            'data'   => array_column($statistics?->data_pendidikan ?? [], 'jumlah'),
        ];

        $chartPekerjaan = [
            'labels' => array_column($statistics?->data_pekerjaan ?? [], 'label'),
            'data'   => array_column($statistics?->data_pekerjaan ?? [], 'jumlah'),
        ];

        return view('public.statistic.index', compact(
            'statistics',
            'chartGender',
            'chartUsia',
            'chartPendidikan',
            'chartPekerjaan'
        ));
    }
}
