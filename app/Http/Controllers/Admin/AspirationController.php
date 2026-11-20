<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    public function index(Request $request)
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
            'menunggu'  => 'Menunggu',
            'diproses'  => 'Diproses',
            'selesai'   => 'Selesai',
            'ditolak'   => 'Ditolak',
        ];

        $categories = Aspiration::select('kategori')->distinct()->pluck('kategori')->filter();

        return view('admin.aspirations.index', compact('aspirations', 'statuses', 'categories'));
    }

    public function show(Aspiration $aspiration)
    {
        return view('admin.aspirations.show', compact('aspiration'));
    }

    public function update(Request $request, Aspiration $aspiration)
    {
        $validated = $request->validate([
            'status'   => 'required|in:menunggu,diproses,selesai,ditolak',
            'balasan'  => 'nullable|string|max:3000',
        ]);

        $aspiration->update($validated);

        return redirect()
            ->route('admin.aspirations.show', $aspiration)
            ->with('success', 'Aspirasi berhasil diperbarui.');
    }
}
