@extends('layouts.admin')

@section('title', 'Edit Agenda: ' . $event->judul)
@section('page_title', 'Perbarui Agenda Kegiatan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-village-muted hover:text-village-primary transition-colors mb-1">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Jadwal Agenda</span>
            </a>
            <h2 class="font-heading font-extrabold text-xl text-village-primary">
                Perbarui Agenda Kegiatan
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

    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl border border-village-border p-6 shadow-xs space-y-5">
            <!-- Judul Kegiatan -->
            <div>
                <label for="judul" class="block text-xs font-bold text-village-dark mb-1">
                    Nama Kegiatan / Agenda <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="judul" 
                       name="judul" 
                       value="{{ old('judul', $event->judul) }}"
                       required
                       placeholder="Contoh: Musyawarah Dusun Persiapan Musrenbangdes"
                       class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
            </div>

            <!-- Lokasi & Penyelenggara -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="lokasi" class="block text-xs font-bold text-village-dark mb-1">
                        Lokasi / Tempat Acara <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="lokasi" 
                           name="lokasi" 
                           value="{{ old('lokasi', $event->lokasi) }}"
                           required
                           placeholder="Contoh: Balai Pertemuan Dusun 01"
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                </div>

                <div>
                    <label for="penyelenggara" class="block text-xs font-bold text-village-dark mb-1">
                        Penyelenggara / Panitia
                    </label>
                    <input type="text" 
                           id="penyelenggara" 
                           name="penyelenggara" 
                           value="{{ old('penyelenggara', $event->penyelenggara) }}"
                           placeholder="Contoh: Tim Penggerak PKK"
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                </div>
            </div>

            <!-- Tanggal Mulai & Selesai -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_mulai" class="block text-xs font-bold text-village-dark mb-1">
                        Tanggal Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           id="tanggal_mulai" 
                           name="tanggal_mulai" 
                           value="{{ old('tanggal_mulai', $event->tanggal_mulai ? $event->tanggal_mulai->format('Y-m-d') : '') }}"
                           required
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-xs font-bold text-village-dark mb-1">
                        Tanggal Selesai (Jika Berlangsung > 1 Hari)
                    </label>
                    <input type="date" 
                           id="tanggal_selesai" 
                           name="tanggal_selesai" 
                           value="{{ old('tanggal_selesai', $event->tanggal_selesai ? $event->tanggal_selesai->format('Y-m-d') : '') }}"
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                </div>
            </div>

            <!-- Jam Mulai & Selesai -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jam_mulai" class="block text-xs font-bold text-village-dark mb-1">
                        Waktu Mulai
                    </label>
                    <input type="time" 
                           id="jam_mulai" 
                           name="jam_mulai" 
                           value="{{ old('jam_mulai', $event->jam_mulai ? substr($event->jam_mulai, 0, 5) : '') }}"
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                </div>

                <div>
                    <label for="jam_selesai" class="block text-xs font-bold text-village-dark mb-1">
                        Waktu Selesai (Opsional)
                    </label>
                    <input type="time" 
                           id="jam_selesai" 
                           name="jam_selesai" 
                           value="{{ old('jam_selesai', $event->jam_selesai ? substr($event->jam_selesai, 0, 5) : '') }}"
                           class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                </div>
            </div>

            <!-- Deskripsi Acara -->
            <div>
                <label for="deskripsi" class="block text-xs font-bold text-village-dark mb-1">
                    Deskripsi / Susunan Acara
                </label>
                <textarea id="deskripsi" 
                          name="deskripsi" 
                          rows="4"
                          placeholder="Jelaskan tujuan kegiatan, susunan acara, pakaian, dll..."
                          class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">{{ old('deskripsi', $event->deskripsi) }}</textarea>
            </div>

            <!-- Foto Pamflet / Poster Saat Ini & Ganti -->
            <div>
                <label for="foto" class="block text-xs font-bold text-village-dark mb-1">
                    Pamflet / Foto Brosur (Biarkan kosong jika tidak diubah)
                </label>
                @if($event->foto)
                    <div class="mb-3 flex items-center gap-3 p-2 bg-village-bg rounded-xl border border-village-border max-w-sm">
                        <img src="{{ asset('storage/' . $event->foto) }}" alt="Poster" class="w-16 h-12 object-cover rounded-lg">
                        <span class="text-[11px] text-village-muted">Poster tersimpan</span>
                    </div>
                @endif
                <input type="file" 
                       id="foto" 
                       name="foto" 
                       accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-village-muted file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer">
            </div>

            <!-- Status Publikasi Toggle -->
            <div class="pt-3 border-t border-village-border flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-village-dark block">Publikasikan Langsung ke Portal</span>
                    <span class="text-[11px] text-village-muted">Jika aktif, kegiatan akan langsung dapat dilihat oleh masyarakat.</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" class="sr-only peer" {{ old('is_published', $event->is_published) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-hidden rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-village-secondary"></div>
                </label>
            </div>
        </div>

        <!-- Tombol Simpan -->
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.events.index') }}" 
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
