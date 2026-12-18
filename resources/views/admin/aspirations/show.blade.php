@extends('layouts.admin')

@section('title', 'Detail Aspirasi — ' . $aspiration->nomor_referensi)
@section('page_title', 'Detail Aspirasi')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.aspirations.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Aspirasi</h1>
            <p class="text-sm font-mono text-gray-500">{{ $aspiration->nomor_referensi }}</p>
        </div>
    </div>

    @php
        $statusLabels = [
            'baru'     => 'Baru',
            'ditinjau' => 'Ditinjau',
            'diproses' => 'Sedang Diproses',
            'selesai'  => 'Selesai',
        ];
    @endphp

    {{-- Aspirasi Detail --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        <div class="flex items-start justify-between gap-4">
            <h2 class="text-lg font-semibold text-gray-900">{{ $aspiration->judul }}</h2>
            <span class="flex-shrink-0 inline-flex px-3 py-1 rounded-full text-sm font-medium {{ $aspiration->status_badge_color }}">
                {{ $aspiration->status_label }}
            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Pengirim</p>
                <p class="font-medium text-gray-800 mt-1">{{ $aspiration->display_name }}</p>
            </div>
            @if($aspiration->kontak)
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Kontak</p>
                <p class="font-medium text-gray-800 mt-1">{{ $aspiration->kontak }}</p>
            </div>
            @endif
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Kategori</p>
                <p class="font-medium text-gray-800 mt-1">{{ $aspiration->kategori ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Tanggal Masuk</p>
                <p class="font-medium text-gray-800 mt-1">{{ $aspiration->created_at->format('d F Y, H:i') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Anonim</p>
                <p class="font-medium text-gray-800 mt-1">{{ $aspiration->is_anonim ? 'Ya' : 'Tidak' }}</p>
            </div>
        </div>

        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Isi Aspirasi</p>
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $aspiration->isi }}</div>
        </div>

        @if($aspiration->lampiran_url)
        @php
            $ext = strtolower(pathinfo((string) $aspiration->path_lampiran, PATHINFO_EXTENSION));
            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
        @endphp
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Lampiran Warga</p>
            <div class="p-3 bg-gray-50 rounded-lg border space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm text-gray-700 truncate">{{ basename($aspiration->path_lampiran) }}</span>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ $aspiration->lampiran_url }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1 text-xs text-blue-600 hover:underline font-medium">
                            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                            <span>Pratinjau</span>
                        </a>
                        <a href="{{ $aspiration->lampiran_url }}" download
                           class="inline-flex items-center gap-1 text-xs text-village-secondary hover:underline font-medium">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            <span>Download</span>
                        </a>
                    </div>
                </div>
                @if($isImage)
                <a href="{{ $aspiration->lampiran_url }}" target="_blank" rel="noopener noreferrer" class="block">
                    <img src="{{ $aspiration->lampiran_url }}"
                         alt="Lampiran Aspirasi {{ $aspiration->nomor_referensi }}"
                         class="max-h-72 rounded-lg border border-gray-200 bg-white object-contain">
                </a>
                @endif
            </div>
        </div>
        @endif

        @if($aspiration->respon_publik)
        <div class="border-t pt-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Tanggapan Publik</p>
            <div class="bg-village-primary/5 border border-village-primary/20 rounded-lg p-4 text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $aspiration->respon_publik }}</div>
        </div>
        @endif
    </div>

    {{-- Form Respon --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-4">Tanggapi Aspirasi</h3>

        <form method="POST" action="{{ route('admin.aspirations.update', $aspiration) }}" class="space-y-4">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Ubah Status <span class="text-red-500">*</span></label>
                    <select id="status" name="status" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                        @foreach($statusLabels as $key => $label)
                        <option value="{{ $key }}" {{ $aspiration->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="respon_publik" class="block text-sm font-medium text-gray-700 mb-1">Tanggapan Publik (ditampilkan ke warga)</label>
                <textarea id="respon_publik" name="respon_publik" rows="4"
                          placeholder="Tulis balasan atau keterangan tindak lanjut untuk warga..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('respon_publik', $aspiration->respon_publik) }}</textarea>
                @error('respon_publik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="catatan_internal" class="block text-sm font-medium text-gray-700 mb-1">Catatan Internal Staf (opsional, tidak tampil publik)</label>
                <textarea id="catatan_internal" name="catatan_internal" rows="3"
                          placeholder="Catatan koordinasi internal perangkat desa..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('catatan_internal', $aspiration->catatan_internal) }}</textarea>
                @error('catatan_internal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.aspirations.index') }}"
                   class="px-5 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">Kembali</a>
                <button type="submit"
                        class="px-5 py-2 bg-village-primary text-white rounded-lg text-sm font-medium hover:bg-village-secondary transition-colors">
                    Simpan Tanggapan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
