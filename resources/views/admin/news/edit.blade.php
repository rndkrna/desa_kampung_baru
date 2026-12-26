@extends('layouts.admin')

@section('title', 'Edit Berita: ' . $news->judul)
@section('page_title', 'Perbarui Berita')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    imagePreview: '{{ $news->foto_utama ? asset('storage/' . $news->foto_utama) : '' }}',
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
                Perbarui Berita / Artikel
            </h2>
        </div>

        @if($news->status === 'published')
            <a href="{{ route('news.show', $news->slug) }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-blue-600 hover:text-blue-800 font-semibold">
                <span>Lihat Versi Publik</span>
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            </a>
        @endif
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

    <!-- Formulir Edit Berita -->
    <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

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
                               value="{{ old('judul', $news->judul) }}"
                               required
                               placeholder="Masukkan judul berita"
                               class="w-full text-sm rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>

                    <!-- Slug (Preview Read-only) -->
                    <div>
                        <label class="block text-[11px] font-medium text-village-muted mb-1">
                            Tautan Slug (URL Portal)
                        </label>
                        <div class="px-3 py-1.5 rounded-xl bg-village-bg border border-village-border text-xs text-village-muted font-mono break-all">
                            /berita/{{ $news->slug }}
                        </div>
                    </div>

                    <!-- Ringkasan Singkat -->
                    <div>
                        <label for="ringkasan" class="block text-xs font-bold text-village-dark mb-1">
                            Ringkasan Singkat (Lead / Excerpt)
                        </label>
                        <textarea id="ringkasan" 
                                  name="ringkasan" 
                                  rows="3"
                                  placeholder="Ringkasan 1-2 kalimat pengantar..."
                                  class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">{{ old('ringkasan', $news->ringkasan) }}</textarea>
                    </div>

                    <!-- Isi Konten Lengkap -->
                    <div>
                        <label for="isi" class="block text-xs font-bold text-village-dark mb-1">
                            Isi Konten Berita Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea id="isi" 
                                  name="isi" 
                                  rows="14"
                                  required
                                  placeholder="Tuliskan berita lengkap (minimal 20 karakter)..."
                                  class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent leading-relaxed">{{ old('isi', \App\Helpers\HtmlSanitizer::toPlainText($news->isi)) }}</textarea>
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
                            Ganti Foto Utama (Biarkan kosong jika tidak ingin mengubah)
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
                                <p class="text-[10px] text-village-muted mt-1.5">Maks 10 MB (JPG, PNG, WEBP). Foto baru akan menggantikan foto lama secara otomatis.</p>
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
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('news_category_id', $news->news_category_id) == $cat->id ? 'selected' : '' }}>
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
                            <option value="published" {{ old('status', $news->status) === 'published' ? 'selected' : '' }}>
                                Terbitkan Langsung (Published)
                            </option>
                            <option value="draft" {{ old('status', $news->status) === 'draft' ? 'selected' : '' }}>
                                Simpan sebagai Draf (Draft)
                            </option>
                            <option value="archived" {{ old('status', $news->status) === 'archived' ? 'selected' : '' }}>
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
                               value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}"
                               class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>

                    <!-- Statistik Baca -->
                    <div class="p-3 rounded-xl bg-village-bg border border-village-border text-xs text-village-muted space-y-1">
                        <div class="flex justify-between">
                            <span>Total Pembaca:</span>
                            <span class="font-bold text-village-dark">{{ number_format($news->views) }} kali</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Dibuat pada:</span>
                            <span class="font-medium text-village-dark">{{ $news->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>

                    <!-- Tombol Aksi Simpan -->
                    <div class="pt-3 border-t border-village-border flex flex-col gap-2">
                        <button type="submit" 
                                class="w-full py-2.5 px-4 bg-village-primary hover:bg-village-secondary text-white text-xs font-bold rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            <span>Simpan Perubahan</span>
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
