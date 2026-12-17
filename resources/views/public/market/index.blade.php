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
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        @if(count($categories))
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('market.index', request()->only('q')) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium border transition-colors {{ !request('kategori') ? 'bg-village-primary text-white border-village-primary' : 'border-gray-300 text-gray-600 hover:border-village-primary hover:text-village-primary' }}">
                Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('market.index', array_filter(['kategori' => $cat, 'q' => request('q')])) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium border transition-colors {{ request('kategori') === $cat ? 'bg-village-primary text-white border-village-primary' : 'border-gray-300 text-gray-600 hover:border-village-primary hover:text-village-primary' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
        @endif

        <form method="GET" action="{{ route('market.index') }}" class="flex gap-2">
            @if(request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <label for="search-market" class="sr-only">Cari produk atau usaha</label>
            <input id="search-market" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk atau usaha..."
                   class="border border-gray-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
            <button type="submit" class="px-4 py-2 bg-village-primary text-white rounded-xl text-sm font-medium hover:bg-village-secondary transition-colors">
                Cari
            </button>
        </form>
    </div>

    @if($markets->count())
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach($markets as $listing)
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex flex-col">
            <div class="aspect-[4/3] overflow-hidden bg-gray-100">
                @if($listing->foto)
                <img src="{{ Storage::url($listing->foto) }}" alt="{{ $listing->nama_usaha }}"
                     onerror="this.onerror=null; this.src='{{ asset('images/default-product.jpg') }}';"
                     loading="lazy"
                     class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                @endif
            </div>
            <div class="p-4 flex-1 flex flex-col justify-between">
                <div>
                    @if($listing->kategori)
                    <span class="inline-flex px-2 py-0.5 bg-village-accent/20 text-village-primary rounded-full text-xs font-medium mb-1">
                        {{ $listing->kategori }}
                    </span>
                    @endif
                    <h2 class="text-base font-semibold text-gray-900 mb-1">{{ $listing->nama_usaha }}</h2>
                    @if($listing->nama_pemilik)
                    <p class="text-xs text-gray-500 mb-1">Pemilik: {{ $listing->nama_pemilik }}</p>
                    @endif
                    @if($listing->harga_info)
                    <p class="text-xs font-semibold text-village-primary mb-2">{{ $listing->harga_info }}</p>
                    @endif
                    @if($listing->deskripsi)
                    <p class="text-sm text-gray-500 line-clamp-2 mb-3">{{ $listing->deskripsi }}</p>
                    @endif
                </div>
                @if($listing->kontak_wa)
                <a href="{{ $listing->whatsapp_url }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 text-sm font-medium text-green-600 hover:text-green-700 pt-2 border-t border-gray-100">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                        <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.56 4.14 1.54 5.874L.063 23.5l5.773-1.516A11.953 11.953 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.885 0-3.654-.498-5.182-1.372l-.371-.22-3.427.9.916-3.342-.242-.385A9.956 9.956 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                    </svg>
                    Hubungi via WhatsApp
                </a>
                @endif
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
