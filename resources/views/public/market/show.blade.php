@extends('layouts.app')

@section('head')
    @php
        $shareImage = $listing->foto
            ? asset('storage/' . ltrim($listing->foto, '/'))
            : ($listing->foto_usaha ? asset('storage/' . ltrim($listing->foto_usaha, '/')) : asset('images/default-product.jpg'));
    @endphp
    <x-seo :title="$listing->nama_usaha . ' — Lapak UMKM'"
           :description="$listing->deskripsi ?? ($listing->info_produk ? Str::limit(strip_tags($listing->info_produk), 160) : 'Usaha dan produk unggulan warga Desa Kampung Baru.')"
           :image="$shareImage"
           type="product"/>
@endsection

@section('content')
<section class="bg-village-primary text-white py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs sm:text-sm text-village-light/70 mb-3 flex flex-wrap items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('market.index') }}" class="hover:text-white transition-colors">Lapak UMKM</a>
            <span>/</span>
            <span class="text-white font-medium line-clamp-1">{{ $listing->nama_usaha }}</span>
        </nav>
        <div class="flex flex-wrap items-center gap-2.5 mb-2">
            @if($listing->kategori)
            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-village-accent/20 text-village-accent border border-village-accent/30">
                {{ $listing->kategori }}
            </span>
            @endif
        </div>
        <h1 class="font-heading text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight">{{ $listing->nama_usaha }}</h1>
        @if($listing->nama_pemilik)
        <p class="text-village-light/80 text-sm sm:text-base mt-2 flex items-center gap-1.5">
            <i data-lucide="user" class="w-4 h-4 text-village-accent"></i>
            <span>Pemilik: <strong class="text-white">{{ $listing->nama_pemilik }}</strong></span>
        </p>
        @endif
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Kolom Kiri: Foto Produk & Foto Usaha --}}
        <div class="lg:col-span-7 space-y-5" x-data="{
            activeImg: @js($listing->foto ? Storage::url($listing->foto) : ($listing->foto_usaha ? Storage::url($listing->foto_usaha) : asset('images/default-product.jpg'))),
            activeLabel: @js($listing->foto ? 'Foto Produk' : ($listing->foto_usaha ? 'Foto Usaha / Toko' : 'Foto Produk'))
        }">
            <div class="bg-white rounded-2xl border border-village-border overflow-hidden shadow-sm">
                <div class="relative aspect-[4/3] bg-gray-100">
                    <img :src="activeImg"
                         alt="{{ $listing->nama_usaha }}"
                         onerror="this.onerror=null; this.src='{{ asset('images/default-product.jpg') }}';"
                         class="w-full h-full object-cover">
                    <span class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-black/60 text-white text-xs font-medium backdrop-blur-sm"
                          x-text="activeLabel">
                    </span>
                </div>
            </div>

            @if($listing->foto && $listing->foto_usaha)
            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                <button type="button"
                        @click="activeImg = @js(Storage::url($listing->foto)); activeLabel = 'Foto Produk';"
                        class="group relative rounded-xl overflow-hidden border-2 transition-all text-left"
                        :class="activeLabel === 'Foto Produk' ? 'border-village-primary ring-2 ring-village-primary/20' : 'border-gray-200 hover:border-village-primary/50'">
                    <div class="aspect-[16/10] bg-gray-100">
                        <img src="{{ Storage::url($listing->foto) }}" alt="Foto Produk {{ $listing->nama_usaha }}"
                             onerror="this.onerror=null; this.src='{{ asset('images/default-product.jpg') }}';"
                             class="w-full h-full object-cover">
                    </div>
                    <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded bg-black/60 text-white text-[11px] font-medium">
                        Foto Produk
                    </span>
                </button>
                <button type="button"
                        @click="activeImg = @js(Storage::url($listing->foto_usaha)); activeLabel = 'Foto Usaha / Toko';"
                        class="group relative rounded-xl overflow-hidden border-2 transition-all text-left"
                        :class="activeLabel === 'Foto Usaha / Toko' ? 'border-village-primary ring-2 ring-village-primary/20' : 'border-gray-200 hover:border-village-primary/50'">
                    <div class="aspect-[16/10] bg-gray-100">
                        <img src="{{ Storage::url($listing->foto_usaha) }}" alt="Foto Usaha {{ $listing->nama_usaha }}"
                             onerror="this.onerror=null; this.src='{{ asset('images/default-product.jpg') }}';"
                             class="w-full h-full object-cover">
                    </div>
                    <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded bg-black/60 text-white text-[11px] font-medium">
                        Foto Usaha / Toko
                    </span>
                </button>
            </div>
            @endif
        </div>

        {{-- Kolom Kanan: Info Harga, Deskripsi, Info Produk, Kontak --}}
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-2xl border border-village-border p-6 shadow-sm space-y-5">
                <div>
                    <span class="text-xs font-semibold text-village-muted uppercase tracking-wider">Informasi Harga</span>
                    <div class="font-heading font-extrabold text-2xl text-emerald-700 mt-1">
                        {{ $listing->harga_info ?: 'Hubungi penjual untuk info harga' }}
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4 space-y-3 text-sm">
                    <div class="flex items-start gap-3">
                        <i data-lucide="user" class="w-4 h-4 text-village-secondary shrink-0 mt-0.5"></i>
                        <div>
                            <p class="text-xs text-village-muted">Pemilik Usaha</p>
                            <p class="font-semibold text-gray-900">{{ $listing->nama_pemilik ?: 'Warga Desa Kampung Baru' }}</p>
                        </div>
                    </div>

                    @if($listing->alamat)
                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-4 h-4 text-village-secondary shrink-0 mt-0.5"></i>
                        <div>
                            <p class="text-xs text-village-muted">Alamat / Lokasi Usaha</p>
                            <p class="font-medium text-gray-800">{{ $listing->alamat }}</p>
                        </div>
                    </div>
                    @endif

                    @if($listing->jam_buka)
                    <div class="flex items-start gap-3">
                        <i data-lucide="clock" class="w-4 h-4 text-village-secondary shrink-0 mt-0.5"></i>
                        <div>
                            <p class="text-xs text-village-muted">Jam Operasional</p>
                            <p class="font-medium text-gray-800">{{ $listing->jam_buka }}</p>
                        </div>
                    </div>
                    @endif

                    @if($listing->kontak_wa)
                    <div class="flex items-start gap-3">
                        <i data-lucide="phone" class="w-4 h-4 text-village-secondary shrink-0 mt-0.5"></i>
                        <div>
                            <p class="text-xs text-village-muted">Nomor WhatsApp</p>
                            <p class="font-mono font-medium text-gray-800">{{ $listing->kontak_wa }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                @if($listing->kontak_wa)
                <a href="{{ $listing->whatsapp_url }}"
                   target="_blank" rel="noopener noreferrer"
                   style="background-color: #059669; color: #ffffff;"
                   class="w-full py-3 px-4 rounded-xl hover:opacity-90 font-semibold text-sm flex items-center justify-center gap-2 shadow-sm transition-opacity">
                    <i data-lucide="message-circle" class="w-5 h-5"></i>
                    <span>Hubungi Penjual via WhatsApp</span>
                </a>
                @endif

                <a href="{{ route('market.index') }}"
                   class="w-full py-2.5 px-4 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-700 font-medium text-xs flex items-center justify-center gap-1.5 transition-colors">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali ke Daftar Lapak UMKM</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Deskripsi Usaha & Info Produk --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-village-border p-6 shadow-sm">
            <h2 class="font-heading font-bold text-lg text-village-primary mb-3 flex items-center gap-2">
                <i data-lucide="store" class="w-5 h-5 text-village-accent"></i>
                <span>Tentang Usaha</span>
            </h2>
            @if($listing->deskripsi)
            <div class="prose-desa text-sm leading-relaxed">
                {!! \App\Helpers\HtmlSanitizer::clean($listing->deskripsi) !!}
            </div>
            @else
            <p class="text-sm text-gray-500 italic">Produk dan jasa berkualitas karya UMKM lokal Desa Kampung Baru.</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-village-border p-6 shadow-sm">
            <h2 class="font-heading font-bold text-lg text-village-primary mb-3 flex items-center gap-2">
                <i data-lucide="package" class="w-5 h-5 text-village-accent"></i>
                <span>Informasi & Daftar Produk</span>
            </h2>
            @if($listing->info_produk)
            <div class="prose-desa text-sm leading-relaxed">
                {!! \App\Helpers\HtmlSanitizer::clean($listing->info_produk) !!}
            </div>
            @else
            <p class="text-sm text-gray-500 italic">Belum ada rincian daftar produk. Silakan hubungi penjual via WhatsApp untuk menanyakan ketersediaan dan varian produk.</p>
            @endif
        </div>
    </div>

    {{-- UMKM Lainnya --}}
    @if($relatedMarkets->count())
    <div class="pt-4">
        <h2 class="font-heading font-bold text-xl text-village-primary mb-5">UMKM Lainnya di Kategori {{ $listing->kategori }}</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
            @foreach($relatedMarkets as $rel)
            <a href="{{ route('market.show', $rel->id) }}"
               class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex flex-col group">
                <div class="aspect-[4/3] bg-gray-100 overflow-hidden">
                    <img src="{{ $rel->foto ? Storage::url($rel->foto) : ($rel->foto_usaha ? Storage::url($rel->foto_usaha) : asset('images/default-product.jpg')) }}"
                         alt="{{ $rel->nama_usaha }}"
                         onerror="this.onerror=null; this.src='{{ asset('images/default-product.jpg') }}';"
                         loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-3.5 sm:p-4">
                    <h3 class="font-semibold text-sm text-gray-900 group-hover:text-village-primary line-clamp-1">{{ $rel->nama_usaha }}</h3>
                    @if($rel->harga_info)
                    <p class="text-xs font-semibold text-emerald-700 mt-1">{{ $rel->harga_info }}</p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</section>
@endsection
