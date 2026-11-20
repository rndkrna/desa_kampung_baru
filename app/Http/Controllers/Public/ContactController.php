<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VillageFacility;
use App\Models\VillageProfile;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Halaman Kontak & Lokasi Kantor Desa
     */
    public function index(): View
    {
        $profile = VillageProfile::current();
        $facilities = VillageFacility::active()->get();

        return view('public.contact.index', compact('profile', 'facilities'));
    }
}
