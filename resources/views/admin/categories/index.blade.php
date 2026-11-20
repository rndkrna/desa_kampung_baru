@extends('layouts.admin')

@section('title', 'Kategori Berita')
@section('page_title', 'Kelola Kategori Berita')

@section('content')

<div class="space-y-6" x-data="{
    addModal: false,
    editModal: false,
    deleteModal: false,
    activeCategory: { id: null, nama: '', deskripsi: '' },
    openEdit(cat) {
        this.activeCategory = { ...cat };
        this.editModal = true;
    },
    openDelete(cat) {
        this.activeCategory = { ...cat };
        this.deleteModal = true;
    }
}">
    <!-- Header Aksi & Penjelasan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading font-extrabold text-xl text-village-primary">
                Daftar Kategori Berita & Artikel
            </h2>
            <p class="text-xs text-village-muted mt-0.5">
                Kelompokkan artikel dan pengumuman resmi desa agar mudah ditemukan masyarakat.
            </p>
        </div>

        <button
            @click="addModal = true"
            type="button"
            class="btn bg-village-primary text-white hover:bg-village-secondary text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center gap-2 shadow shrink-0"
        >
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span>Tambah Kategori Baru</span>
        </button>
    </div>

    <!-- Tabel Kategori -->
    <div class="card overflow-hidden border border-village-border bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-gray-50 text-village-muted uppercase tracking-wider text-[11px] font-semibold border-b border-gray-200">
                    <tr>
                        <th class="py-3 px-4">Nama Kategori</th>
                        <th class="py-3 px-4">Slug URL</th>
                        <th class="py-3 px-4">Deskripsi</th>
                        <th class="py-3 px-4 text-center">Jumlah Berita</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            <td class="py-3.5 px-4 font-heading font-bold text-village-primary">
                                {{ $cat->nama }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-village-muted">
                                {{ $cat->slug }}
                            </td>
                            <td class="py-3.5 px-4 text-village-dark/80 max-w-xs truncate">
                                {{ $cat->deskripsi ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="badge bg-village-primary/10 text-village-primary font-semibold text-xs px-2.5 py-0.5 rounded-full">
                                    {{ $cat->news_count }} Berita
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button
                                        @click="openEdit({{ json_encode($cat) }})"
                                        type="button"
                                        class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-50 transition-colors"
                                        title="Ubah Kategori"
                                    >
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>

                                    <button
                                        @click="openDelete({{ json_encode($cat) }})"
                                        type="button"
                                        class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 transition-colors"
                                        title="Hapus Kategori"
                                    >
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-village-muted">
                                Belum ada kategori berita yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- =============================================================
         MODAL 1: Tambah Kategori
         ============================================================= -->
    <div
        x-show="addModal"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
        style="display: none;"
    >
        <div class="card p-6 sm:p-8 bg-white max-w-md w-full rounded-2xl shadow-2xl space-y-4" @click.away="addModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="font-heading font-bold text-lg text-village-primary">Tambah Kategori Baru</h3>
                <button @click="addModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.news-categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="label">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama" required class="input" placeholder="Misal: Pembangunan Desa">
                </div>

                <div>
                    <label class="label">Deskripsi Singkat (Opsional)</label>
                    <textarea name="deskripsi" rows="3" class="input" placeholder="Jelaskan cakupan topik kategori ini..."></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="addModal = false" class="btn bg-gray-100 text-gray-700 hover:bg-gray-200 text-xs py-2 px-3.5 rounded-lg">Batal</button>
                    <button type="submit" class="btn-primary text-xs py-2 px-4 rounded-lg">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

    <!-- =============================================================
         MODAL 2: Edit Kategori
         ============================================================= -->
    <div
        x-show="editModal"
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
        style="display: none;"
    >
        <div class="card p-6 sm:p-8 bg-white max-w-md w-full rounded-2xl shadow-2xl space-y-4" @click.away="editModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="font-heading font-bold text-lg text-village-primary">Ubah Kategori</h3>
                <button @click="editModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <form :action="'{{ url('/admin/kategori-berita') }}/' + activeCategory.id" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="label">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama" x-model="activeCategory.nama" required class="input">
                </div>

                <div>
                    <label class="label">Deskripsi Singkat</label>
                    <textarea name="deskripsi" x-model="activeCategory.deskripsi" rows="3" class="input"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false" class="btn bg-gray-100 text-gray-700 hover:bg-gray-200 text-xs py-2 px-3.5 rounded-lg">Batal</button>
                    <button type="submit" class="btn-primary text-xs py-2 px-4 rounded-lg">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- =============================================================
         MODAL 3: Konfirmasi Hapus
         ============================================================= -->
    <div
        x-show="deleteModal"
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
        style="display: none;"
    >
        <div class="card p-6 bg-white max-w-sm w-full rounded-2xl shadow-2xl text-center space-y-4" @click.away="deleteModal = false">
            <div class="w-12 h-12 mx-auto rounded-full bg-rose-100 text-rose-600 flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="font-heading font-bold text-lg text-village-primary">Hapus Kategori?</h3>
                <p class="text-xs text-village-muted mt-1">
                    Anda yakin ingin menghapus kategori <strong class="text-village-dark" x-text="activeCategory.nama"></strong>? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <form :action="'{{ url('/admin/kategori-berita') }}/' + activeCategory.id" method="POST" class="flex items-center justify-center gap-2 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" @click="deleteModal = false" class="btn bg-gray-100 text-gray-700 hover:bg-gray-200 text-xs py-2 px-3.5 rounded-lg">Batal</button>
                <button type="submit" class="btn bg-rose-600 hover:bg-rose-700 text-white text-xs py-2 px-4 rounded-lg">Ya, Hapus</button>
            </form>
        </div>
    </div>

</div>

@endsection
