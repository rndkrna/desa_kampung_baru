@extends('layouts.app')

@section('head')
    <x-seo title="Lapak UMKM" description="Direktori usaha dan produk UMKM warga Desa Kampung Baru."/>
@endsection

@section('content')
<section class="bg-village-primary text-white py-12">
    <div class="max-w-6xl mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold mb-2">Lapak UMKM</h1>
        <p class="text-village-light/80">Temukan produk dan jasa unggulan dari warga Desa Kampung Baru</p>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-10">
    {{-- Pencarian & Filter Kategori --}}
    <div class="flex flex-col gap-4 mb-8">
        <form method="GET" action="{{ route('market.index') }}" class="flex items-center gap-2 w-full" style="max-width: 480px;">
            @if(request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <label for="search-market" class="sr-only">Cari produk atau usaha</label>
            <input id="search-market" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk atau usaha..."
                   class="w-full min-w-0 border border-gray-300 rounded-xl px-3.5 py-2 text-sm bg-white focus:ring-2 focus:ring-village-primary focus:border-transparent">
            <button type="submit" class="px-5 py-2 bg-village-primary text-white rounded-xl text-sm font-medium hover:bg-village-secondary transition-colors whitespace-nowrap shrink-0">
                Cari
            </button>
        </form>

        @if(count($categories))
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('market.index', request()->only('q')) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium border transition-colors whitespace-nowrap {{ !request('kategori') ? 'bg-village-primary text-white border-village-primary' : 'bg-white border-gray-300 text-gray-600 hover:border-village-primary hover:text-village-primary' }}">
                Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('market.index', array_filter(['kategori' => $cat, 'q' => request('q')])) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium border transition-colors whitespace-nowrap {{ request('kategori') === $cat ? 'bg-village-primary text-white border-village-primary' : 'bg-white border-gray-300 text-gray-600 hover:border-village-primary hover:text-village-primary' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
        @endif
    </div>

    @if($markets->count())
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-5">
        @foreach($markets as $listing)
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex flex-col group">
            <a href="{{ route('market.show', $listing->id) }}" class="aspect-[4/3] overflow-hidden bg-white p-2 flex items-center justify-center border-b border-gray-50">
                @if($listing->cover_path)
                <img src="{{ Storage::url($listing->cover_path) }}" alt="{{ $listing->nama_usaha }}"
                     onerror="this.onerror=null; this.src='{{ asset('images/default-product.jpg') }}';"
                     loading="lazy"
                     class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                @endif
            </a>
            <div class="p-3.5 sm:p-4 flex-1 flex flex-col justify-between">
                <div>
                    @if($listing->kategori)
                    <span class="inline-flex px-2 py-0.5 bg-village-accent/20 text-village-primary rounded-full text-[11px] font-medium mb-1">
                        {{ $listing->kategori }}
                    </span>
                    @endif
                    <h2 class="text-sm sm:text-base font-semibold text-gray-900 mb-1 line-clamp-1">
                        <a href="{{ route('market.show', $listing->id) }}" class="hover:text-village-primary transition-colors">
                            {{ $listing->nama_usaha }}
                        </a>
                    </h2>
                    @if($listing->nama_pemilik)
                    <p class="text-xs text-gray-500 mb-1 line-clamp-1">Pemilik: {{ $listing->nama_pemilik }}</p>
                    @endif
                    @if($listing->harga_info)
                    <p class="text-xs font-semibold text-emerald-700 mb-2">{{ $listing->harga_info }}</p>
                    @endif
                    @if($listing->deskripsi)
                    <p class="text-xs sm:text-sm text-gray-500 line-clamp-2 mb-3">{{ $listing->deskripsi }}</p>
                    @endif
                </div>
                <a href="{{ route('market.show', $listing->id) }}"
                   class="inline-flex items-center justify-center gap-1.5 text-xs sm:text-sm font-semibold text-village-primary bg-village-primary/5 hover:bg-village-primary hover:!text-white py-2 px-3 rounded-xl transition-colors mt-1">
                    <span>Lihat Detail UMKM</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-8">{{ $markets->withQueryString()->links() }}</div>
    @else
    <div class="text-center py-16 text-gray-400">
        <p>Belum ada lapak yang terdaftar.</p>
    </div>
    @endif
</section>
@endsection
