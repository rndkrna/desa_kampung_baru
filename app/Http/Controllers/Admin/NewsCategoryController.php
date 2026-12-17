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

    public function update(UpdateNewsCategoryRequest $request, NewsCategory $category): RedirectResponse
    {
        $oldName = $category->nama;
        $slug = Str::slug($request->nama);

        if ($category->nama !== $request->nama) {
            $count = NewsCategory::where('slug', 'like', "{$slug}%")
                ->where('id', '!=', $category->id)
                ->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }
        } else {
            $slug = $category->slug;
        }

        $category->update([
            'nama'      => $request->nama,
            'slug'      => $slug,
            'deskripsi' => $request->deskripsi,
        ]);

        AuditLog::record('update', $category, "Memperbarui kategori berita '{$oldName}' menjadi '{$category->nama}'");

        return redirect()->route('admin.news-categories.index')
            ->with('success', "Kategori '{$category->nama}' berhasil diperbarui.");
    }

    public function destroy(NewsCategory $category): RedirectResponse
    {
        if ($category->news()->count() > 0) {
            return redirect()->route('admin.news-categories.index')
                ->with('error', "Kategori '{$category->nama}' tidak dapat dihapus karena masih memuat {$category->news()->count()} artikel berita.");
        }

        $name = $category->nama;
        AuditLog::record('delete', $category, "Menghapus kategori berita '{$name}'");
        $category->delete();

        return redirect()->route('admin.news-categories.index')
            ->with('success', "Kategori '{$name}' berhasil dihapus.");
    }
}
