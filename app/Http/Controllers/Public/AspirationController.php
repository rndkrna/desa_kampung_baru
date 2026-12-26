<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AspirationController extends Controller
{
    /**
     * Halaman Kirim Aspirasi & Pengaduan Warga
     */
    public function index(): View
    {
        $recentResponses = Aspiration::publishedResponse()
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('public.aspiration.index', compact('recentResponses'));
    }

    /**
     * Simpan Pengiriman Aspirasi Warga Baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'       => 'nullable|string|max:150',
            'kontak'     => 'nullable|string|max:50',
            'kategori'   => 'required|string|in:Infrastruktur,Pelayanan,Kesehatan,Pendidikan,Ekonomi,Sosial,Lainnya',
            'judul'      => 'required|string|min:10|max:200',
            'isi'        => 'required|string|min:20',
            'is_anonim'  => 'nullable|boolean',
            'lampiran'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ], [
            'kategori.required' => 'Silakan pilih kategori aspirasi.',
            'judul.required'    => 'Judul aspirasi wajib diisi minimal 10 karakter.',
            'judul.min'         => 'Judul aspirasi minimal 10 karakter.',
            'isi.required'      => 'Isi pesan aspirasi wajib diisi.',
            'isi.min'           => 'Isi pesan aspirasi minimal 20 karakter agar jelas bagi petugas.',
            'lampiran.max'      => 'Ukuran berkas lampiran maksimal 10MB.',
            'lampiran.mimes'    => 'Lampiran hanya boleh berupa foto (JPG, PNG) atau dokumen PDF.',
        ]);

        $pathLampiran = null;
        if ($request->hasFile('lampiran')) {
            $pathLampiran = $request->file('lampiran')->store('aspirations', 'public');
        }

        $nomorReferensi = Aspiration::generateReferenceNumber();

        Aspiration::create([
            'nomor_referensi' => $nomorReferensi,
            'nama'            => $validated['nama'] ?? null,
            'kontak'          => $validated['kontak'] ?? null,
            'kategori'        => $validated['kategori'],
            'judul'           => $validated['judul'],
            'isi'             => $validated['isi'],
            'path_lampiran'   => $pathLampiran,
            'is_anonim'       => $request->boolean('is_anonim'),
            'ip_address'      => $request->ip(),
            'status'          => 'baru',
        ]);

        return redirect()->route('aspirations.check', ['ref' => $nomorReferensi])
            ->with('success', "Aspirasi Anda berhasil dikirim! Simpan Nomor Referensi: {$nomorReferensi}");
    }

    /**
     * Cek Tindak Lanjut / Respon Aspirasi Warga via Nomor Referensi
     */
    public function check(Request $request): View
    {
        $aspiration = null;
        $searched = false;

        if ($request->filled('ref')) {
            $searched = true;
            $aspiration = Aspiration::where('nomor_referensi', trim($request->ref))->first();
        }

        return view('public.aspiration.check', compact('aspiration', 'searched'));
    }
}
