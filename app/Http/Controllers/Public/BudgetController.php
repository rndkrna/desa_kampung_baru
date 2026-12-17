<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BudgetReport;
use App\Models\VillageProfile;
use Illuminate\View\View;

class BudgetController extends Controller
{
    /**
     * Halaman Transparansi Anggaran Desa (APBDes)
     */
    public function index(): View
    {
        $profile = VillageProfile::current();
        $latestBudget = BudgetReport::published()->first();
        $budgetReports = BudgetReport::published()->get();

        return view('public.budget.index', compact('profile', 'latestBudget', 'budgetReports'));
    }

    /**
     * Rincian APBDes per Tahun Anggaran
     */
    public function show(int $tahun): View
    {
        $profile = VillageProfile::current();
        $budget = BudgetReport::where('tahun_anggaran', $tahun)->published()->firstOrFail();
        return view('public.budget.show', compact('profile', 'budget'));
    }
}
