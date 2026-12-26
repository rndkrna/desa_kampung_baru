<?php

namespace App\Http\Controllers\Public;

use App\Helpers\FileUploadValidator;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Service;
use App\Models\ServiceRequest;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;

class ServiceController extends Controller
{
    /**
     * Katalog Layanan Surat & Dokumen Administrasi
     */
    public function index(): View
    {
        $services = Service::active()->orderBy('nama_layanan', 'asc')->get();
        return view('public.service.index', compact('services'));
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
            'nama_pemohon'     => 'required|string|max:150',
            'nik'              => 'required|string|digits:16',
            'nomor_kk'         => 'nullable|string|digits:16',
            'kontak'           => 'required|string|max:20',
            'alamat_asal'      => 'required|string|max:300',
            'alamat_domisili'  => 'required|string|max:300',
            'pekerjaan'        => 'required|string|max:100',
            'keperluan'        => 'required|string|max:500',
            'tanggal_mulai'    => 'required|date',
            'estimasi_tinggal' => 'required|string|max:50',
            'foto_ktp'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ], [
            'nama_pemohon.required'    => 'Nama lengkap wajib diisi sesuai KTP.',
            'nik.required'             => 'Nomor Induk Kependudukan (NIK) wajib 16 digit.',
            'nik.digits'               => 'NIK harus berupa 16 digit angka.',
            'nomor_kk.digits'          => 'Nomor KK harus berupa 16 digit angka.',
            'kontak.required'          => 'Nomor telepon/WhatsApp aktif wajib diisi.',
            'alamat_asal.required'     => 'Alamat KTP asal wajib diisi.',
            'alamat_domisili.required' => 'Alamat tinggal/domisili di Desa Kampung Baru wajib diisi.',
            'keperluan.required'       => 'Keperluan tinggal sementara wajib diisi.',
        ]);

        if ($request->hasFile('foto_ktp')) {
            try {
                FileUploadValidator::validate(
                    $request->file('foto_ktp'),
                    ['application/pdf', 'image/jpeg', 'image/png'],
                    10240
                );
            } catch (InvalidArgumentException $e) {
                throw ValidationException::withMessages(['foto_ktp' => $e->getMessage()]);
            }
        }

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

        $nomorTiket = $this->generateUniqueTicket('PTT');

        $keperluanDetail = "Lapor Penduduk Tidak Tetap\n" .
            "Alamat KTP Asal: {$validated['alamat_asal']}\n" .
            "Alamat Domisili Desa: {$validated['alamat_domisili']}\n" .
            "Pekerjaan: {$validated['pekerjaan']}\n" .
            "Mulai Tinggal: {$validated['tanggal_mulai']} (Estimasi: {$validated['estimasi_tinggal']})\n" .
            "Keterangan Tambahan: {$validated['keperluan']}";

        $serviceRequest = ServiceRequest::create([
            'nomor_tiket'  => $nomorTiket,
            'service_id'   => $service->id,
            'nama_pemohon' => $validated['nama_pemohon'],
            'nik'          => $validated['nik'],
            'nomor_kk'     => $validated['nomor_kk'] ?? null,
            'kontak'       => $validated['kontak'],
            'alamat'       => $validated['alamat_domisili'],
            'keperluan'    => $keperluanDetail,
            'status'       => 'diajukan',
        ]);

        if ($request->hasFile('foto_ktp')) {
            $file = $request->file('foto_ktp');
            $path = FileUploadValidator::storePrivate($file, 'private_documents');
            $serviceRequest->files()->create([
                'nama_asli'   => $file->getClientOriginalName(),
                'path_privat' => $path,
                'mime_type'   => $file->getClientMimeType(),
                'ukuran_byte' => $file->getSize(),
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
        $agg = ServiceRequest::selectRaw(
            'COUNT(*) as total, ' .
            'SUM(CASE WHEN status IN (?, ?, ?) THEN 1 ELSE 0 END) as diproses, ' .
            'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as selesai, ' .
            'SUM(CASE WHEN status IN (?, ?) THEN 1 ELSE 0 END) as perbaikan',
            ['diajukan', 'verifikasi', 'diproses', 'selesai', 'perlu_perbaikan', 'ditolak']
        )->first();

        $totalDiterima  = (int) ($agg->total ?? 0);
        $totalDiproses  = (int) ($agg->diproses ?? 0);
        $totalSelesai   = (int) ($agg->selesai ?? 0);
        $totalPerbaikan = (int) ($agg->perbaikan ?? 0);

        $servicesBreakdown = Service::withCount('requests')
            ->orderBy('requests_count', 'desc')
            ->take(6)
            ->get();

        $startDate = Carbon::now()->subMonths(5)->startOfMonth();
        $grouped = ServiceRequest::where('created_at', '>=', $startDate)
            ->get(['created_at'])
            ->groupBy(fn ($item) => Carbon::parse($item->created_at)->format('Y-m'))
            ->map->count();

        $monthlyLabels = [];
        $monthlyCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $ym = $month->format('Y-m');
            $monthlyLabels[] = $month->translatedFormat('M Y');
            $monthlyCounts[] = (int) ($grouped[$ym] ?? 0);
        }

        $searchedRequest = null;
        $searched = false;
        if ($request->filled('tiket')) {
            $searched = true;
            $searchedRequest = ServiceRequest::where('nomor_tiket', trim($request->tiket))
                ->with(['service'])
                ->first();
        }

        $recentRequests = ServiceRequest::with(['service'])
            ->latest()
            ->paginate(15);

        return view('public.service.rekap', compact(
            'totalDiterima',
            'totalDiproses',
            'totalSelesai',
            'totalPerbaikan',
            'servicesBreakdown',
            'monthlyLabels',
            'monthlyCounts',
            'searchedRequest',
            'searched',
            'recentRequests'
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
     * Simpan Pengajuan Layanan Online dari Halaman Detail Layanan
     */
    public function submit(Request $request, string $slug): RedirectResponse
    {
        $service = Service::where('slug', $slug)->active()->firstOrFail();
        abort_unless($service->is_online, 403, 'Layanan ini hanya dilayani secara tatap muka di Kantor Desa.');

        $validated = $request->validate([
            'nama_pemohon' => 'required|string|max:150',
            'nik'          => 'required|string|digits:16',
            'nomor_kk'     => 'nullable|string|digits:16',
            'kontak'       => 'required|string|max:20',
            'alamat'       => 'nullable|string|max:300',
            'keperluan'    => 'required|string|max:1000',
            'extra'        => 'nullable|array',
            'extra.*'      => 'nullable|string|max:255',
            'files'        => 'nullable|array|max:5',
            'files.*'      => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'nama_pemohon.required' => 'Nama lengkap wajib diisi.',
            'nik.required'          => 'NIK wajib diisi (16 digit).',
            'nik.digits'            => 'NIK harus terdiri dari 16 digit angka.',
            'kontak.required'       => 'Nomor WhatsApp/telepon wajib diisi.',
            'keperluan.required'    => 'Keterangan keperluan wajib diisi.',
            'files.max'             => 'Maksimal 5 berkas lampiran.',
            'files.*.mimes'         => 'Format berkas harus PDF, JPG, atau PNG.',
            'files.*.max'           => 'Ukuran berkas maksimal 10 MB.',
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                try {
                    FileUploadValidator::validate(
                        $file,
                        ['application/pdf', 'image/jpeg', 'image/png'],
                        10240
                    );
                } catch (InvalidArgumentException $e) {
                    throw ValidationException::withMessages(['files' => $e->getMessage()]);
                }
            }
        }

        $nomorTiket = $this->generateUniqueTicket('TIKET');

        $keperluanFinal = $validated['keperluan'];
        if (! empty($validated['extra'])) {
            $extraLines = [];
            foreach ($validated['extra'] as $label => $val) {
                if (filled($val)) {
                    $extraLines[] = "{$label}: {$val}";
                }
            }
            if (! empty($extraLines)) {
                $keperluanFinal = implode("\n", $extraLines) . "\nKeperluan: " . $validated['keperluan'];
            }
        }

        $serviceRequest = ServiceRequest::create([
            'nomor_tiket'  => $nomorTiket,
            'service_id'   => $service->id,
            'nama_pemohon' => $validated['nama_pemohon'],
            'nik'          => $validated['nik'],
            'nomor_kk'     => $validated['nomor_kk'] ?? null,
            'kontak'       => $validated['kontak'],
            'alamat'       => $validated['alamat'] ?? null,
            'keperluan'    => $keperluanFinal,
            'status'       => 'diajukan',
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = FileUploadValidator::storePrivate($file, 'private_documents');
                $serviceRequest->files()->create([
                    'nama_asli'   => $file->getClientOriginalName(),
                    'path_privat' => $path,
                    'mime_type'   => $file->getClientMimeType(),
                    'ukuran_byte' => $file->getSize(),
                ]);
            }
        }

        AuditLog::record(
            aksi: 'create',
            model: $serviceRequest,
            deskripsi: "Pengajuan layanan {$service->nama_layanan} ({$nomorTiket}) oleh {$validated['nama_pemohon']}"
        );

        return redirect()->route('services.show', $service->slug)
            ->with('submission_success', true)
            ->with('ticket_number', $nomorTiket)
            ->with('success', "Permohonan berhasil dikirim! Nomor Tiket Anda: {$nomorTiket}");
    }

    /**
     * Cek Progres / Status Pengajuan Surat via Nomor Tiket
     */
    public function checkStatus(Request $request): View
    {
        return $this->rekap($request);
    }

    private function generateUniqueTicket(string $prefix): string
    {
        $ym = date('Ym');
        do {
            $candidate = "{$prefix}-{$ym}-" . strtoupper(Str::random(4));
        } while (ServiceRequest::where('nomor_tiket', $candidate)->exists());

        return $candidate;
    }
}
