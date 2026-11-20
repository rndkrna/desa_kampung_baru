@extends('layouts.admin')

@section('title', 'Kelola Foto: ' . $gallery->nama_album)
@section('page_title', 'Kelola Foto Album')

@section('content')
<div class="space-y-6">
    <!-- Header Album Info & Navigasi -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-village-muted hover:text-village-primary transition-colors mb-1">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Daftar Album</span>
            </a>
            <h2 class="font-heading font-extrabold text-xl text-village-primary flex items-center gap-2">
                <span>{{ $gallery->nama_album }}</span>
                <span class="text-xs px-2.5 py-0.5 rounded-full bg-village-bg border border-village-border text-village-muted font-normal">
                    {{ $gallery->items->count() }} Foto Tersimpan
                </span>
            </h2>
            <p class="text-xs text-village-muted mt-0.5">
                {{ $gallery->deskripsi ?: 'Tidak ada deskripsi album.' }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if($gallery->is_published)
                <a href="{{ route('gallery.show', $gallery->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white border border-village-border text-blue-600 hover:bg-blue-50 text-xs font-semibold rounded-xl transition-colors">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    <span>Lihat di Portal</span>
                </a>
            @endif
            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white border border-village-border text-village-dark hover:bg-village-bg text-xs font-semibold rounded-xl transition-colors">
                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                <span>Edit Info Album</span>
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

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
            <div class="flex items-center gap-2 mb-1 font-bold">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                <span>Terjadi kendala saat mengunggah foto:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Card Form Upload Multiple Foto -->
    <div class="bg-white rounded-2xl border border-village-border p-5 shadow-xs" x-data="{ filesCount: 0 }">
        <h3 class="font-heading font-bold text-sm text-village-primary flex items-center gap-2 mb-1">
            <i data-lucide="upload-cloud" class="w-4 h-4 text-village-secondary"></i>
            <span>Unggah Foto Baru ke Album Ini</span>
        </h3>
        <p class="text-xs text-village-muted mb-4">
            Anda dapat memilih hingga <strong>10 foto sekaligus</strong>. Format: JPG, PNG, atau WebP (maksimal 2MB per foto).
        </p>

        <form action="{{ route('admin.galleries.upload-photos', $gallery) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-3">
            @csrf
            <div class="flex-1 w-full">
                <input type="file" 
                       name="photos[]" 
                       multiple 
                       required
                       accept="image/jpeg,image/png,image/webp"
                       @change="filesCount = $el.files.length"
                       class="block w-full text-xs text-village-muted file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer border border-village-border rounded-xl">
            </div>
            <button type="submit" 
                    class="w-full sm:w-auto px-5 py-2.5 bg-village-primary hover:bg-village-secondary text-white text-xs font-bold rounded-xl shadow-xs transition-colors shrink-0 flex items-center justify-center gap-2">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span>Unggah Foto</span>
                <span x-show="filesCount > 0" x-text="'(' + filesCount + ')'" class="text-emerald-200"></span>
            </button>
        </form>
    </div>

    <!-- Grid Foto Dokumentasi dalam Album -->
    <div class="bg-white rounded-2xl border border-village-border p-6 shadow-xs">
        <h3 class="font-heading font-bold text-sm text-village-primary mb-4 flex items-center justify-between">
            <span>Daftar Foto Dokumentasi (Urutan Tampil)</span>
            <span class="text-xs font-normal text-village-muted">Gunakan tombol panah untuk memindahkan urutan foto</span>
        </h3>

        @if($gallery->items->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($gallery->items as $idx => $photo)
                    <div class="bg-village-bg/60 rounded-xl border border-village-border p-3 flex flex-col justify-between space-y-3">
                        <!-- Pratinjau Foto -->
                        <div class="relative aspect-4/3 rounded-lg overflow-hidden bg-gray-200">
                            <img src="{{ $photo->foto_url }}" 
                                 alt="Dokumentasi" 
                                 class="w-full h-full object-cover">
                            <span class="absolute top-2 left-2 px-1.5 py-0.5 rounded text-[10px] font-bold bg-village-dark/80 text-white">
                                #{{ $idx + 1 }}
                            </span>
                        </div>

                        <!-- Form Inline Update Keterangan (Caption) -->
                        <form action="{{ route('admin.galleries.photos.caption', [$gallery, $photo]) }}" method="POST" class="space-y-1">
                            @csrf
                            @method('PATCH')
                            <label class="block text-[10px] font-bold text-village-muted">Keterangan Foto</label>
                            <div class="flex items-center gap-1">
                                <input type="text" 
                                       name="caption" 
                                       value="{{ $photo->caption }}" 
                                       placeholder="Tulis caption..."
                                       class="flex-1 text-[11px] py-1 px-2 rounded-lg border-village-border focus:ring-village-accent focus:border-village-accent">
                                <button type="submit" 
                                        title="Simpan keterangan"
                                        class="p-1.5 bg-village-primary text-white hover:bg-village-secondary rounded-lg transition-colors">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </form>

                        <!-- Baris Aksi: Geser Urutan & Hapus -->
                        <div class="pt-2 border-t border-village-border flex items-center justify-between">
                            <div class="flex items-center gap-1">
                                <!-- Geser Ke Atas / Kiri -->
                                <form action="{{ route('admin.galleries.photos.move', [$gallery, $photo]) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" 
                                            {{ $loop->first ? 'disabled' : '' }}
                                            title="Geser ke urutan sebelumnya"
                                            class="p-1 rounded bg-white border border-village-border text-village-dark hover:bg-village-bg disabled:opacity-30 disabled:cursor-not-allowed">
                                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>

                                <!-- Geser Ke Bawah / Kanan -->
                                <form action="{{ route('admin.galleries.photos.move', [$gallery, $photo]) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" 
                                            {{ $loop->last ? 'disabled' : '' }}
                                            title="Geser ke urutan setelahnya"
                                            class="p-1 rounded bg-white border border-village-border text-village-dark hover:bg-village-bg disabled:opacity-30 disabled:cursor-not-allowed">
                                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Tombol Hapus Foto -->
                            <form action="{{ route('admin.galleries.photos.destroy', [$gallery, $photo]) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        title="Hapus foto ini"
                                        class="p-1 rounded text-red-500 hover:bg-red-50 transition-colors">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="py-12 text-center text-village-muted">
                <div class="w-12 h-12 mx-auto rounded-full bg-village-bg flex items-center justify-center mb-2">
                    <i data-lucide="image-plus" class="w-6 h-6 text-village-muted"></i>
                </div>
                <p class="text-sm font-semibold text-village-dark">Belum ada foto dalam album ini</p>
                <p class="text-xs text-village-muted mt-0.5">Gunakan formulir di atas untuk mengunggah kumpulan foto dokumentasi.</p>
            </div>
        @endif
    </div>
</div>
@endsection
