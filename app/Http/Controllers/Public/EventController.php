<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Halaman Agenda & Kegiatan Desa
     */
    public function index(): View
    {
        $upcomingEvents = Event::upcoming()->paginate(6, ['*'], 'upcoming_page');
        $pastEvents = Event::published()
            ->where('tanggal_mulai', '<', now()->toDateString())
            ->orderBy('tanggal_mulai', 'desc')
            ->take(6)
            ->get();

        return view('public.events.index', compact('upcomingEvents', 'pastEvents'));
    }
}
