@extends('layouts.app')

@section('head')
    <x-seo title="Layanan Administrasi" description="Ajukan permohonan layanan administrasi desa secara online di Desa Kampung Baru."/>
@endsection

@section('content')
<section class="bg-village-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold mb-2">Layanan Administrasi</h1>
        <p class="text-village-light/80">Ajukan permohonan surat dan layanan desa dengan mudah</p>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-10">
    {{-- Cek Status tiket --}}
    <div class="bg-village-accent/10 border border-village-accent/30 rounded-2xl p-6 mb-10">
        <h2 class="font-semibold text-gray-900 mb-3">Cek Status Permohonan</h2>
        <form method="GET" action="{{ route('services.check') }}" class="flex flex-wrap gap-3">
            <label for="tiket-index" class="sr-only">Nomor tiket permohonan</label>
            <input id="tiket-index" type="text" name="tiket" value="{{ request('tiket') }}"
                   placeholder="Nomor tiket permohonan"
                   class="flex-1 min-w-[180px] border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-accent focus:border-transparent">
            <button type="submit"
                    class="px-5 py-2 bg-village-accent text-white rounded-lg text-sm font-medium hover:opacity-90 transition-opacity">
                Cek Status
            </button>
        </form>
    </div>

    {{-- Layanan Khusus & Pantau Tiket --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <a href="{{ route('services.penduduk-tidak-tetap') }}" class="flex items-center gap-3.5 p-4 rounded-2xl bg-white border border-gray-200 hover:border-village-primary hover:shadow-sm transition-all group">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 group-hover:bg-village-primary group-hover:!text-white transition-colors">
                <i data-lucide="user-check" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="font-semibold text-sm text-gray-900 group-hover:text-village-primary">Penduduk Tidak Tetap</h3>
                <p class="text-xs text-gray-500">Lapor diri pendatang & domisili</p>
            </div>
        </a>
        <a href="{{ route('aspirations.index') }}" class="flex items-center gap-3.5 p-4 rounded-2xl bg-white border border-gray-200 hover:border-village-primary hover:shadow-sm transition-all group">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 group-hover:bg-amber-600 group-hover:!text-white transition-colors">
                <i data-lucide="message-square-plus" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="font-semibold text-sm text-gray-900 group-hover:text-village-primary">Aspirasi Masyarakat</h3>
                <p class="text-xs text-gray-500">Saran & pengaduan warga</p>
            </div>
        </a>
        <a href="{{ route('services.rekap') }}" class="flex items-center gap-3.5 p-4 rounded-2xl bg-white border border-gray-200 hover:border-village-primary hover:shadow-sm transition-all group">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:!text-white transition-colors">
                <i data-lucide="clipboard-list" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="font-semibold text-sm text-gray-900 group-hover:text-village-primary">Rekap & Lacak Tiket</h3>
                <p class="text-xs text-gray-500">Pantau status pengajuan surat</p>
            </div>
        </a>
    </div>

    {{-- Layanan Grid --}}
    @if($services->count())
    <h2 class="text-xl font-bold text-gray-900 mb-6">Daftar Layanan Tersedia</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($services as $service)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow p-5 flex flex-col">
            <div class="w-12 h-12 bg-village-primary/10 rounded-xl flex items-center justify-center mb-4 text-2xl">
                {{ $service->ikon ?? '📄' }}
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">{{ $service->nama_layanan }}</h3>
            @if($service->deskripsi)
            <p class="text-sm text-gray-500 leading-relaxed mb-4 flex-1">{{ Str::limit($service->deskripsi, 100) }}</p>
            @endif
            <div class="flex items-center gap-2 mt-auto">
                @if($service->is_online)
                <span class="inline-flex px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">Online</span>
                @else
                <span class="inline-flex px-2 py-0.5 bg-orange-100 text-orange-700 rounded-full text-xs font-medium">Datang Langsung</span>
                @endif
                @if(str_contains(strtolower($service->slug . ' ' . $service->nama_layanan), 'sktm') || str_contains(strtolower($service->slug . ' ' . $service->nama_layanan), 'tidak-mampu') || str_contains(strtolower($service->nama_layanan), 'tidak mampu'))
                <a href="{{ route('services.template-sktm') }}" target="_blank" rel="noopener noreferrer"
                   class="text-xs font-semibold text-amber-700 hover:underline">
                    Template Pernyataan
                </a>
                @endif
                <a href="{{ route('services.show', $service->slug) }}"
                   class="ml-auto inline-flex items-center gap-1 text-sm font-medium text-village-primary hover:text-village-secondary transition-colors">
                    Detail
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16 text-gray-400">
        <p>Belum ada layanan yang tersedia saat ini.</p>
    </div>
    @endif
</section>
@endsection
