@extends('layouts.admin')

@section('title', 'Detail Aspirasi — ' . $aspiration->nomor_referensi)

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

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
        {{ session('success') }}
    </div>
    @endif

    @php
        $statusColors = [
            'menunggu'  => 'bg-yellow-100 text-yellow-700 border-yellow-200',
            'diproses'  => 'bg-blue-100 text-blue-700 border-blue-200',
            'selesai'   => 'bg-green-100 text-green-700 border-green-200',
            'ditolak'   => 'bg-red-100 text-red-700 border-red-200',
        ];
        $statusLabels = [
            'menunggu'  => 'Menunggu',
            'diproses'  => 'Diproses',
            'selesai'   => 'Selesai',
            'ditolak'   => 'Ditolak',
        ];
    @endphp

    {{-- Aspirasi Detail --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        <div class="flex items-start justify-between gap-4">
            <h2 class="text-lg font-semibold text-gray-900">{{ $aspiration->judul }}</h2>
            <span class="flex-shrink-0 inline-flex px-3 py-1 rounded-full text-sm font-medium border {{ $statusColors[$aspiration->status] ?? 'bg-gray-100 text-gray-600 border-gray-200' }}">
                {{ $statusLabels[$aspiration->status] ?? $aspiration->status }}
            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Pengirim</p>
                <p class="font-medium text-gray-800 mt-1">{{ $aspiration->nama_pengirim }}</p>
            </div>
            @if($aspiration->email)
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Email</p>
                <p class="font-medium text-gray-800 mt-1">{{ $aspiration->email }}</p>
            </div>
            @endif
            @if($aspiration->telepon)
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Telepon</p>
                <p class="font-medium text-gray-800 mt-1">{{ $aspiration->telepon }}</p>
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
                <p class="font-medium text-gray-800 mt-1">{{ $aspiration->is_anonymous ? 'Ya' : 'Tidak' }}</p>
            </div>
        </div>

        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Isi Aspirasi</p>
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $aspiration->isi }}</div>
        </div>

        @if($aspiration->balasan)
        <div class="border-t pt-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Balasan Admin</p>
            <div class="bg-village-primary/5 border border-village-primary/20 rounded-lg p-4 text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $aspiration->balasan }}</div>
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ubah Status <span class="text-red-500">*</span></label>
                    <select name="status" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                        @foreach($statusLabels as $key => $label)
                        <option value="{{ $key }}" {{ $aspiration->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Balasan / Tanggapan</label>
                <textarea name="balasan" rows="5"
                          placeholder="Tulis balasan atau keterangan untuk warga..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('balasan', $aspiration->balasan) }}</textarea>
                @error('balasan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
