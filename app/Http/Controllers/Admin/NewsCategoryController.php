<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsCategoryRequest;
use App\Http\Requests\UpdateNewsCategoryRequest;
use App\Models\AuditLog;
use App\Models\NewsCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsCategoryController extends Controller
{
    public function index(): View
    {
        $categories = NewsCategory::withCount('news')->orderBy('nama', 'asc')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(StoreNewsCategoryRequest $request): RedirectResponse
    {
        $slug = Str::slug($request->nama);
        $count = NewsCategory::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $category = NewsCategory::create([
            'nama'      => $request->nama,
            'slug'      => $slug,
            'deskripsi' => $request->deskripsi,
        ]);

        AuditLog::record('create', $category, "Membuat kategori berita baru: {$category->nama}");

        return redirect()->route('admin.news-categories.index')
            ->with('success', "Kategori '{$category->nama}' berhasil ditambahkan.");
    }

    public function update(UpdateNewsCategoryRequest $request, NewsCategory $newsCategory): RedirectResponse
    {
        $oldName = $newsCategory->nama;
        $slug = Str::slug($request->nama);

        if ($newsCategory->nama !== $request->nama) {
            $count = NewsCategory::where('slug', 'like', "{$slug}%")
                ->where('id', '!=', $newsCategory->id)
                ->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }
        } else {
            $slug = $newsCategory->slug;
        }

        $newsCategory->update([
            'nama'      => $request->nama,
            'slug'      => $slug,
            'deskripsi' => $request->deskripsi,
        ]);

        AuditLog::record('update', $newsCategory, "Memperbarui kategori berita '{$oldName}' menjadi '{$newsCategory->nama}'");

        return redirect()->route('admin.news-categories.index')
            ->with('success', "Kategori '{$newsCategory->nama}' berhasil diperbarui.");
    }

    public function destroy(NewsCategory $newsCategory): RedirectResponse
    {
        if ($newsCategory->news()->count() > 0) {
            return redirect()->route('admin.news-categories.index')
                ->with('error', "Kategori '{$newsCategory->nama}' tidak dapat dihapus karena masih memuat {$newsCategory->news()->count()} artikel berita.");
        }

        $name = $newsCategory->nama;
        AuditLog::record('delete', $newsCategory, "Menghapus kategori berita '{$name}'");
        $newsCategory->delete();

        return redirect()->route('admin.news-categories.index')
            ->with('success', "Kategori '{$name}' berhasil dihapus.");
    }
}
