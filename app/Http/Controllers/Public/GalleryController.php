<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Halaman Album Dokumentasi Desa
     */
    public function index(): View
    {
        $galleries = Gallery::published()
            ->withCount('items')
            ->with(['items' => function ($query) {
                $query->orderBy('urutan', 'asc')->take(4);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(8);

        return view('public.gallery.index', compact('galleries'));
    }

    /**
     * Detail Album & Foto Lightbox
     */
    public function show(string $slug): View
    {
        $gallery = Gallery::where('slug', $slug)
            ->published()
            ->with(['items' => function ($query) {
                $query->orderBy('urutan', 'asc');
            }])
            ->firstOrFail();

        return view('public.gallery.show', compact('gallery'));
    }
}
