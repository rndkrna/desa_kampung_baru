<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Gallery;
use App\Models\GalleryItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Tampilkan Grid Album Galeri
     */
    public function index(Request $request): View
    {
        $galleries = Gallery::withCount('items')
            ->with(['items' => fn ($q) => $q->orderBy('urutan', 'asc')->limit(1)])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('admin.galleries.index', compact('galleries'));
    }

    /**
     * Form Buat Album Baru
     */
    public function create(): View
    {
        return view('admin.galleries.create');
    }

    /**
     * Simpan Album Baru
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_album'   => 'required|string|max:150',
            'deskripsi'    => 'nullable|string',
            'foto_sampul'  => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10240',
            'is_published' => 'nullable|boolean',
        ], [
            'nama_album.required' => 'Nama album wajib diisi.',
            'foto_sampul.image'   => 'Foto sampul harus berupa gambar valid.',
            'foto_sampul.max'     => 'Ukuran foto sampul maksimal 10MB.',
        ]);

        $slug = Str::slug($request->nama_album);
        $count = Gallery::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $validated['slug'] = $slug;
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto_sampul')) {
            $validated['foto_sampul'] = $request->file('foto_sampul')->store('galleries/covers', 'public');
        }

        $gallery = Gallery::create($validated);
        AuditLog::record('create', $gallery, "Membuat album galeri: {$gallery->nama_album}");

        return redirect()->route('admin.galleries.show', $gallery)
            ->with('success', "Album '{$gallery->nama_album}' berhasil dibuat. Silakan tambahkan foto dokumentasi.");
    }

    /**
     * Kelola Foto dalam Album
     */
    public function show(Gallery $gallery): View
    {
        $gallery->load(['items' => function ($q) {
            $q->orderBy('urutan', 'asc');
        }]);

        return view('admin.galleries.show', compact('gallery'));
    }

    /**
     * Form Edit Album
     */
    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    /**
     * Perbarui Metadata Album
     */
    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'nama_album'   => 'required|string|max:150',
            'deskripsi'    => 'nullable|string',
            'foto_sampul'  => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10240',
            'is_published' => 'nullable|boolean',
        ], [
            'nama_album.required' => 'Nama album wajib diisi.',
            'foto_sampul.image'   => 'Foto sampul harus berupa gambar valid.',
            'foto_sampul.max'     => 'Ukuran foto sampul maksimal 10MB.',
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto_sampul')) {
            if ($gallery->foto_sampul && Storage::disk('public')->exists($gallery->foto_sampul)) {
                Storage::disk('public')->delete($gallery->foto_sampul);
            }
            $validated['foto_sampul'] = $request->file('foto_sampul')->store('galleries/covers', 'public');
        }

        $gallery->update($validated);
        AuditLog::record('update', $gallery, "Memperbarui album galeri: {$gallery->nama_album}");

        return redirect()->route('admin.galleries.index')
            ->with('success', "Album '{$gallery->nama_album}' berhasil diperbarui.");
    }

    /**
     * Hapus Album dan Seluruh Fotonya
     */
    public function destroy(Gallery $gallery): RedirectResponse
    {
        $nama = $gallery->nama_album;

        // Hapus file fisik cover
        if ($gallery->foto_sampul && Storage::disk('public')->exists($gallery->foto_sampul)) {
            Storage::disk('public')->delete($gallery->foto_sampul);
        }

        // Hapus semua file item
        foreach ($gallery->items as $item) {
            if ($item->path_foto && Storage::disk('public')->exists($item->path_foto)) {
                Storage::disk('public')->delete($item->path_foto);
            }
        }

        AuditLog::record('delete', $gallery, "Menghapus album galeri beserta seluruh foto: {$nama}");
        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', "Album '{$nama}' dan semua fotonya berhasil dihapus.");
    }

    /**
     * Upload Multiple Foto Sekaligus (Maks 10 foto)
     */
    public function uploadPhotos(Request $request, Gallery $gallery): RedirectResponse
    {
        $request->validate([
            'photos'   => 'required|array|max:10',
            'photos.*' => 'required|image|mimes:jpeg,jpg,png,webp|max:10240',
        ], [
            'photos.required' => 'Pilih minimal satu foto untuk diunggah.',
            'photos.max'      => 'Maksimal 10 foto dalam sekali unggah.',
            'photos.*.image'  => 'Setiap berkas harus berupa gambar valid.',
            'photos.*.max'    => 'Ukuran masing-masing foto maksimal 10MB.',
        ]);

        $highestOrder = $gallery->items()->max('urutan') ?? 0;

        foreach ($request->file('photos') as $idx => $photo) {
            $path = $photo->store("galleries/{$gallery->id}", 'public');
            $gallery->items()->create([
                'path_foto' => $path,
                'caption'   => null,
                'urutan'    => $highestOrder + $idx + 1,
            ]);
        }

        AuditLog::record('update', $gallery, "Mengunggah " . count($request->file('photos')) . " foto ke album {$gallery->nama_album}");

        return back()->with('success', count($request->file('photos')) . ' foto berhasil diunggah.');
    }

    /**
     * Hapus Satu Foto
     */
    public function destroyPhoto(Gallery $gallery, GalleryItem $item): RedirectResponse
    {
        if ($item->gallery_id !== $gallery->id) {
            abort(403);
        }

        if ($item->path_foto && Storage::disk('public')->exists($item->path_foto)) {
            Storage::disk('public')->delete($item->path_foto);
        }

        $item->delete();
        AuditLog::record('update', $gallery, "Menghapus 1 foto dari album {$gallery->nama_album}");

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    /**
     * Update Caption Foto (Bisa via AJAX atau Form biasa)
     */
    public function updateCaption(Request $request, Gallery $gallery, GalleryItem $item): JsonResponse|RedirectResponse
    {
        if ($item->gallery_id !== $gallery->id) {
            abort(403);
        }

        $validated = $request->validate([
            'caption' => 'nullable|string|max:255',
        ]);

        $item->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'caption' => $item->caption]);
        }

        return back()->with('success', 'Keterangan foto berhasil disimpan.');
    }

    /**
     * Geser Posisi Urutan Foto (Ke Atas atau Ke Bawah)
     */
    public function movePhoto(Request $request, Gallery $gallery, GalleryItem $item): RedirectResponse
    {
        if ($item->gallery_id !== $gallery->id) {
            abort(403);
        }

        $direction = $request->input('direction', 'up'); // up atau down

        if ($direction === 'up') {
            $adjacent = $gallery->items()->where('urutan', '<', $item->urutan)->orderBy('urutan', 'desc')->first();
        } else {
            $adjacent = $gallery->items()->where('urutan', '>', $item->urutan)->orderBy('urutan', 'asc')->first();
        }

        if ($adjacent) {
            $currentOrder = $item->urutan;
            $item->update(['urutan' => $adjacent->urutan]);
            $adjacent->update(['urutan' => $currentOrder]);
        }

        return back()->with('success', 'Urutan foto diperbarui.');
    }
}
