<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Tampilkan Tabel Agenda Kegiatan Desa
     */
    public function index(Request $request): View
    {
        $query = Event::query()->orderBy('tanggal_mulai', 'desc');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%")
                    ->orWhere('penyelenggara', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            }
        }

        $events = $query->paginate(15)->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    /**
     * Form Tambah Agenda Baru
     */
    public function create(): View
    {
        return view('admin.events.create');
    }

    /**
     * Simpan Agenda Baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul'           => 'required|string|max:255',
            'deskripsi'       => 'nullable|string',
            'lokasi'          => 'required|string|max:200',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jam_mulai'       => 'nullable|string|max:10',
            'jam_selesai'     => 'nullable|string|max:10',
            'penyelenggara'   => 'nullable|string|max:100',
            'foto'            => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'is_published'    => 'nullable|boolean',
        ], [
            'judul.required'                 => 'Judul agenda wajib diisi.',
            'lokasi.required'                => 'Lokasi kegiatan wajib diisi.',
            'tanggal_mulai.required'         => 'Tanggal mulai kegiatan wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'foto.image'                     => 'Berkas foto harus berupa gambar.',
            'foto.max'                       => 'Ukuran foto maksimal 2MB.',
        ]);

        $validated['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('events', 'public');
        }

        $event = Event::create($validated);
        AuditLog::record('create', $event, "Membuat agenda kegiatan: {$event->judul}");

        return redirect()->route('admin.events.index')
            ->with('success', "Agenda '{$event->judul}' berhasil ditambahkan.");
    }

    /**
     * Form Edit Agenda
     */
    public function edit(Event $event): View
    {
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Perbarui Agenda Kegiatan
     */
    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'judul'           => 'required|string|max:255',
            'deskripsi'       => 'nullable|string',
            'lokasi'          => 'required|string|max:200',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jam_mulai'       => 'nullable|string|max:10',
            'jam_selesai'     => 'nullable|string|max:10',
            'penyelenggara'   => 'nullable|string|max:100',
            'foto'            => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'is_published'    => 'nullable|boolean',
        ], [
            'judul.required'                 => 'Judul agenda wajib diisi.',
            'lokasi.required'                => 'Lokasi kegiatan wajib diisi.',
            'tanggal_mulai.required'         => 'Tanggal mulai kegiatan wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'foto.image'                     => 'Berkas foto harus berupa gambar.',
            'foto.max'                       => 'Ukuran foto maksimal 2MB.',
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto')) {
            if ($event->foto && Storage::disk('public')->exists($event->foto)) {
                Storage::disk('public')->delete($event->foto);
            }
            $validated['foto'] = $request->file('foto')->store('events', 'public');
        }

        $event->update($validated);
        AuditLog::record('update', $event, "Memperbarui agenda kegiatan: {$event->judul}");

        return redirect()->route('admin.events.index')
            ->with('success', "Agenda '{$event->judul}' berhasil diperbarui.");
    }

    /**
     * Hapus Agenda Kegiatan
     */
    public function destroy(Event $event): RedirectResponse
    {
        $judul = $event->judul;
        if ($event->foto && Storage::disk('public')->exists($event->foto)) {
            Storage::disk('public')->delete($event->foto);
        }

        AuditLog::record('delete', $event, "Menghapus agenda kegiatan: {$judul}");
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', "Agenda '{$judul}' berhasil dihapus.");
    }

    /**
     * Quick Action: Toggle Status Publikasi
     */
    public function togglePublish(Event $event): RedirectResponse
    {
        $event->update(['is_published' => ! $event->is_published]);
        $status = $event->is_published ? 'dipublikasikan' : 'disembunyikan (draft)';
        AuditLog::record('update', $event, "Mengubah status publikasi agenda '{$event->judul}' menjadi {$status}");

        return back()->with('success', "Agenda '{$event->judul}' kini {$status}.");
    }
}
