@extends('layouts.admin')

@section('title', 'Edit Lapak — ' . $marketListing->nama_usaha)
@section('page_title', 'Edit Lapak UMKM')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.market-listings.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Edit Lapak UMKM</h1>
    </div>

    <form method="POST" action="{{ route('admin.market-listings.update', $marketListing) }}" enctype="multipart/form-data"
          class="space-y-6">
        @csrf @method('PUT')
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Usaha <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $marketListing->nama_usaha) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('nama_usaha') border-red-400 @enderror">
                    @error('nama_usaha') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $marketListing->nama_pemilik) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('nama_pemilik') border-red-400 @enderror">
                    @error('nama_pemilik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <input type="text" name="kategori" value="{{ old('kategori', $marketListing->kategori) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('kategori') border-red-400 @enderror">
                    @error('kategori') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kontak WhatsApp <span class="text-red-500">*</span></label>
                    <input type="text" name="kontak_wa" value="{{ old('kontak_wa', $marketListing->kontak_wa) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('kontak_wa') border-red-400 @enderror">
                    @error('kontak_wa') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Info Harga</label>
                    <input type="text" name="harga_info" value="{{ old('harga_info', $marketListing->harga_info) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $marketListing->alamat) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jam Operasional / Buka</label>
                    <input type="text" name="jam_buka" value="{{ old('jam_buka', $marketListing->jam_buka) }}" placeholder="cth: Senin – Sabtu, 08.00 – 17.00 WIB"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Usaha</label>
                    <textarea name="deskripsi" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('deskripsi', $marketListing->deskripsi) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Info & Daftar Produk</label>
                    <textarea name="info_produk" rows="4" placeholder="Contoh:&#10;- Ikan Asin Kering: Rp 40.000/kg&#10;- Kerupuk Ikan: Rp 15.000/bungkus"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('info_produk', $marketListing->info_produk) }}</textarea>
                    <p class="text-xs text-gray-400 mt-1">Mendukung format poin (- item), **tebal**, *miring*, dan baris baru.</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Moderasi</label>
                    <input type="text" name="moderasi_catatan" value="{{ old('moderasi_catatan', $marketListing->moderasi_catatan) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto Produk Utama</label>
                    @if($marketListing->foto)
                    <div class="mb-3">
                        <img src="{{ Storage::url($marketListing->foto) }}" alt="Foto produk saat ini"
                             class="w-24 h-24 object-cover rounded-lg border">
                        <p class="text-xs text-gray-400 mt-1">Foto produk saat ini</p>
                    </div>
                    @endif
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer @error('foto') border-red-400 @enderror">
                    <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengganti. Maks. 10 MB.</p>
                    @error('foto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto Usaha / Toko</label>
                    @if($marketListing->foto_usaha)
                    <div class="mb-3">
                        <img src="{{ Storage::url($marketListing->foto_usaha) }}" alt="Foto usaha saat ini"
                             class="w-24 h-24 object-cover rounded-lg border">
                        <p class="text-xs text-gray-400 mt-1">Foto usaha saat ini</p>
                    </div>
                    @endif
                    <input type="file" name="foto_usaha" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer @error('foto_usaha') border-red-400 @enderror">
                    <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengganti. Maks. 10 MB.</p>
                    @error('foto_usaha') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1"
                               {{ old('is_published', $marketListing->is_published) ? 'checked' : '' }}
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
                Perbarui Lapak
            </button>
        </div>
    </form>
</div>
@endsection
