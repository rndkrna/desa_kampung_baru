@extends('layouts.app')

@section('head')
    <x-seo title="Warta Berita" description="Berita dan kabar terbaru dari Desa Kampung Baru."/>
@endsection

@section('content')
{{-- Hero --}}
<section class="bg-village-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold mb-2">Warta Berita</h1>
        <p class="text-village-light/80">Kabar terkini dari Desa Kampung Baru</p>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-10">
    {{-- Filter Kategori & Pencarian --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        @if($categories->count())
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('news.index', request()->only('q')) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium border transition-colors {{ !request('kategori') ? 'bg-village-primary text-white border-village-primary' : 'border-gray-300 text-gray-600 hover:border-village-primary hover:text-village-primary' }}">
                Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('news.index', array_filter(['kategori' => $cat->slug, 'q' => request('q')])) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium border transition-colors {{ request('kategori') === $cat->slug ? 'bg-village-primary text-white border-village-primary' : 'border-gray-300 text-gray-600 hover:border-village-primary hover:text-village-primary' }}">
                {{ $cat->nama }}
            </a>
            @endforeach
        </div>
        @endif

        <form method="GET" action="{{ route('news.index') }}" class="flex gap-2">
            @if(request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <label for="search-news" class="sr-only">Cari berita desa</label>
            <input id="search-news" type="search" name="q" value="{{ request('q') }}" placeholder="Cari berita..."
                   class="border border-gray-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
            <button type="submit" class="px-4 py-2 bg-village-primary text-white rounded-xl text-sm font-medium hover:bg-village-secondary transition-colors">
                Cari
            </button>
        </form>
    </div>

    {{-- News Grid --}}
    @if($newsList->count())
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($newsList as $article)
        <article class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
            <a href="{{ route('news.show', $article->slug) }}" class="block aspect-[16/9] overflow-hidden">
                @if($article->foto_utama)
                <img src="{{ Storage::url($article->foto_utama) }}" alt="{{ $article->judul }}"
                     onerror="this.onerror=null; this.src='{{ asset('images/default-news.jpg') }}';"
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                <div class="w-full h-full bg-village-primary/10 flex items-center justify-center">
                    <svg class="w-12 h-12 text-village-primary/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                @endif
            </a>
            <div class="p-5">
                @if($article->category)
                <span class="inline-flex px-2 py-0.5 bg-village-accent/20 text-village-primary rounded text-xs font-medium mb-2">
                    {{ $article->category->nama }}
                </span>
                @endif
                <h2 class="font-semibold text-gray-900 leading-snug mb-2 line-clamp-2">
                    <a href="{{ route('news.show', $article->slug) }}"
                       class="hover:text-village-primary transition-colors">{{ $article->judul }}</a>
                </h2>
                @if($article->ringkasan)
                <p class="text-sm text-gray-500 line-clamp-2 mb-3">{{ $article->ringkasan }}</p>
                @endif
                <div class="flex items-center justify-between text-xs text-gray-400">
                    <span>{{ $article->published_at ? $article->published_at->format('d M Y') : '' }}</span>
                    <span>{{ number_format($article->views) }} dibaca</span>
                </div>
            </div>
        </article>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $newsList->withQueryString()->links() }}
    </div>
    @else
    <div class="text-center py-16 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
        </svg>
        <p>Belum ada berita yang dipublikasikan.</p>
    </div>
    @endif
</section>
@endsection
