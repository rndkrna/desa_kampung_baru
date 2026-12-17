@extends('layouts.app')

@section('head')
    @php
        $seoCover = $gallery->foto_sampul ?: $gallery->items->first()?->path_foto;
    @endphp
    <x-seo :title="$gallery->nama_album"
            :description="$gallery->deskripsi ?? 'Galeri foto ' . $gallery->nama_album . ' — Desa Kampung Baru'"
            :image="$seoCover ? Storage::url($seoCover) : null"/>
@endsection

@section('content')
{{-- Hero breadcrumb --}}
<section class="bg-village-primary text-white py-10">
    <div class="max-w-6xl mx-auto px-4">
        <nav class="text-sm text-village-light/70 mb-3 flex gap-1" aria-label="Breadcrumb">
            <a href="{{ route('gallery.index') }}" class="hover:text-white">Galeri</a>
            <span>/</span>
            <span>{{ $gallery->nama_album }}</span>
        </nav>
        <h1 class="text-3xl font-bold">{{ $gallery->nama_album }}</h1>
        @if($gallery->deskripsi)
        <p class="text-village-light/80 mt-2">{{ $gallery->deskripsi }}</p>
        @endif
        <p class="text-sm text-village-light/60 mt-2">{{ $gallery->items->count() }} foto</p>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-10">
    @if($gallery->items->count())
    <div class="columns-2 sm:columns-3 lg:columns-4 gap-3 space-y-3">
        @foreach($gallery->items as $item)
        <div class="break-inside-avoid">
            <a href="{{ Storage::url($item->path_foto) }}"
               class="glightbox block overflow-hidden rounded-xl"
               data-title="{{ $item->caption ?? $gallery->nama_album }}"
               data-gallery="gallery-{{ $gallery->id }}">
                <img src="{{ Storage::url($item->path_foto) }}"
                     alt="{{ $item->caption ?? 'Foto ' . ($loop->iteration) }}"
                     onerror="this.onerror=null; this.src='{{ asset('images/default-gallery.jpg') }}';"
                     loading="lazy"
                     class="w-full object-cover hover:scale-105 transition-transform duration-300 rounded-xl">
            </a>
            @if($item->caption)
            <p class="text-xs text-gray-500 mt-1 px-1">{{ $item->caption }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16 text-gray-400">
        <p>Belum ada foto dalam galeri ini.</p>
    </div>
    @endif

    <div class="mt-10">
        <a href="{{ route('gallery.index') }}"
           class="inline-flex items-center gap-2 text-village-primary hover:text-village-secondary font-medium text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Galeri
        </a>
    </div>
</section>
@endsection
