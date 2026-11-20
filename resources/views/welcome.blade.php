@extends('layouts.app')

@section('title', 'Beranda — ' . ($villageProfile?->nama_desa ?? 'Desa Kampung Baru'))

@section('content')
<div class="py-16 text-center">
    <div class="max-w-4xl mx-auto px-4">
        <span class="badge-accent mb-3 inline-block">PORTAL DESA DIGITAL</span>
        <h1 class="text-village-primary mb-4">Selamat Datang di Website Resmi {{ $villageProfile?->nama_desa ?? 'Desa Kampung Baru' }}</h1>
        <p class="text-village-muted max-w-2xl mx-auto mb-8">
            {{ $villageProfile?->kecamatan ?? 'Kecamatan Makmur' }}, {{ $villageProfile?->kabupaten ?? 'Kabupaten Sejahtera' }}, Provinsi {{ $villageProfile?->provinsi ?? 'Jawa Barat' }}
        </p>
        <div class="flex items-center justify-center gap-4 flex-wrap">
            <a href="#quick-access" class="btn-primary">
                <i data-lucide="compass" class="w-4 h-4"></i>
                <span>Jelajahi Desa</span>
            </a>
            <a href="{{ url('/layanan') }}" class="btn-outline">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Layanan Warga</span>
            </a>
        </div>
    </div>
</div>
@endsection
