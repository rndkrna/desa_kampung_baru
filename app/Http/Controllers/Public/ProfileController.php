<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Official;
use App\Models\VillageProfile;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Halaman Profil Desa: Sejarah, Visi & Misi, Geografis, Potensi
     */
    public function index(): View
    {
        $profile = VillageProfile::current();
        return view('public.profile.index', compact('profile'));
    }

    /**
     * Halaman Struktur Pemerintahan & Lembaga Desa
     */
    public function officials(): View
    {
        $profile = VillageProfile::current();
        $perangkat = Official::active()->byKategori('perangkat')->ordered()->get();
        $dusun = Official::active()->byKategori('rtrw')->ordered()->get();
        $bpd = Official::active()->byKategori('bpd')->ordered()->get();
        $lpm = Official::active()->byKategori('lpm')->ordered()->get();
        $pkk = Official::active()->byKategori('pkk')->ordered()->get();

        return view('public.profile.officials', compact('profile', 'perangkat', 'dusun', 'bpd', 'lpm', 'pkk'));
    }
}
