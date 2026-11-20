<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MarketListingController extends Controller
{
    public function index()
    {
        $listings = MarketListing::latest()->paginate(15);
        return view('admin.market-listings.index', compact('listings'));
    }

    public function create()
    {
        return view('admin.market-listings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha'   => 'required|string|max:255',
            'slug'         => 'nullable|string|max:190|unique:market_listings,slug',
            'pemilik'      => 'nullable|string|max:255',
            'deskripsi'    => 'nullable|string',
            'kategori'     => 'nullable|string|max:100',
            'kontak'       => 'nullable|string|max:255',
            'alamat'       => 'nullable|string|max:500',
            'foto'         => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        $validated['slug']         = $validated['slug'] ?? Str::slug($validated['nama_usaha']);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('market-listings', 'public');
        }

        MarketListing::create($validated);

        return redirect()->route('admin.market-listings.index')
            ->with('success', 'Lapak UMKM berhasil ditambahkan.');
    }

    public function edit(MarketListing $marketListing)
    {
        return view('admin.market-listings.edit', compact('marketListing'));
    }

    public function update(Request $request, MarketListing $marketListing)
    {
        $validated = $request->validate([
            'nama_usaha'   => 'required|string|max:255',
            'slug'         => 'nullable|string|max:190|unique:market_listings,slug,' . $marketListing->id,
            'pemilik'      => 'nullable|string|max:255',
            'deskripsi'    => 'nullable|string',
            'kategori'     => 'nullable|string|max:100',
            'kontak'       => 'nullable|string|max:255',
            'alamat'       => 'nullable|string|max:500',
            'foto'         => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        $validated['slug']         = $validated['slug'] ?? Str::slug($validated['nama_usaha']);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto')) {
            if ($marketListing->foto) {
                Storage::disk('public')->delete($marketListing->foto);
            }
            $validated['foto'] = $request->file('foto')->store('market-listings', 'public');
        }

        $marketListing->update($validated);

        return redirect()->route('admin.market-listings.index')
            ->with('success', 'Lapak UMKM berhasil diperbarui.');
    }

    public function destroy(MarketListing $marketListing)
    {
        if ($marketListing->foto) {
            Storage::disk('public')->delete($marketListing->foto);
        }
        $marketListing->delete();

        return redirect()->route('admin.market-listings.index')
            ->with('success', 'Lapak UMKM berhasil dihapus.');
    }

    public function togglePublish(MarketListing $marketListing)
    {
        $marketListing->update(['is_published' => !$marketListing->is_published]);
        return back()->with('success', 'Status publikasi diperbarui.');
    }
}
