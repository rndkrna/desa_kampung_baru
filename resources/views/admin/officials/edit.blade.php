@extends('layouts.admin')

@section('title', 'Edit Data: ' . $official->nama)
@section('page_title', 'Perbarui Data Aparatur')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.officials.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-village-muted hover:text-village-primary transition-colors mb-1">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Daftar Aparatur</span>
            </a>
            <h2 class="font-heading font-extrabold text-xl text-village-primary">
                Perbarui Data Aparatur & Lembaga
            </h2>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs">
            <div class="flex items-center gap-2 mb-2 font-bold">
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

    <form action="{{ route('admin.officials.update', $official) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl border border-village-border p-6 shadow-xs space-y-4">
            <!-- Nama Lengkap & Gelar -->
            <div>
                <label for="nama" class="block text-xs font-bold text-village-dark mb-1">
                    Nama Lengkap & Gelar <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="nama" 
                       name="nama" 
                       value="{{ old('nama', $official->nama) }}"
                       required
                       placeholder="Contoh: Dadan Ramdani, S.Pd."
                       class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
            </div>

            <!-- Jabatan & Kategori -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jabatan" class="block text-xs font-bold text-village-dark mb-1">
                        Nama Jabatan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="jabatan" 
                           name="jabatan" 
                           value="{{ old('jabatan', $official->jabatan) }}"
                           required
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                </div>

                <div>
                    <label for="kategori" class="block text-xs font-bold text-village-dark mb-1">
                        Kelompok Lembaga <span class="text-red-500">*</span>
                    </label>
                    <select id="kategori" 
                            name="kategori" 
                            required
                            class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                        <option value="perangkat" {{ old('kategori', $official->kategori) === 'perangkat' ? 'selected' : '' }}>Perangkat Desa (Pamong)</option>
                        <option value="bpd" {{ old('kategori', $official->kategori) === 'bpd' ? 'selected' : '' }}>Badan Permusyawaratan Desa (BPD)</option>
                        <option value="lpm" {{ old('kategori', $official->kategori) === 'lpm' ? 'selected' : '' }}>Lembaga Pemberdayaan Masyarakat (LPM)</option>
                        <option value="pkk" {{ old('kategori', $official->kategori) === 'pkk' ? 'selected' : '' }}>Tim Penggerak PKK</option>
                        <option value="rtrw" {{ old('kategori', $official->kategori) === 'rtrw' ? 'selected' : '' }}>Pengurus RT / RW</option>
                    </select>
                </div>
            </div>

            <!-- NIP & Urutan Tampil -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nip" class="block text-xs font-bold text-village-dark mb-1">
                        NIP / Nomor Induk Aparatur
                    </label>
                    <input type="text" 
                           id="nip" 
                           name="nip" 
                           value="{{ old('nip', $official->nip) }}"
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent font-mono">
                </div>

                <div>
                    <label for="urutan_tampil" class="block text-xs font-bold text-village-dark mb-1">
                        Nomor Urutan Tampil
                    </label>
                    <input type="number" 
                           id="urutan_tampil" 
                           name="urutan_tampil" 
                           value="{{ old('urutan_tampil', $official->urutan_tampil) }}"
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                </div>
            </div>

            <!-- Periode Menjabat -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="periode_mulai" class="block text-xs font-bold text-village-dark mb-1">
                        Tahun Mulai Menjabat
                    </label>
                    <input type="text" 
                           id="periode_mulai" 
                           name="periode_mulai" 
                           value="{{ old('periode_mulai', $official->periode_mulai) }}"
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                </div>

                <div>
                    <label for="periode_selesai" class="block text-xs font-bold text-village-dark mb-1">
                        Tahun Selesai Masa Jabatan
                    </label>
                    <input type="text" 
                           id="periode_selesai" 
                           name="periode_selesai" 
                           value="{{ old('periode_selesai', $official->periode_selesai) }}"
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                </div>
            </div>

            <!-- Pas Foto -->
            <div>
                <label for="foto" class="block text-xs font-bold text-village-dark mb-1">
                    Ganti Pas Foto (Biarkan kosong jika tidak diubah)
                </label>
                <div class="flex items-center gap-4 mb-3">
                    <div class="w-16 h-20 rounded-xl bg-village-border/50 border border-village-border overflow-hidden shrink-0">
                        <img src="{{ $official->foto_url }}" alt="{{ $official->nama }}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1">
                        <input type="file" 
                               id="foto" 
                               name="foto" 
                               accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-xs text-village-muted file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- Status Aktif Toggle -->
            <div class="pt-3 border-t border-village-border flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-village-dark block">Status Aktif Menjabat</span>
                    <span class="text-[11px] text-village-muted">Aparatur berstatus aktif akan ditampilkan di bagan pemerintahan portal publik.</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $official->is_active) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-hidden rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-village-secondary"></div>
                </label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.officials.index') }}" 
               class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-village-dark text-xs font-semibold rounded-xl transition-colors">
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-2.5 bg-village-primary hover:bg-village-secondary text-white text-xs font-bold rounded-xl shadow-sm transition-colors flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>
@endsection
