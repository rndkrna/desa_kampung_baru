@extends('layouts.app')

@section('head')
    <x-seo title="Cek Status Aspirasi" noindex="true"/>
@endsection

@section('content')
<section class="bg-village-primary text-white py-12">
    <div class="max-w-2xl mx-auto px-4 text-center">
        <h1 class="text-3xl font-bold mb-2">Cek Status Aspirasi</h1>
        <p class="text-village-light/80">Masukkan nomor referensi untuk melihat status aspirasi Anda</p>
    </div>
</section>

<section class="max-w-2xl mx-auto px-4 py-12">
    <form method="GET" action="{{ route('aspirations.check') }}" class="space-y-4 mb-8">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Referensi</label>
            <input type="text" name="ref" value="{{ request('ref') }}"
                   placeholder="cth: ASP-202411-0001"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-village-primary focus:border-transparent">
        </div>
        <button type="submit"
                class="w-full bg-village-primary hover:bg-village-secondary text-white font-medium py-3 rounded-xl transition-colors">
            Cari Aspirasi
        </button>
    </form>

    @if($searched)
        @if($aspiration)
        @php
            $statusColors = ['baru'=>'yellow','menunggu'=>'yellow','diproses'=>'blue','selesai'=>'green','ditolak'=>'red'];
            $statusLabels = ['baru'=>'Baru','menunggu'=>'Menunggu','diproses'=>'Sedang Diproses','selesai'=>'Selesai','ditolak'=>'Ditolak'];
            $c = $statusColors[$aspiration->status] ?? 'gray';
        @endphp
        <div class="border-2 border-{{ $c }}-200 rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <span class="font-mono text-sm text-gray-500">{{ $aspiration->nomor_referensi }}</span>
                <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-{{ $c }}-100 text-{{ $c }}-700">
                    {{ $statusLabels[$aspiration->status] ?? $aspiration->status }}
                </span>
            </div>
            <h2 class="text-lg font-semibold text-gray-900">{{ $aspiration->judul }}</h2>
            <p class="text-sm text-gray-500">Dikirim: {{ $aspiration->created_at->format('d F Y, H:i') }}</p>

            @if($aspiration->balasan)
            <div class="bg-village-primary/5 border border-village-primary/20 rounded-xl p-4 mt-3">
                <p class="text-xs font-semibold text-village-primary uppercase tracking-wide mb-2">Tanggapan Desa</p>
                <p class="text-sm text-gray-700 leading-relaxed">{{ $aspiration->balasan }}</p>
            </div>
            @else
            <p class="text-sm text-gray-400 italic">Aspirasi Anda sedang dalam proses penanganan. Kami akan segera menanggapi.</p>
            @endif
        </div>
        @else
        <div class="bg-red-50 border border-red-200 rounded-xl p-5 text-center">
            <svg class="w-10 h-10 text-red-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-red-700 font-medium">Aspirasi tidak ditemukan</p>
            <p class="text-sm text-red-500 mt-1">Pastikan nomor referensi yang Anda masukkan benar.</p>
        </div>
        @endif
    @endif

    <div class="mt-8 text-center">
        <a href="{{ route('aspirations.index') }}"
           class="text-village-primary hover:text-village-secondary text-sm font-medium">
            ← Kembali ke Halaman Aspirasi
        </a>
    </div>
</section>
@endsection
