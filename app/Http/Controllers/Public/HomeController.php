<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BudgetReport;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\MarketListing;
use App\Models\News;
use App\Models\Official;
use App\Models\PopulationStatistic;
use App\Models\Service;
use App\Models\VillageFacility;
use App\Models\VillageProfile;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $profile = VillageProfile::current();
        $statistics = PopulationStatistic::latestRecord()->first();
        $newsList = News::published()->latestPublished()->take(6)->get();
        $events = Event::upcoming()->take(4)->get();
        if ($events->isEmpty()) {
            $events = Event::published()->latest('tanggal_mulai')->take(4)->get();
        }
        $budget = BudgetReport::published()->first();
        $officials = Official::active()->ordered()->take(8)->get();
        $services = Service::active()->take(6)->get();
        $facilities = VillageFacility::active()->get();
        $markets = MarketListing::published()->take(8)->get();
        $galleries = Gallery::published()->with('items')->take(8)->get();

        return view('public.home', compact(
            'profile',
            'statistics',
            'newsList',
            'events',
            'budget',
            'officials',
            'services',
            'facilities',
            'markets',
            'galleries'
        ));
    }
}
