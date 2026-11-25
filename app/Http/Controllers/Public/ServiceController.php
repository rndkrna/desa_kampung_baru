<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Service;
use App\Models\ServiceRequest;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Katalog Layanan Surat & Dokumen Administrasi
     */
    public function index(): View
    {
        return $this->manual();
    }

    /**
     * 1. Halaman Layanan Manual (Katalog SOP, Persyaratan, Prosedur Tatap Muka & Formulir)
     */
    public function manual(): View
    {
        $services = Service::active()->orderBy('nama_layanan', 'asc')->get();
        return view('public.service.manual', compact('services'));
    }

    /**
     * 2. Halaman Layanan Penduduk Tidak Tetap
     * (Pendaftaran/Lapor Diri Penduduk Non-Permanen / Pekerja Musiman / Kontrakan)
     */
    public function pendudukTidakTetap(): View
    {
        return view('public.service.penduduk-tidak-tetap');
    }

    /**
     * Simpan Formulir Lapor Diri Penduduk Tidak Tetap
     */
    public function storePendudukTidakTetap(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pemohon'       => 'required|string|max:150',
            'nik'                => 'required|string|digits:16',
            'nomor_kk'           => 'nullable|string|digits:16',
            'kontak'             => 'required|string|max:20',
            'alamat_asal'        => 'required|string|max:300',
            'alamat_domisili'    => 'required|string|max:300',
            'pekerjaan'          => 'required|string|max:100',
            'keperluan'          => 'required|string|max:500',
            'tanggal_mulai'      => 'required|date',
            'estimasi_tinggal'   => 'required|string|max:50',
            'foto_ktp'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'nama_pemohon.required' => 'Nama lengkap wajib diisi sesuai KTP.',
            'nik.required'          => 'Nomor Induk Kependudukan (NIK) wajib 16 digit.',
            'nik.digits'            => 'NIK harus berupa 16 digit angka.',
            'kontak.required'       => 'Nomor telepon/WhatsApp aktif wajib diisi.',
            'alamat_asal.required'  => 'Alamat KTP asal wajib diisi.',
            'alamat_domisili.required' => 'Alamat tinggal/domisili di Desa Kampung Baru wajib diisi.',
            'keperluan.required'    => 'Keperluan tinggal sementara wajib diisi.',
        ]);

        // Cari atau buat jenis layanan "Surat Keterangan Penduduk Tidak Tetap"
        $service = Service::firstOrCreate(
            ['slug' => 'surat-keterangan-penduduk-tidak-tetap'],
            [
                'nama_layanan' => 'Surat Keterangan Penduduk Tidak Tetap',
                'deskripsi'    => 'Pelaporan dan pendaftaran bagi warga luar yang tinggal sementara / non-permanen di Desa Kampung Baru.',
                'persyaratan'  => "1. Fotokopi KTP Asal\n2. Fotokopi Kartu Keluarga\n3. Surat Pengantar RT/RW Setempat",
                'biaya'        => 'Gratis',
                'is_active'    => true,
                'is_online'    => true,
            ]
        );

        $nomorTiket = 'PTT-' . date('Ym') . '-' . strtoupper(Str::random(4));

        $keperluanDetail = "Lapor Penduduk Tidak Tetap\n" .
            "Alamat KTP Asal: {$validated['alamat_asal']}\n" .
            "Alamat Domisili Desa: {$validated['alamat_domisili']}\n" .
            "Pekerjaan: {$validated['pekerjaan']}\n" .
            "Mulai Tinggal: {$validated['tanggal_mulai']} (Estimasi: {$validated['estimasi_tinggal']})\n" .
            "Keterangan Tambahan: {$validated['keperluan']}";

        $serviceRequest = ServiceRequest::create([
            'nomor_tiket'   => $nomorTiket,
            'service_id'    => $service->id,
            'nama_pemohon'  => $validated['nama_pemohon'],
            'nik'           => $validated['nik'],
            'nomor_kk'      => $validated['nomor_kk'] ?? null,
            'kontak'        => $validated['kontak'],
            'alamat'        => $validated['alamat_domisili'],
            'keperluan'     => $keperluanDetail,
            'status'        => 'diajukan',
        ]);

        // Simpan lampiran KTP jika ada
        if ($request->hasFile('foto_ktp')) {
            $path = $request->file('foto_ktp')->store('private_documents', 'private');
            $serviceRequest->files()->create([
                'nama_file' => 'KTP-' . $validated['nama_pemohon'],
                'path'      => $path,
                'tipe'      => $request->file('foto_ktp')->getClientMimeType(),
                'ukuran'    => $request->file('foto_ktp')->getSize(),
            ]);
        }

        AuditLog::record(
            aksi: 'create',
            model: $serviceRequest,
            deskripsi: "Pengajuan lapor penduduk tidak tetap ({$nomorTiket}) oleh {$validated['nama_pemohon']}"
        );

        return redirect()->route('services.rekap', ['tiket' => $nomorTiket])
            ->with('success', "Laporan berhasil dikirim! Simpan Nomor Tiket Anda: {$nomorTiket}");
    }

    /**
     * 3. Halaman Rekap Layanan (Transparansi Pelayanan & Cek Tiket)
     */
    public function rekap(Request $request): View
    {
        // Statistik agregat pelayanan
        $totalDiterima  = ServiceRequest::count();
        $totalDiproses  = ServiceRequest::whereIn('status', ['diajukan', 'verifikasi', 'diproses'])->count();
        $totalSelesai   = ServiceRequest::where('status', 'selesai')->count();
        $totalPerbaikan = ServiceRequest::whereIn('status', ['perlu_perbaikan', 'ditolak'])->count();

        // Rekap per jenis layanan
        $servicesBreakdown = Service::withCount('requests')
            ->orderBy('requests_count', 'desc')
            ->take(6)
            ->get();

        // Rekap bulanan 6 bulan terakhir
        $monthlyLabels = [];
        $monthlyCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $month->translatedFormat('M Y');
            $monthlyCounts[] = ServiceRequest::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        // Cek status tiket jika query 'tiket' ada
        $searchedRequest = null;
        $searched = false;
        if ($request->filled('tiket')) {
            $searched = true;
            $searchedRequest = ServiceRequest::where('nomor_tiket', trim($request->tiket))
                ->with(['service', 'files'])
                ->first();
        }

        return view('public.service.rekap', compact(
            'totalDiterima',
            'totalDiproses',
            'totalSelesai',
            'totalPerbaikan',
            'servicesBreakdown',
            'monthlyLabels',
            'monthlyCounts',
            'searchedRequest',
            'searched'
        ));
    }

    /**
     * Detail Persyaratan Layanan
     */
    public function show(string $slug): View
    {
        $service = Service::where('slug', $slug)->active()->firstOrFail();
        return view('public.service.show', compact('service'));
    }

    /**
     * Cek Progres / Status Pengajuan Surat via Nomor Tiket
     */
    public function checkStatus(Request $request): View
    {
        return $this->rekap($request);
    }
}
