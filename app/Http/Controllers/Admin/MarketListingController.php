<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MarketListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MarketListingController extends Controller
{
    public function index(): View
    {
        $listings = MarketListing::latest()->paginate(15);
        return view('admin.market-listings.index', compact('listings'));
    }

    public function create(): View
    {
        return view('admin.market-listings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_usaha'       => 'required|string|max:255',
            'nama_pemilik'     => 'required|string|max:150',
            'kategori'         => 'required|string|max:100',
            'deskripsi'        => 'nullable|string',
            'info_produk'      => 'nullable|string',
            'harga_info'       => 'nullable|string|max:100',
            'kontak_wa'        => 'required|string|max:30',
            'alamat'           => 'nullable|string|max:500',
            'jam_buka'         => 'nullable|string|max:100',
            'foto'             => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10240',
            'foto_usaha'       => 'nullable|array|max:10',
            'foto_usaha.*'     => 'image|mimes:jpeg,jpg,png,webp|max:10240',
            'foto_produk'      => 'nullable|array|max:10',
            'foto_produk.*'    => 'image|mimes:jpeg,jpg,png,webp|max:10240',
            'is_published'     => 'nullable|boolean',
            'moderasi_catatan' => 'nullable|string|max:500',
        ], [
            'nama_usaha.required'   => 'Nama usaha/produk wajib diisi.',
            'nama_pemilik.required' => 'Nama pemilik usaha wajib diisi.',
            'kategori.required'     => 'Kategori usaha wajib diisi.',
            'kontak_wa.required'    => 'Nomor WhatsApp/kontak wajib diisi.',
            'foto.mimes'            => 'Format foto sampul harus JPG, PNG, atau WebP.',
            'foto.max'              => 'Ukuran foto sampul maksimal 10MB.',
            'foto_usaha.max'        => 'Maksimal 10 foto usaha sekali unggah.',
            'foto_usaha.*.mimes'    => 'Format foto usaha harus JPG, PNG, atau WebP.',
            'foto_usaha.*.max'      => 'Ukuran masing-masing foto usaha maksimal 10MB.',
            'foto_produk.max'       => 'Maksimal 10 foto produk sekali unggah.',
            'foto_produk.*.mimes'   => 'Format foto produk harus JPG, PNG, atau WebP.',
            'foto_produk.*.max'     => 'Ukuran masing-masing foto produk maksimal 10MB.',
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('market-listings', 'public');
        }

        if ($request->hasFile('foto_usaha')) {
            $usahaPaths = [];
            foreach ($request->file('foto_usaha') as $file) {
                $usahaPaths[] = $file->store('market-listings/usaha', 'public');
            }
            $validated['foto_usaha'] = json_encode($usahaPaths);
        }

        if ($request->hasFile('foto_produk')) {
            $produkPaths = [];
            foreach ($request->file('foto_produk') as $file) {
                $produkPaths[] = $file->store('market-listings/produk', 'public');
            }
            $validated['foto_produk'] = json_encode($produkPaths);
        }

        $listing = MarketListing::create($validated);
        AuditLog::record('create', $listing, "Menambahkan lapak UMKM: {$listing->nama_usaha}");

        return redirect()->route('admin.market-listings.index')
            ->with('success', 'Lapak UMKM berhasil ditambahkan.');
    }

    public function edit(MarketListing $marketListing): View
    {
        return view('admin.market-listings.edit', compact('marketListing'));
    }

    public function update(Request $request, MarketListing $marketListing): RedirectResponse
    {
        $validated = $request->validate([
            'nama_usaha'       => 'required|string|max:255',
            'nama_pemilik'     => 'required|string|max:150',
            'kategori'         => 'required|string|max:100',
            'deskripsi'        => 'nullable|string',
            'harga_info'       => 'nullable|string|max:100',
            'kontak_wa'        => 'required|string|max:30',
            'alamat'           => 'nullable|string|max:500',
            'foto'             => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'is_published'     => 'nullable|boolean',
            'moderasi_catatan' => 'nullable|string|max:500',
        ], [
            'nama_usaha.required'   => 'Nama usaha/produk wajib diisi.',
            'nama_pemilik.required' => 'Nama pemilik usaha wajib diisi.',
            'kategori.required'     => 'Kategori usaha wajib diisi.',
            'kontak_wa.required'    => 'Nomor WhatsApp/kontak wajib diisi.',
            'foto.mimes'            => 'Format foto harus JPG, PNG, atau WebP.',
            'foto.max'              => 'Ukuran foto maksimal 2MB.',
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto')) {
            if ($marketListing->foto && Storage::disk('public')->exists($marketListing->foto)) {
                Storage::disk('public')->delete($marketListing->foto);
            }
            $validated['foto'] = $request->file('foto')->store('market-listings', 'public');
        }

        // Kelola multi foto usaha (hapus yang dicentang & tambah yang baru)
        $existingUsaha = $marketListing->foto_usaha_list;
        $removeUsaha = (array) $request->input('remove_foto_usaha', []);
        if (!empty($removeUsaha)) {
            $existingUsaha = array_values(array_filter($existingUsaha, function ($path) use ($removeUsaha) {
                if (in_array($path, $removeUsaha, true)) {
                    if (Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                    return false;
                }
                return true;
            }));
        }
        if ($request->hasFile('foto_usaha')) {
            foreach ($request->file('foto_usaha') as $file) {
                $existingUsaha[] = $file->store('market-listings/usaha', 'public');
            }
        }
        $validated['foto_usaha'] = !empty($existingUsaha) ? json_encode(array_values($existingUsaha)) : null;

        // Kelola multi foto produk (hapus yang dicentang & tambah yang baru)
        $existingProduk = $marketListing->foto_produk_list;
        $removeProduk = (array) $request->input('remove_foto_produk', []);
        if (!empty($removeProduk)) {
            $existingProduk = array_values(array_filter($existingProduk, function ($path) use ($removeProduk) {
                if (in_array($path, $removeProduk, true)) {
                    if (Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                    return false;
                }
                return true;
            }));
        }
        if ($request->hasFile('foto_produk')) {
            foreach ($request->file('foto_produk') as $file) {
                $existingProduk[] = $file->store('market-listings/produk', 'public');
            }
        }
        $validated['foto_produk'] = !empty($existingProduk) ? json_encode(array_values($existingProduk)) : null;

        $marketListing->update($validated);
        AuditLog::record('update', $marketListing, "Memperbarui lapak UMKM: {$marketListing->nama_usaha}");

        return redirect()->route('admin.market-listings.index')
            ->with('success', 'Lapak UMKM berhasil diperbarui.');
    }

    public function destroy(MarketListing $marketListing): RedirectResponse
    {
        $nama = $marketListing->nama_usaha;
        AuditLog::record('delete', $marketListing, "Menghapus lapak UMKM: {$nama}");
        // Model menggunakan SoftDeletes, sehingga file foto tidak dihapus permanen saat soft delete
        $marketListing->delete();

        return redirect()->route('admin.market-listings.index')
            ->with('success', 'Lapak UMKM berhasil dihapus.');
    }

    public function togglePublish(MarketListing $marketListing): RedirectResponse
    {
        $marketListing->update(['is_published' => !$marketListing->is_published]);
        $status = $marketListing->is_published ? 'dipublikasikan' : 'disembunyikan';
        AuditLog::record('update', $marketListing, "Lapak UMKM '{$marketListing->nama_usaha}' {$status}");

        return back()->with('success', 'Status publikasi diperbarui.');
    }
}
