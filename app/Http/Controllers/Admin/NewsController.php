<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsRequest;
use App\Http\Requests\UpdateNewsRequest;
use App\Models\AuditLog;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Tabel Daftar Berita Admin dengan Filter & Pencarian
     */
    public function index(Request $request): View
    {
        $query = News::with(['category', 'author'])->orderBy('created_at', 'desc');

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('news_category_id', $request->kategori);
        }

        // Pencarian judul/isi
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('ringkasan', 'like', "%{$q}%");
            });
        }

        $newsList = $query->paginate(15)->withQueryString();
        $categories = NewsCategory::orderBy('nama', 'asc')->get();

        return view('admin.news.index', compact('newsList', 'categories'));
    }

    /**
     * Form Tulis Berita Baru
     */
    public function create(): View
    {
        $categories = NewsCategory::orderBy('nama', 'asc')->get();
        return view('admin.news.create', compact('categories'));
    }

    /**
     * Simpan Berita Baru
     */
    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $slug = Str::slug($request->judul);
        $count = News::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $fotoPath = null;
        if ($request->hasFile('foto_utama')) {
            $fotoPath = $request->file('foto_utama')->store('news', 'public');
        }

        $publishedAt = null;
        if ($request->status === 'published') {
            $publishedAt = $request->filled('published_at') ? $request->published_at : now();
        }

        $news = News::create([
            'news_category_id' => $request->news_category_id,
            'user_id'          => Auth::id(),
            'judul'            => $request->judul,
            'slug'             => $slug,
            'ringkasan'        => $request->ringkasan,
            'isi'              => $request->isi,
            'foto_utama'       => $fotoPath,
            'status'           => $request->status,
            'published_at'     => $publishedAt,
        ]);

        AuditLog::record('create', $news, "Menerbitkan/membuat berita baru: {$news->judul}");

        return redirect()->route('admin.news.index')
            ->with('success', "Berita '{$news->judul}' berhasil disimpan.");
    }

    /**
     * Form Edit Berita
     */
    public function edit(News $news): View
    {
        $categories = NewsCategory::orderBy('nama', 'asc')->get();
        return view('admin.news.edit', compact('news', 'categories'));
    }

    /**
     * Update Berita
     */
    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $data = [
            'news_category_id' => $request->news_category_id,
            'judul'            => $request->judul,
            'ringkasan'        => $request->ringkasan,
            'isi'              => $request->isi,
            'status'           => $request->status,
        ];

        // Update slug jika judul berubah
        if ($news->judul !== $request->judul) {
            $slug = Str::slug($request->judul);
            $count = News::where('slug', 'like', "{$slug}%")
                ->where('id', '!=', $news->id)
                ->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }
            $data['slug'] = $slug;
        }

        // Kelola pergantian foto utama
        if ($request->hasFile('foto_utama')) {
            if ($news->foto_utama && Storage::disk('public')->exists($news->foto_utama)) {
                Storage::disk('public')->delete($news->foto_utama);
            }
            $data['foto_utama'] = $request->file('foto_utama')->store('news', 'public');
        }

        // Atur tanggal terbit jika diubah ke published
        if ($request->status === 'published') {
            $data['published_at'] = $request->filled('published_at') ? $request->published_at : ($news->published_at ?? now());
        } elseif ($request->status === 'draft') {
            $data['published_at'] = null;
        }

        $news->update($data);

        AuditLog::record('update', $news, "Memperbarui berita: {$news->judul}");

        return redirect()->route('admin.news.index')
            ->with('success', "Berita '{$news->judul}' berhasil diperbarui.");
    }

    /**
     * Hapus Berita (Soft Delete)
     */
    public function destroy(News $news): RedirectResponse
    {
        $judul = $news->judul;
        AuditLog::record('delete', $news, "Menghapus berita '{$judul}'");
        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', "Berita '{$judul}' berhasil dihapus.");
    }

    /**
     * Quick Action: Publish Langsung dari Tabel
     */
    public function publish(News $news): RedirectResponse
    {
        $news->update([
            'status'       => 'published',
            'published_at' => $news->published_at ?? now(),
        ]);

        AuditLog::record('publish', $news, "Mempublikasikan berita: {$news->judul}");

        return back()->with('success', "Berita '{$news->judul}' sekarang telah diterbitkan.");
    }

    /**
     * Quick Action: Arsipkan Langsung dari Tabel
     */
    public function archive(News $news): RedirectResponse
    {
        $news->update(['status' => 'archived']);

        AuditLog::record('archive', $news, "Mengarsipkan berita: {$news->judul}");

        return back()->with('success', "Berita '{$news->judul}' telah diarsipkan.");
    }
}
