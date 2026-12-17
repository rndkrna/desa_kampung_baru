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
    public function index(): View
    {
        $statistics = PopulationStatistic::latestRecord()->paginate(15);
        $latest = PopulationStatistic::latestRecord()->first();

        return view('admin.statistics.index', compact('statistics', 'latest'));
    }

    public function create(): View
    {
        $latest = PopulationStatistic::latestRecord()->first();
        return view('admin.statistics.create', compact('latest'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'periode'         => 'required|string|regex:/^\d{4}-\d{2}$/|unique:population_statistics,periode',
            'total_penduduk'  => 'required|integer|min:0',
            'total_kk'        => 'required|integer|min:0',
            'laki_laki'       => 'required|integer|min:0',
            'perempuan'       => 'required|integer|min:0',
            'sumber_data'     => 'nullable|string|max:150',
            'data_usia'       => 'nullable|string',
            'data_pendidikan' => 'nullable|string',
            'data_pekerjaan'  => 'nullable|string',
            'data_agama'      => 'nullable|string',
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

        $jsonErrors = [];
        foreach (['data_usia', 'data_pendidikan', 'data_pekerjaan', 'data_agama'] as $field) {
            if (!empty(trim((string) ($validated[$field] ?? '')))) {
                $decoded = json_decode($validated[$field], true);
                if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                    $jsonErrors[$field] = 'Format JSON tidak valid. Gunakan format array seperti [{"label":"...","jumlah":0}].';
                } else {
                    $validated[$field] = $decoded;
                }
            } else {
                $validated[$field] = null;
            }
        }

        if (!empty($jsonErrors)) {
            return back()->withErrors($jsonErrors)->withInput();
        }

        $statistic = PopulationStatistic::create($validated);
        AuditLog::record('create', $statistic, "Memasukkan data statistik penduduk periode {$statistic->periode}");

        return redirect()->route('admin.statistics.index')
            ->with('success', "Data statistik periode {$statistic->periode} berhasil disimpan.");
    }

    public function edit(PopulationStatistic $statistic): View
    {
        return view('admin.statistics.edit', compact('statistic'));
    }

    public function update(Request $request, PopulationStatistic $statistic): RedirectResponse
    {
        $validated = $request->validate([
            'total_penduduk'  => 'required|integer|min:0',
            'total_kk'        => 'required|integer|min:0',
            'laki_laki'       => 'required|integer|min:0',
            'perempuan'       => 'required|integer|min:0',
            'sumber_data'     => 'nullable|string|max:150',
            'data_usia'       => 'nullable|string',
            'data_pendidikan' => 'nullable|string',
            'data_pekerjaan'  => 'nullable|string',
            'data_agama'      => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::user()->name ?? 'Admin';

        $jsonErrors = [];
        foreach (['data_usia', 'data_pendidikan', 'data_pekerjaan', 'data_agama'] as $field) {
            if (!$request->has($field)) {
                unset($validated[$field]);
                continue;
            }
            if (!empty(trim((string) ($validated[$field] ?? '')))) {
                $decoded = json_decode($validated[$field], true);
                if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                    $jsonErrors[$field] = 'Format JSON tidak valid. Gunakan format array seperti [{"label":"...","jumlah":0}].';
                } else {
                    $validated[$field] = $decoded;
                }
            } else {
                $validated[$field] = null;
            }
        }

        if (!empty($jsonErrors)) {
            return back()->withErrors($jsonErrors)->withInput();
        }

        $statistic->update($validated);
        AuditLog::record('update', $statistic, "Memperbarui data statistik penduduk periode {$statistic->periode}");

        return redirect()->route('admin.statistics.index')
            ->with('success', "Data statistik periode {$statistic->periode} berhasil diperbarui.");
    }

    public function destroy(PopulationStatistic $statistic): RedirectResponse
    {
        $periode = $statistic->periode;
        AuditLog::record('delete', $statistic, "Menghapus data statistik penduduk periode {$periode}");
        $statistic->delete();

        return redirect()->route('admin.statistics.index')
            ->with('success', "Data statistik periode {$periode} berhasil dihapus.");
    }
}
