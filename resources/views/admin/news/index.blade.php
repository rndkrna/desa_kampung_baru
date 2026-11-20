@extends('layouts.admin')

@section('title', 'Kelola Berita & Artikel')
@section('page_title', 'Berita & Warta Desa')

@section('content')
<div class="space-y-6" x-data="{
    deleteModal: false,
    deleteAction: '',
    deleteTitle: '',
    openDelete(url, title) {
        this.deleteAction = url;
        this.deleteTitle = title;
        this.deleteModal = true;
    }
}">
    <!-- Header Aksi & Penjelasan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading font-extrabold text-xl text-village-primary">
                Daftar Berita & Pengumuman
            </h2>
            <p class="text-xs text-village-muted mt-0.5">
                Publikasikan kegiatan desa, pengumuman resmi, dan kabar pembangunan untuk warga.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.news-categories.index') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-village-border text-village-dark hover:bg-village-bg text-xs font-semibold rounded-xl shadow-xs transition-colors">
                <i data-lucide="tag" class="w-4 h-4 text-village-secondary"></i>
                <span>Kelola Kategori</span>
            </a>
            <a href="{{ route('admin.news.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-village-primary hover:bg-village-secondary text-white text-xs font-semibold rounded-xl shadow-sm transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tulis Berita Baru</span>
            </a>
        </div>
    </div>

    <!-- Alert Sukses / Error -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        </div>
    @endif

    <!-- Card Filter & Pencarian -->
    <div class="bg-white rounded-2xl border border-village-border p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.news.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <!-- Input Cari Judul -->
            <div class="sm:col-span-5 relative">
                <i data-lucide="search" class="w-4 h-4 text-village-muted absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" 
                       name="q" 
                       value="{{ request('q') }}"
                       placeholder="Cari berdasarkan judul berita..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
            </div>

            <!-- Filter Kategori -->
            <div class="sm:col-span-3">
                <select name="kategori" class="w-full py-2 px-3 text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('kategori') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status -->
            <div class="sm:col-span-2">
                <select name="status" class="w-full py-2 px-3 text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>

            <!-- Tombol Submit & Reset -->
            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-village-primary text-white text-xs font-semibold rounded-xl hover:bg-village-secondary transition-colors text-center">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'kategori', 'status']))
                    <a href="{{ route('admin.news.index') }}" class="py-2 px-3 bg-gray-100 hover:bg-gray-200 text-village-muted text-xs font-semibold rounded-xl transition-colors" title="Reset filter">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Berita -->
    <div class="bg-white rounded-2xl border border-village-border shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-village-bg/60 text-village-muted uppercase tracking-wider text-[10px] border-b border-village-border font-semibold">
                    <tr>
                        <th class="py-3.5 px-4 w-16">Foto</th>
                        <th class="py-3.5 px-4">Judul & Ringkasan</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-center">Dibaca</th>
                        <th class="py-3.5 px-4">Publikasi</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-village-border">
                    @forelse($newsList as $item)
                        <tr class="hover:bg-village-bg/40 transition-colors">
                            <!-- Thumbnail -->
                            <td class="py-3 px-4">
                                <div class="w-12 h-10 rounded-lg overflow-hidden bg-village-border/40 shrink-0">
                                    <img src="{{ $item->thumbnail_url }}" 
                                         alt="{{ $item->judul }}" 
                                         class="w-full h-full object-cover">
                                </div>
                            </td>

                            <!-- Judul & Penulis -->
                            <td class="py-3 px-4 max-w-xs">
                                <a href="{{ route('admin.news.edit', $item) }}" class="font-semibold text-village-dark hover:text-village-primary line-clamp-1">
                                    {{ $item->judul }}
                                </a>
                                <p class="text-[11px] text-village-muted line-clamp-1 mt-0.5">
                                    {{ $item->ringkasan ?: Str::limit(strip_tags($item->isi), 70) }}
                                </p>
                                <span class="text-[10px] text-village-muted/80 block mt-0.5">
                                    Oleh: {{ $item->author->name ?? 'Admin Desa' }}
                                </span>
                            </td>

                            <!-- Kategori -->
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-village-secondary border border-emerald-200">
                                    {{ $item->category->nama ?? 'Tanpa Kategori' }}
                                </span>
                            </td>

                            <!-- Status Badge -->
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($item->status === 'published')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Published
                                    </span>
                                @elseif($item->status === 'draft')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                        Draft
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 text-gray-700 border border-gray-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span>
                                        Diarsipkan
                                    </span>
                                @endif
                            </td>

                            <!-- Views -->
                            <td class="py-3 px-4 text-center font-medium text-village-dark">
                                {{ number_format($item->views) }}
                            </td>

                            <!-- Tanggal Publikasi -->
                            <td class="py-3 px-4 whitespace-nowrap text-village-muted">
                                {{ $item->published_at ? $item->published_at->format('d M Y, H:i') : '-' }}
                            </td>

                            <!-- Kolom Aksi -->
                            <td class="py-3 px-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1">
                                    <!-- Quick Action: Publikasikan atau Arsipkan -->
                                    @if($item->status !== 'published')
                                        <form method="POST" action="{{ route('admin.news.publish', $item) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    title="Terbitkan sekarang"
                                                    class="p-1.5 rounded-lg text-emerald-600 hover:bg-emerald-50 transition-colors">
                                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.news.archive', $item) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    title="Arsipkan berita"
                                                    class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50 transition-colors">
                                                <i data-lucide="archive" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Lihat di Publik (Jika Terbit) -->
                                    @if($item->status === 'published')
                                        <a href="{{ route('news.show', $item->slug) }}" 
                                           target="_blank"
                                           title="Lihat di Portal Publik"
                                           class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-50 transition-colors">
                                            <i data-lucide="external-link" class="w-4 h-4"></i>
                                        </a>
                                    @endif

                                    <!-- Edit Link -->
                                    <a href="{{ route('admin.news.edit', $item) }}" 
                                       title="Edit Berita"
                                       class="p-1.5 rounded-lg text-village-secondary hover:bg-emerald-50 transition-colors">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>

                                    <!-- Delete Button (Trigger Modal) -->
                                    <button type="button" 
                                            @click="openDelete('{{ route('admin.news.destroy', $item) }}', '{{ addslashes($item->judul) }}')"
                                            title="Hapus Berita"
                                            class="p-1.5 rounded-lg text-red-500 hover:bg-red-50 transition-colors">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-village-muted">
                                <div class="w-12 h-12 mx-auto rounded-full bg-village-bg flex items-center justify-center mb-3">
                                    <i data-lucide="newspaper" class="w-6 h-6 text-village-muted"></i>
                                </div>
                                <p class="text-sm font-semibold text-village-dark">Belum ada berita ditemukan</p>
                                <p class="text-xs text-village-muted mt-0.5">Mulai publikasikan artikel warta desa atau sesuaikan filter pencarian.</p>
                                <a href="{{ route('admin.news.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-village-primary text-white text-xs font-semibold rounded-xl hover:bg-village-secondary">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                    <span>Tulis Berita Pertama</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($newsList->hasPages())
            <div class="p-4 border-t border-village-border">
                {{ $newsList->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus (Alpine.js) -->
    <div x-show="deleteModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
            <div x-show="deleteModal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
                 @click="deleteModal = false"></div>

            <div x-show="deleteModal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full p-6">
                
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm text-village-dark">Hapus Berita Ini?</h3>
                        <p class="text-xs text-village-muted">Tindakan ini akan memindahkan artikel ke riwayat terhapus (soft-delete).</p>
                    </div>
                </div>

                <p class="text-xs text-village-dark bg-village-bg p-3 rounded-xl border border-village-border mb-6">
                    Judul: <strong x-text="deleteTitle"></strong>
                </p>

                <form :action="deleteAction" method="POST" class="flex items-center justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" 
                            @click="deleteModal = false"
                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-village-dark text-xs font-semibold rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl transition-colors">
                        Ya, Hapus Berita
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
