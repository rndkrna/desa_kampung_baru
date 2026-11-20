@extends('layouts.admin')

@section('title', 'Kelola Galeri Foto')
@section('page_title', 'Galeri Kegiatan & Dokumentasi')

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
                Album Dokumentasi Kegiatan
            </h2>
            <p class="text-xs text-village-muted mt-0.5">
                Dokumentasikan pembangunan, perayaan hari besar, dan kegiatan kemasyarakatan.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.galleries.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-village-primary hover:bg-village-secondary text-white text-xs font-semibold rounded-xl shadow-sm transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Buat Album Baru</span>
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

    <!-- Grid Album -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($galleries as $gallery)
            <div class="bg-white rounded-2xl border border-village-border overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    <!-- Foto Sampul Album -->
                    <div class="relative aspect-4/3 bg-village-bg overflow-hidden group">
                        <img src="{{ $gallery->foto_sampul_url }}" 
                             alt="{{ $gallery->nama_album }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        
                        <!-- Badge Jumlah Foto -->
                        <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-village-dark/80 text-white backdrop-blur-xs flex items-center gap-1.5 shadow-sm">
                            <i data-lucide="image" class="w-3 h-3 text-village-accent"></i>
                            <span>{{ $gallery->items_count }} Foto</span>
                        </span>

                        <!-- Badge Status -->
                        <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-md text-[9px] font-semibold {{ $gallery->is_published ? 'bg-emerald-500 text-white' : 'bg-gray-700 text-gray-200' }}">
                            {{ $gallery->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>

                    <!-- Judul & Deskripsi -->
                    <div class="p-4">
                        <h3 class="font-heading font-bold text-sm text-village-dark line-clamp-1">
                            {{ $gallery->nama_album }}
                        </h3>
                        <p class="text-xs text-village-muted line-clamp-2 mt-1">
                            {{ $gallery->deskripsi ?: 'Tidak ada keterangan album.' }}
                        </p>
                        <span class="text-[10px] text-village-muted/70 block mt-2">
                            Dibuat {{ $gallery->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>

                <!-- Footer Aksi -->
                <div class="p-3 bg-village-bg/50 border-t border-village-border flex items-center justify-between gap-2">
                    <a href="{{ route('admin.galleries.show', $gallery) }}" 
                       class="flex-1 py-1.5 px-3 bg-village-primary hover:bg-village-secondary text-white text-[11px] font-bold rounded-xl text-center transition-colors flex items-center justify-center gap-1.5 shadow-xs">
                        <i data-lucide="images" class="w-3.5 h-3.5"></i>
                        <span>Kelola Foto</span>
                    </a>

                    <a href="{{ route('admin.galleries.edit', $gallery) }}" 
                       title="Edit Info Album"
                       class="p-2 bg-white border border-village-border text-village-dark hover:bg-village-bg rounded-xl transition-colors">
                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                    </a>

                    <button type="button" 
                            @click="openDelete('{{ route('admin.galleries.destroy', $gallery) }}', '{{ addslashes($gallery->nama_album) }}')"
                            title="Hapus Album"
                            class="p-2 bg-white border border-village-border text-red-500 hover:bg-red-50 rounded-xl transition-colors">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 bg-white rounded-2xl border border-village-border text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-village-bg flex items-center justify-center mb-3">
                    <i data-lucide="image" class="w-6 h-6 text-village-muted"></i>
                </div>
                <p class="text-sm font-semibold text-village-dark">Belum ada album galeri</p>
                <p class="text-xs text-village-muted mt-0.5">Buat album kegiatan desa dan unggah dokumentasi fotonya.</p>
                <a href="{{ route('admin.galleries.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-village-primary text-white text-xs font-semibold rounded-xl hover:bg-village-secondary">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Buat Album Pertama</span>
                </a>
            </div>
        @endforelse
    </div>

    @if($galleries->hasPages())
        <div class="p-4 bg-white rounded-2xl border border-village-border">
            {{ $galleries->links() }}
        </div>
    @endif

    <!-- Modal Hapus Album -->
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
                        <h3 class="font-heading font-bold text-sm text-village-dark">Hapus Album Galeri?</h3>
                        <p class="text-xs text-village-muted">Seluruh foto di dalam album ini juga akan ikut terhapus permanen.</p>
                    </div>
                </div>

                <p class="text-xs text-village-dark bg-village-bg p-3 rounded-xl border border-village-border mb-6">
                    Album: <strong x-text="deleteTitle"></strong>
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
                        Ya, Hapus Album
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
