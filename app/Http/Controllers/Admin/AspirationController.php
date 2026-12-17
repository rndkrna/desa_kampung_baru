<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AspirationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Aspiration::latest();

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $aspirations = $query->paginate(15)->withQueryString();

        $statuses = [
            'baru'     => 'Baru',
            'ditinjau' => 'Ditinjau',
            'diproses' => 'Sedang Diproses',
            'selesai'  => 'Selesai',
        ];

        $categories = Aspiration::select('kategori')->distinct()->pluck('kategori')->filter();

        return view('admin.aspirations.index', compact('aspirations', 'statuses', 'categories'));
    }

    public function show(Aspiration $aspiration): View
    {
        return view('admin.aspirations.show', compact('aspiration'));
    }

    public function update(Request $request, Aspiration $aspiration): RedirectResponse
    {
        $validated = $request->validate([
            'status'           => 'required|in:baru,ditinjau,diproses,selesai',
            'respon_publik'    => 'nullable|string|max:3000',
            'catatan_internal' => 'nullable|string|max:3000',
        ]);

        $aspiration->update($validated);
        AuditLog::record('update', $aspiration, "Memperbarui tindak lanjut aspirasi {$aspiration->nomor_referensi} (Status: {$aspiration->status})");

        return redirect()
            ->route('admin.aspirations.show', $aspiration)
            ->with('success', 'Aspirasi berhasil diperbarui.');
    }
}
