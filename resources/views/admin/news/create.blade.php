@extends('layouts.admin')

@section('title', 'Tulis Berita Baru')
@section('page_title', 'Tulis Berita Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    imagePreview: null,
    handleImageChange(e) {
        const file = e.target.files[0];
        if (file) {
            this.imagePreview = URL.createObjectURL(file);
        }
    }
}">
    <!-- Header & Navigasi Balik -->
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-village-muted hover:text-village-primary transition-colors mb-1">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Daftar Berita</span>
            </a>
            <h2 class="font-heading font-extrabold text-xl text-village-primary">
                Publikasikan Warta atau Kabar Desa
            </h2>
        </div>
    </div>

    <!-- Error Validation Alert -->
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs">
            <div class="flex items-center gap-10 MB-2 font-bold">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                <span>Terdapat kesalahan pengisian formulir:</span>
            </div>
            <ul class="list-disc list-inside space-y-1 text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulir Tambah Berita -->
    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri / Utama (2 Kolom) -->
            <div class="lg:col-span-2 space-y-5">
                <div class="bg-white rounded-2xl border border-village-border p-5 shadow-xs space-y-4">
                    <!-- Judul Berita -->
                    <div>
                        <label for="judul" class="block text-xs font-bold text-village-dark mb-1">
                            Judul Berita / Artikel <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="judul" 
                               name="judul" 
                               value="{{ old('judul') }}"
                               required
                               placeholder="Contoh: Musyawarah Perencanaan Pembangunan Desa Tahun 2026 Sukses Digelar"
                               class="w-full text-sm rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>

                    <!-- Ringkasan Singkat -->
                    <div>
                        <label for="ringkasan" class="block text-xs font-bold text-village-dark mb-1">
                            Ringkasan Singkat (Lead / Excerpt)
                        </label>
                        <textarea id="ringkasan" 
                                  name="ringkasan" 
                                  rows="3"
                                  placeholder="Ringkasan 1-2 kalimat pengantar yang akan tampil pada kartu cuplikan berita..."
                                  class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">{{ old('ringkasan') }}</textarea>
                        <p class="text-[10px] text-village-muted mt-1">Opsional. Maksimal 255 karakter.</p>
                    </div>

                    <!-- Isi Berita Lengkap -->
                    <div>
                        <label for="isi" class="block text-xs font-bold text-village-dark mb-1">
                            Isi Konten Berita Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea id="isi" 
                                  name="isi" 
                                  rows="14"
                                  required
                                  placeholder="Tuliskan berita lengkap, susunan acara, narasumber, dan informasi penting lainnya (minimal 20 karakter)..."
                                  class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent leading-relaxed">{{ old('isi') }}</textarea>
                    </div>
                </div>

                <!-- Foto Utama -->
                <div class="bg-white rounded-2xl border border-village-border p-5 shadow-xs space-y-4">
                    <h3 class="font-heading font-bold text-sm text-village-primary flex items-center gap-2">
                        <i data-lucide="image" class="w-4 h-4 text-village-secondary"></i>
                        <span>Foto Sampul Berita</span>
                    </h3>

                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">
                            Unggah Foto Utama (Max 10 MB: JPG, PNG, WEBP)
                        </label>
                        <div class="mt-2 flex flex-col sm:flex-row items-center gap-4">
                            <!-- Preview Box -->
                            <div class="w-36 h-24 rounded-xl border-2 border-dashed border-village-border bg-village-bg overflow-hidden flex items-center justify-center shrink-0 relative">
                                <template x-if="imagePreview">
                                    <img :src="imagePreview" alt="Pratinjau" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!imagePreview">
                                    <div class="text-center p-2">
                                        <i data-lucide="image" class="w-6 h-6 text-village-muted mx-auto"></i>
                                        <span class="text-[10px] text-village-muted block mt-1">Belum ada foto</span>
                                    </div>
                                </template>
                            </div>

                            <!-- File Input -->
                            <div class="flex-1 w-full">
                                <input type="file" 
                                       id="foto_utama" 
                                       name="foto_utama" 
                                       accept="image/jpeg,image/png,image/webp"
                                       @change="handleImageChange"
                                       class="block w-full text-xs text-village-muted file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer">
                                <p class="text-[10px] text-village-muted mt-1.5">Gunakan gambar rasio 16:9 beresolusi tajam untuk kartu dan header artikel.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan / Sidebar Pengaturan (1 Kolom) -->
            <div class="space-y-5">
                <div class="bg-white rounded-2xl border border-village-border p-5 shadow-xs space-y-4">
                    <h3 class="font-heading font-bold text-sm text-village-primary flex items-center gap-2 pb-2 border-b border-village-border">
                        <i data-lucide="settings-2" class="w-4 h-4 text-village-secondary"></i>
                        <span>Pengaturan Publikasi</span>
                    </h3>

                    <!-- Kategori Berita -->
                    <div>
                        <label for="news_category_id" class="block text-xs font-bold text-village-dark mb-1">
                            Kategori Berita <span class="text-red-500">*</span>
                        </label>
                        <select id="news_category_id" 
                                name="news_category_id" 
                                required
                                class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('news_category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Berita -->
                    <div>
                        <label for="status" class="block text-xs font-bold text-village-dark mb-1">
                            Status Publikasi <span class="text-red-500">*</span>
                        </label>
                        <select id="status" 
                                name="status" 
                                required
                                class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                            <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>
                                Terbitkan Langsung (Published)
                            </option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>
                                Simpan sebagai Draf (Draft)
                            </option>
                            <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>
                                Diarsipkan (Archived)
                            </option>
                        </select>
                    </div>

                    <!-- Tanggal Publikasi -->
                    <div>
                        <label for="published_at" class="block text-xs font-bold text-village-dark mb-1">
                            Waktu Publikasi
                        </label>
                        <input type="datetime-local" 
                               id="published_at" 
                               name="published_at" 
                               value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
                               class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                        <p class="text-[10px] text-village-muted mt-1">Kosongkan atau atur waktu mendatang jika ingin menjadwalkan.</p>
                    </div>

                    <!-- Tombol Aksi Simpan -->
                    <div class="pt-3 border-t border-village-border flex flex-col gap-2">
                        <button type="submit" 
                                class="w-full py-2.5 px-4 bg-village-primary hover:bg-village-secondary text-white text-xs font-bold rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Simpan & Publikasikan</span>
                        </button>
                        <a href="{{ route('admin.news.index') }}" 
                           class="w-full py-2 px-4 bg-gray-100 hover:bg-gray-200 text-village-dark text-xs font-semibold rounded-xl text-center transition-colors">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
