<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Official;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OfficialController extends Controller
{
    /**
     * Tampilkan Tabel Perangkat & Lembaga Desa
     */
    public function index(Request $request): View
    {
        $query = Official::query()->orderBy('urutan_tampil', 'asc')->orderBy('id', 'asc');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('jabatan', 'like', "%{$q}%")
                    ->orWhere('nip', 'like', "%{$q}%");
            });
        }

        $officials = $query->paginate(20)->withQueryString();

        return view('admin.officials.index', compact('officials'));
    }

    /**
     * Form Tambah Pejabat / Perangkat Baru
     */
    public function create(): View
    {
        $highestOrder = Official::max('urutan_tampil') ?? 0;
        return view('admin.officials.create', compact('highestOrder'));
    }

    /**
     * Simpan Data Perangkat Baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'            => 'required|string|max:150',
            'jabatan'         => 'required|string|max:100',
            'kategori'        => 'required|string|in:perangkat,bpd,lpm,pkk,rtrw',
            'nip'             => 'nullable|string|max:50',
            'periode_mulai'   => 'nullable|string|max:10',
            'periode_selesai' => 'nullable|string|max:10',
            'urutan_tampil'   => 'nullable|integer',
            'is_active'       => 'nullable|boolean',
            'foto'            => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ], [
            'nama.required'     => 'Nama pejabat/perangkat wajib diisi.',
            'jabatan.required'  => 'Nama jabatan wajib diisi.',
            'kategori.required' => 'Pilih kelompok lembaga/perangkat.',
            'foto.image'        => 'Berkas foto harus berupa gambar valid.',
            'foto.max'          => 'Ukuran foto maksimal 2MB.',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['urutan_tampil'] = $validated['urutan_tampil'] ?? ((Official::max('urutan_tampil') ?? 0) + 1);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('officials', 'public');
        }

        $official = Official::create($validated);
        AuditLog::record('create', $official, "Menambahkan data aparatur desa: {$official->nama} ({$official->jabatan})");

        return redirect()->route('admin.officials.index')
            ->with('success', "Data {$official->nama} ({$official->jabatan}) berhasil disimpan.");
    }

    /**
     * Form Edit Data Pejabat
     */
    public function edit(Official $official): View
    {
        return view('admin.officials.edit', compact('official'));
    }

    /**
     * Perbarui Data Pejabat
     */
    public function update(Request $request, Official $official): RedirectResponse
    {
        $validated = $request->validate([
            'nama'            => 'required|string|max:150',
            'jabatan'         => 'required|string|max:100',
            'kategori'        => 'required|string|in:perangkat,bpd,lpm,pkk,rtrw',
            'nip'             => 'nullable|string|max:50',
            'periode_mulai'   => 'nullable|string|max:10',
            'periode_selesai' => 'nullable|string|max:10',
            'urutan_tampil'   => 'nullable|integer',
            'is_active'       => 'nullable|boolean',
            'foto'            => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ], [
            'nama.required'     => 'Nama pejabat/perangkat wajib diisi.',
            'jabatan.required'  => 'Nama jabatan wajib diisi.',
            'kategori.required' => 'Pilih kelompok lembaga/perangkat.',
            'foto.image'        => 'Berkas foto harus berupa gambar valid.',
            'foto.max'          => 'Ukuran foto maksimal 2MB.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('foto')) {
            if ($official->foto && Storage::disk('public')->exists($official->foto)) {
                Storage::disk('public')->delete($official->foto);
            }
            $validated['foto'] = $request->file('foto')->store('officials', 'public');
        }

        $official->update($validated);
        AuditLog::record('update', $official, "Memperbarui data aparatur desa: {$official->nama}");

        return redirect()->route('admin.officials.index')
            ->with('success', "Data aparatur {$official->nama} berhasil diperbarui.");
    }

    /**
     * Hapus Data Pejabat
     */
    public function destroy(Official $official): RedirectResponse
    {
        $nama = $official->nama;
        if ($official->foto && Storage::disk('public')->exists($official->foto)) {
            Storage::disk('public')->delete($official->foto);
        }

        AuditLog::record('delete', $official, "Menghapus aparatur desa: {$nama}");
        $official->delete();

        return redirect()->route('admin.officials.index')
            ->with('success', "Data {$nama} berhasil dihapus.");
    }

    /**
     * Geser Urutan Tampil (Atas / Bawah)
     */
    public function move(Request $request, Official $official): RedirectResponse
    {
        $direction = $request->input('direction', 'up');

        if ($direction === 'up') {
            $adjacent = Official::where('urutan_tampil', '<', $official->urutan_tampil)
                ->orderBy('urutan_tampil', 'desc')
                ->first();
        } else {
            $adjacent = Official::where('urutan_tampil', '>', $official->urutan_tampil)
                ->orderBy('urutan_tampil', 'asc')
                ->first();
        }

        if ($adjacent) {
            $currentOrder = $official->urutan_tampil;
            $official->update(['urutan_tampil' => $adjacent->urutan_tampil]);
            $adjacent->update(['urutan_tampil' => $currentOrder]);
        }

        return back()->with('success', "Urutan tampil {$official->nama} diperbarui.");
    }

    /**
     * Quick Action: Toggle Status Aktif
     */
    public function toggleActive(Official $official): RedirectResponse
    {
        $official->update(['is_active' => ! $official->is_active]);
        $status = $official->is_active ? 'diaktifkan' : 'dinonaktifkan';
        AuditLog::record('update', $official, "Mengubah status aparatur {$official->nama} menjadi {$status}");

        return back()->with('success', "Status aparatur {$official->nama} telah {$status}.");
    }
}
