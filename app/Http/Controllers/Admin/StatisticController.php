<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PopulationStatistic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StatisticController extends Controller
{
    /**
     * Tampilkan Daftar Rekaman Data Statistik Penduduk
     */
    public function index(): View
    {
        $statistics = PopulationStatistic::latestRecord()->paginate(15);
        $latest = PopulationStatistic::latestRecord()->first();

        return view('admin.statistics.index', compact('statistics', 'latest'));
    }

    /**
     * Form Entri Data Statistik Periode Baru
     */
    public function create(): View
    {
        $latest = PopulationStatistic::latestRecord()->first();
        return view('admin.statistics.create', compact('latest'));
    }

    /**
     * Simpan Data Statistik Penduduk Baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'periode'          => 'required|string|regex:/^\d{4}-\d{2}$/|unique:population_statistics,periode',
            'total_penduduk'   => 'required|integer|min:0',
            'total_kk'         => 'required|integer|min:0',
            'laki_laki'        => 'required|integer|min:0',
            'perempuan'        => 'required|integer|min:0',
            'sumber_data'      => 'nullable|string|max:150',
            // JSON arrays dari textarea
            'data_usia'        => 'nullable|string',
            'data_pendidikan'  => 'nullable|string',
            'data_pekerjaan'   => 'nullable|string',
            'data_agama'       => 'nullable|string',
        ], [
            'periode.required'        => 'Periode data wajib diisi (format: YYYY-MM).',
            'periode.regex'           => 'Format periode harus YYYY-MM, contoh: 2026-06.',
            'periode.unique'          => 'Data statistik untuk periode ini sudah ada.',
            'total_penduduk.required' => 'Total penduduk wajib diisi.',
            'total_kk.required'       => 'Total kepala keluarga wajib diisi.',
            'laki_laki.required'      => 'Jumlah penduduk laki-laki wajib diisi.',
            'perempuan.required'      => 'Jumlah penduduk perempuan wajib diisi.',
        ]);

        $validated['updated_by'] = Auth::user()->name ?? 'Admin';

        // Parse JSON arrays dari input textarea
        foreach (['data_usia', 'data_pendidikan', 'data_pekerjaan', 'data_agama'] as $field) {
            if (!empty($validated[$field])) {
                $decoded = json_decode($validated[$field], true);
                $validated[$field] = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
            } else {
                $validated[$field] = null;
            }
        }

        $statistic = PopulationStatistic::create($validated);
        AuditLog::record('create', $statistic, "Memasukkan data statistik penduduk periode {$statistic->periode}");

        return redirect()->route('admin.statistics.index')
            ->with('success', "Data statistik periode {$statistic->periode} berhasil disimpan.");
    }

    /**
     * Form Edit Data Statistik Periode Tertentu
     */
    public function edit(PopulationStatistic $statistic): View
    {
        return view('admin.statistics.edit', compact('statistic'));
    }

    /**
     * Perbarui Data Statistik Penduduk
     */
    public function update(Request $request, PopulationStatistic $statistic): RedirectResponse
    {
        $validated = $request->validate([
            'total_penduduk'   => 'required|integer|min:0',
            'total_kk'         => 'required|integer|min:0',
            'laki_laki'        => 'required|integer|min:0',
            'perempuan'        => 'required|integer|min:0',
            'sumber_data'      => 'nullable|string|max:150',
            'data_usia'        => 'nullable|string',
            'data_pendidikan'  => 'nullable|string',
            'data_pekerjaan'   => 'nullable|string',
            'data_agama'       => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::user()->name ?? 'Admin';

        foreach (['data_usia', 'data_pendidikan', 'data_pekerjaan', 'data_agama'] as $field) {
            if (!empty($validated[$field])) {
                $decoded = json_decode($validated[$field], true);
                $validated[$field] = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
            } else {
                $validated[$field] = null;
            }
        }

        $statistic->update($validated);
        AuditLog::record('update', $statistic, "Memperbarui data statistik penduduk periode {$statistic->periode}");

        return redirect()->route('admin.statistics.index')
            ->with('success', "Data statistik periode {$statistic->periode} berhasil diperbarui.");
    }

    /**
     * Hapus Data Statistik Periode Tertentu
     */
    public function destroy(PopulationStatistic $statistic): RedirectResponse
    {
        $periode = $statistic->periode;
        AuditLog::record('delete', $statistic, "Menghapus data statistik penduduk periode {$periode}");
        $statistic->delete();

        return redirect()->route('admin.statistics.index')
            ->with('success', "Data statistik periode {$periode} berhasil dihapus.");
    }
}
