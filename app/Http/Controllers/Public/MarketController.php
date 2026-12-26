<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MarketListing;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketController extends Controller
{
    /**
     * Direktori Lapak & UMKM Warga Desa
     */
    public function index(Request $request): View
    {
        $query = MarketListing::published();

        if ($request->filled('kategori')) {
            $query->byKategori($request->kategori);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_usaha', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%")
                  ->orWhere('nama_pemilik', 'like', "%{$keyword}%");
            });
        }

        $markets = $query->paginate(12)->withQueryString();
        $categories = ['Pertanian', 'Kuliner', 'Kerajinan', 'Jasa', 'Fashion', 'Lainnya'];

        return view('public.market.index', compact('markets', 'categories'));
    }

    /**
     * Halaman Detail UMKM / Lapak Warga
     */
    public function show(int $id): View
    {
        $listing = MarketListing::published()->findOrFail($id);

        $relatedMarkets = MarketListing::published()
            ->where('id', '!=', $listing->id)
            ->when($listing->kategori, function ($q) use ($listing) {
                $q->where('kategori', $listing->kategori);
            })
            ->take(4)
            ->get();

        return view('public.market.show', compact('listing', 'relatedMarkets'));
    }
}
