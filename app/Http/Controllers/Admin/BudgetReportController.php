<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CsvImportHelper;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BudgetReport;
use App\Models\VillageProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BudgetReportController extends Controller
{
    /**
     * Tampilkan Daftar Laporan APBDes
     */
    public function index(): View
    {
        $budgets = BudgetReport::orderBy('tahun_anggaran', 'desc')->paginate(15);
        return view('admin.budget.index', [
            'budgets' => $budgets,
            'reports' => $budgets,
        ]);
    }

    /**
     * Form Tambah Laporan APBDes Baru
     */
    public function create(): View
    {
        return view('admin.budget.create');
    }

    /**
     * Simpan Laporan APBDes Baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_anggaran'    => 'required|integer|min:2010|max:2050|unique:budget_reports,tahun_anggaran',
            'total_pendapatan'  => 'required|numeric|min:0',
            'total_belanja'     => 'required|numeric|min:0',
            'pembiayaan'        => 'nullable|numeric|min:0',
            'realisasi_persen'  => 'nullable|numeric|between:0,100',
            'keterangan'        => 'nullable|string',
            'is_published'      => 'nullable|boolean',
            'file_pdf'          => 'nullable|file|mimes:pdf|max:10240', // 10MB max
        ], [
            'tahun_anggaran.required' => 'Tahun anggaran wajib diisi.',
            'tahun_anggaran.unique'   => 'Laporan APBDes tahun ini sudah ada.',
            'tahun_anggaran.min'      => 'Tahun anggaran tidak valid.',
            'total_pendapatan.required' => 'Total pendapatan wajib diisi.',
            'total_belanja.required'    => 'Total belanja wajib diisi.',
            'file_pdf.mimes'          => 'Berkas dokumen APBDes harus berformat PDF.',
            'file_pdf.max'            => 'Ukuran PDF maksimal 10MB.',
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $validated['pembiayaan'] = $validated['pembiayaan'] ?? 0;
        $validated['realisasi_persen'] = $validated['realisasi_persen'] ?? 0;

        if ($request->hasFile('file_pdf')) {
            $validated['file_pdf'] = $request->file('file_pdf')->store('budget_reports', 'public');
        }

        $report = BudgetReport::create($validated);
        AuditLog::record('create', $report, "Mengunggah laporan APBDes tahun anggaran {$report->tahun_anggaran}");

        return redirect()->route('admin.budget.index')
            ->with('success', "Laporan APBDes TA {$report->tahun_anggaran} berhasil disimpan.");
    }

    /**
     * Form Edit Laporan APBDes
     */
    public function edit(BudgetReport $budget): View
    {
        return view('admin.budget.edit', compact('budget'));
    }

    /**
     * Perbarui Laporan APBDes
     */
    public function update(Request $request, BudgetReport $budget): RedirectResponse
    {
        $validated = $request->validate([
            'total_pendapatan'  => 'required|numeric|min:0',
            'total_belanja'     => 'required|numeric|min:0',
            'pembiayaan'        => 'nullable|numeric|min:0',
            'realisasi_persen'  => 'nullable|numeric|between:0,100',
            'keterangan'        => 'nullable|string',
            'is_published'      => 'nullable|boolean',
            'file_pdf'          => 'nullable|file|mimes:pdf|max:10240',
        ], [
            'total_pendapatan.required' => 'Total pendapatan wajib diisi.',
            'total_belanja.required'    => 'Total belanja wajib diisi.',
            'file_pdf.mimes'          => 'Berkas dokumen APBDes harus berformat PDF.',
            'file_pdf.max'            => 'Ukuran PDF maksimal 10MB.',
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $validated['pembiayaan'] = $validated['pembiayaan'] ?? 0;
        $validated['realisasi_persen'] = $validated['realisasi_persen'] ?? 0;

        if ($request->hasFile('file_pdf')) {
            // Hapus file lama
            if ($budget->file_pdf && Storage::disk('public')->exists($budget->file_pdf)) {
                Storage::disk('public')->delete($budget->file_pdf);
            }
            $validated['file_pdf'] = $request->file('file_pdf')->store('budget_reports', 'public');
        }

        $budget->update($validated);
        AuditLog::record('update', $budget, "Memperbarui laporan APBDes tahun anggaran {$budget->tahun_anggaran}");

        return redirect()->route('admin.budget.index')
            ->with('success', "Laporan APBDes TA {$budget->tahun_anggaran} berhasil diperbarui.");
    }

    /**
     * Hapus Laporan APBDes (dan file PDF-nya)
     */
    public function destroy(BudgetReport $budget): RedirectResponse
    {
        $tahun = $budget->tahun_anggaran;

        if ($budget->file_pdf && Storage::disk('public')->exists($budget->file_pdf)) {
            Storage::disk('public')->delete($budget->file_pdf);
        }

        AuditLog::record('delete', $budget, "Menghapus laporan APBDes tahun anggaran {$tahun}");
        $budget->delete();

        return redirect()->route('admin.budget.index')
            ->with('success', "Laporan APBDes TA {$tahun} berhasil dihapus.");
    }

    /**
     * Unduh Berkas PDF Laporan APBDes
     */
    public function downloadPdf(BudgetReport $budget): StreamedResponse
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        abort_unless(
            $budget->file_pdf && $disk->exists($budget->file_pdf),
            404,
            'Berkas PDF APBDes tidak ditemukan.'
        );

        AuditLog::record('download_file', $budget, "Mengunduh PDF APBDes TA {$budget->tahun_anggaran}");

        return $disk->download(
            $budget->file_pdf,
            "APBDes-{$budget->tahun_anggaran}.pdf"
        );
    }

    /**
     * Quick Action: Toggle Status Publikasi
     */
    public function togglePublish(BudgetReport $budget): RedirectResponse
    {
        $budget->update(['is_published' => ! $budget->is_published]);
        $status = $budget->is_published ? 'dipublikasikan' : 'disembunyikan';
        AuditLog::record('update', $budget, "Status publikasi APBDes TA {$budget->tahun_anggaran} kini {$status}");

        return back()->with('success', "Laporan APBDes TA {$budget->tahun_anggaran} kini {$status} di portal publik.");
    }

    public function exportPdf(): View
    {
        $budgets = BudgetReport::orderBy('tahun_anggaran', 'desc')->get();
        $profile = VillageProfile::current();

        return view('admin.budget.export-pdf', compact('budgets', 'profile'));
    }

    public function exportCsv(): StreamedResponse
    {
        $rows = BudgetReport::orderBy('tahun_anggaran', 'desc')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['tahun_anggaran', 'total_pendapatan', 'total_belanja', 'pembiayaan', 'realisasi_persen', 'keterangan', 'is_published'], ';');

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->tahun_anggaran,
                    $row->total_pendapatan,
                    $row->total_belanja,
                    $row->pembiayaan,
                    $row->realisasi_persen,
                    $row->keterangan,
                    $row->is_published ? 1 : 0,
                ], ';');
            }
            fclose($out);
        }, 'laporan-apbdes-' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ], [
            'csv_file.required' => 'Pilih berkas CSV terlebih dahulu.',
            'csv_file.mimes'    => 'Berkas harus berformat .csv.',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $delimiter = CsvImportHelper::detectDelimiter($path);
        $handle = fopen($path, 'r');
        if (!$handle) {
            return back()->with('error', 'Gagal membaca berkas CSV.');
        }

        $header = fgetcsv($handle, 0, $delimiter);
        if (!$header) {
            fclose($handle);
            return back()->with('error', 'Berkas CSV kosong.');
        }

        $header = CsvImportHelper::normalizeHeaders($header);
        $imported = 0;

        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count($data) < 2) {
                continue;
            }
            $row = array_combine($header, array_pad($data, count($header), null));
            $tahun = (int) CsvImportHelper::getByAliases($row, ['tahun_anggaran', 'tahun', 'ta'], 0);
            if ($tahun < 2010 || $tahun > 2050) {
                continue;
            }

            BudgetReport::updateOrCreate(
                ['tahun_anggaran' => $tahun],
                [
                    'total_pendapatan' => max(0, (float) CsvImportHelper::getByAliases($row, ['total_pendapatan', 'pendapatan'], 0)),
                    'total_belanja'    => max(0, (float) CsvImportHelper::getByAliases($row, ['total_belanja', 'belanja'], 0)),
                    'pembiayaan'       => max(0, (float) CsvImportHelper::getByAliases($row, ['pembiayaan'], 0)),
                    'realisasi_persen' => min(100, max(0, (float) CsvImportHelper::getByAliases($row, ['realisasi_persen', 'realisasi'], 0))),
                    'keterangan'       => trim((string) CsvImportHelper::getByAliases($row, ['keterangan', 'catatan'], '')) ?: null,
                    'is_published'     => filter_var(CsvImportHelper::getByAliases($row, ['is_published', 'publikasi', 'status'], 1), FILTER_VALIDATE_BOOLEAN),
                ]
            );
            $imported++;
        }

        fclose($handle);

        if ($imported === 0) {
            return back()->with('error', 'Tidak ada baris valid yang diimpor. Pastikan kolom: tahun_anggaran, total_pendapatan, total_belanja, pembiayaan, realisasi_persen, keterangan, is_published.');
        }

        AuditLog::record('import', null, "Mengimpor {$imported} baris laporan APBDes via CSV");

        return redirect()->route('admin.budget.index')
            ->with('success', "Berhasil mengimpor {$imported} laporan APBDes.");
    }
}
