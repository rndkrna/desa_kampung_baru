@extends('layouts.admin')

@section('title', 'Buat Album Galeri Baru')
@section('page_title', 'Buat Album Galeri')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-village-muted hover:text-village-primary transition-colors mb-1">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Daftar Galeri</span>
            </a>
            <h2 class="font-heading font-extrabold text-xl text-village-primary">
                Album Dokumentasi Baru
            </h2>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs">
            <div class="flex items-center gap-10 MB-2 font-bold">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                <span>Periksa kembali isian formulir:</span>
            </div>
            <ul class="list-disc list-inside space-y-1 text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl border border-village-border p-6 shadow-xs space-y-5">
            <div>
                <label for="nama_album" class="block text-xs font-bold text-village-dark mb-1">
                    Nama Album Kegiatan <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nama_album" 
                       name="nama_album" 
                       value="{{ old('nama_album') }}"
                       required
                       placeholder="Contoh: Peringatan HUT RI ke-81 di Lapangan Desa"
                       class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-bold text-village-dark mb-1">
                    Deskripsi Singkat Album
                </label>
                <textarea id="deskripsi" 
                          name="deskripsi" 
                          rows="3"
                          placeholder="Ceritakan gambaran singkat kegiatan atau momentum dalam album ini..."
                          class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label for="foto_sampul" class="block text-xs font-bold text-village-dark mb-1">
                    Foto Sampul Utama Album (Maks 10MB, JPG/PNG/WebP)
                </label>
                <input type="file" 
                       id="foto_sampul" 
                       name="foto_sampul" 
                       accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-village-muted file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer">
                <p class="text-[10px] text-village-muted mt-1">Jika dikosongkan, sistem akan otomatis menggunakan foto pertama yang diunggah.</p>
            </div>

            <div class="pt-3 border-t border-village-border flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-village-dark block">Status Publikasi Album</span>
                    <span class="text-[11px] text-village-muted">Aktifkan agar album langsung dapat dinikmati warga di portal desa.</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" class="sr-only peer" {{ old('is_published', '1') == '1' ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-hidden rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-village-secondary"></div>
                </label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.galleries.index') }}" 
               class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-village-dark text-xs font-semibold rounded-xl transition-colors">
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-2.5 bg-village-primary hover:bg-village-secondary text-white text-xs font-bold rounded-xl shadow-sm transition-colors flex items-center gap-2">
                <i data-lucide="check" class="w-4 h-4"></i>
                <span>Buat Album & Lanjut Unggah Foto</span>
            </button>
        </div>
    </form>
</div>
@endsection
