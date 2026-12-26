@extends('layouts.admin')

@section('title', 'Tambah Lapak UMKM')
@section('page_title', 'Tambah Lapak UMKM')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.market-listings.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Tambah Lapak UMKM</h1>
    </div>

    <form method="POST" action="{{ route('admin.market-listings.store') }}" enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Usaha <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('nama_usaha') border-red-400 @enderror">
                    @error('nama_usaha') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('nama_pemilik') border-red-400 @enderror">
                    @error('nama_pemilik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="kategori" value="{{ old('kategori') }}" required
                           placeholder="cth: Kuliner, Kerajinan, Pertanian, Jasa"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('kategori') border-red-400 @enderror">
                    @error('kategori') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kontak WhatsApp <span class="text-red-500">*</span></label>
                    <input type="text" name="kontak_wa" value="{{ old('kontak_wa') }}" required placeholder="0812xxxxxxxx"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('kontak_wa') border-red-400 @enderror">
                    @error('kontak_wa') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Info Harga</label>
                    <input type="text" name="harga_info" value="{{ old('harga_info') }}" placeholder="cth: Mulai Rp 15.000"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Operasional / Buka</label>
                    <input type="text" name="jam_buka" value="{{ old('jam_buka') }}" placeholder="cth: Senin – Sabtu, 08.00 – 17.00 WIB"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Usaha</label>
                    <textarea name="deskripsi" rows="3" placeholder="Ceritakan profil singkat usaha..."
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Info & Daftar Produk</label>
                    <textarea name="info_produk" rows="4" placeholder="Contoh:&#10;- Ikan Asin Kering: Rp 40.000/kg&#10;- Kerupuk Ikan: Rp 15.000/bungkus"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('info_produk') }}</textarea>
                    <p class="text-xs text-gray-400 mt-1">Mendukung format poin (- item), **tebal**, *miring*, dan baris baru.</p>
                </div>
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4 pt-1">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Sampul</label>
                        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                               class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer @error('foto') border-red-400 @enderror">
                        <p class="text-xs text-gray-400 mt-1">Tampil di Beranda &amp; Daftar Lapak. Maks. 10 MB.</p>
                        @error('foto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Usaha / Toko <span class="text-xs text-gray-400 font-normal">(Bisa banyak)</span></label>
                        <input type="file" name="foto_usaha[]" multiple accept="image/jpeg,image/png,image/webp"
                               class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer @error('foto_usaha') border-red-400 @enderror">
                        <p class="text-xs text-gray-400 mt-1">Pilih 1 atau banyak foto (maks. 10 foto, 10 MB/foto).</p>
                        @error('foto_usaha') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        @error('foto_usaha.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Produk <span class="text-xs text-gray-400 font-normal">(Bisa banyak)</span></label>
                        <input type="file" name="foto_produk[]" multiple accept="image/jpeg,image/png,image/webp"
                               class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer @error('foto_produk') border-red-400 @enderror">
                        <p class="text-xs text-gray-400 mt-1">Pilih 1 atau banyak foto (maks. 10 foto, 10 MB/foto).</p>
                        @error('foto_produk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        @error('foto_produk.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1"
                               {{ old('is_published', '1') ? 'checked' : '' }}
                               class="w-4 h-4 text-village-primary rounded">
                        <span class="text-sm font-medium text-gray-700">Publikasikan lapak ini</span>
                    </label>
                </div>
            </div>
        </div>
        <div class="flex gap-3 justify-end">
            <a href="{{ route('admin.market-listings.index') }}"
               class="px-5 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
            <button type="submit"
                    class="px-5 py-2 bg-village-primary text-white rounded-lg text-sm font-medium hover:bg-village-secondary transition-colors">
                Simpan Lapak
            </button>
        </div>
    </form>
</div>
@endsection
