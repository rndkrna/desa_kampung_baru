@extends('layouts.app')

@section('head')
    <x-seo :title="$news->judul"
            :description="$news->ringkasan ?? Str::limit(strip_tags($news->isi), 160)"
            :image="$news->foto_utama ? Storage::url($news->foto_utama) : null"
            type="article"/>
@endsection

@section('content')
<article class="max-w-3xl mx-auto px-4 py-10">
    {{-- Breadcrumb --}}
    <nav class="text-sm text-gray-500 mb-6 flex flex-wrap gap-1 items-center">
        <a href="{{ route('home') }}" class="hover:text-village-primary">Beranda</a>
        <span>/</span>
        <a href="{{ route('news.index') }}" class="hover:text-village-primary">Berita</a>
        @if($news->category)
        <span>/</span>
        <a href="{{ route('news.index', ['kategori' => $news->category->slug]) }}"
           class="hover:text-village-primary">{{ $news->category->nama }}</a>
        @endif
        <span>/</span>
        <span class="text-gray-700 line-clamp-1">{{ $news->judul }}</span>
    </nav>

    {{-- Header --}}
    <header class="mb-8">
        @if($news->category)
        <span class="inline-flex px-3 py-1 bg-village-accent/20 text-village-primary rounded-full text-sm font-medium mb-3">
            {{ $news->category->nama }}
        </span>
        @endif
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-snug mb-4">{{ $news->judul }}</h1>
        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
            @if($news->author)
            <span class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ $news->author->name }}
            </span>
            @endif
            @if($news->published_at)
            <span class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $news->published_at->translatedFormat('d F Y') }}
            </span>
            @endif
            <span class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                {{ number_format($news->views) }} dibaca
            </span>
        </div>
    </header>

    {{-- Featured Image --}}
    @if($news->foto_utama)
    <figure class="mb-8 rounded-2xl overflow-hidden">
        <img src="{{ Storage::url($news->foto_utama) }}" alt="{{ $news->judul }}"
             onerror="this.onerror=null; this.src='{{ asset('images/default-news.jpg') }}';"
             class="w-full object-cover max-h-[480px]">
    </figure>
    @endif

    {{-- Content --}}
    <div class="prose prose-lg prose-headings:text-village-primary max-w-none prose-desa">
        {!! \App\Helpers\HtmlSanitizer::clean($news->isi) !!}
    </div>

    {{-- Tags / related --}}
    <div class="mt-10 pt-6 border-t border-gray-100">
        <a href="{{ route('news.index') }}"
           class="inline-flex items-center gap-2 text-village-primary hover:text-village-secondary font-medium text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Daftar Berita
        </a>
    </div>

    {{-- Related News --}}
    @if($relatedNews->count())
    <section class="mt-12">
        <h2 class="text-xl font-bold text-gray-900 mb-5">Berita Terkait</h2>
        <div class="grid sm:grid-cols-2 gap-5">
            @foreach($relatedNews as $r)
            <a href="{{ route('news.show', $r->slug) }}"
               class="flex gap-4 bg-white rounded-xl border border-gray-100 p-4 hover:shadow-sm transition-shadow group">
                @if($r->foto_utama)
                <img src="{{ Storage::url($r->foto_utama) }}" alt="{{ $r->judul }}"
                     onerror="this.onerror=null; this.src='{{ asset('images/default-news.jpg') }}';"
                     loading="lazy"
                     class="w-20 h-20 object-cover rounded-lg flex-shrink-0">
                @endif
                <div>
                    <h3 class="text-sm font-semibold text-gray-800 group-hover:text-village-primary line-clamp-2 leading-snug">{{ $r->judul }}</h3>
                    <p class="text-xs text-gray-400 mt-1">{{ $r->published_at?->format('d M Y') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</article>
@endsection
