@extends('layouts.app')

@section('head')
    <x-seo title="Galeri Foto & Dokumentasi" description="Kumpulan galeri foto kegiatan dan dokumentasi Desa Kampung Baru."/>
@endsection

@section('content')
<section class="bg-village-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold mb-2">Galeri Foto</h1>
        <p class="text-village-light/80">Dokumentasi kegiatan dan momen Desa Kampung Baru</p>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-10">
    @if($galleries->count())
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($galleries as $gallery)
        @php
            $coverPath = $gallery->foto_sampul ?: $gallery->items->first()?->path_foto;
        @endphp
        <a href="{{ route('gallery.show', $gallery->slug) }}"
           class="group bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="aspect-[4/3] overflow-hidden bg-gray-100 relative">
                @if($coverPath)
                <img src="{{ Storage::url($coverPath) }}" alt="{{ $gallery->nama_album }}"
                     onerror="this.onerror=null; this.src='{{ asset('images/default-gallery.jpg') }}';"
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-14 h-14 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                @endif
                <span class="absolute bottom-2 right-2 bg-black/60 text-white text-xs px-2 py-1 rounded-full">
                    {{ $gallery->items_count ?? $gallery->items->count() }} foto
                </span>
            </div>
            <div class="p-4">
                <h2 class="font-semibold text-gray-900 group-hover:text-village-primary transition-colors line-clamp-1">
                    {{ $gallery->nama_album }}
                </h2>
                @if($gallery->deskripsi)
                <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $gallery->deskripsi }}</p>
                @endif
                @if($gallery->created_at)
                <p class="text-xs text-gray-400 mt-2">{{ \Carbon\Carbon::parse($gallery->created_at)->format('d M Y') }}</p>
                @endif
            </div>
        </a>
        @endforeach
    </div>
    <div class="mt-8">{{ $galleries->links() }}</div>
    @else
    <div class="text-center py-16 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <p>Belum ada galeri yang dipublikasikan.</p>
    </div>
    @endif
</section>
@endsection
