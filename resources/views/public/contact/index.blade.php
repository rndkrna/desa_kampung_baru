@extends('layouts.app')

@section('head')
    <x-seo title="Kontak & Lokasi Kantor Desa" description="Informasi kontak resmi, lokasi kantor, jam pelayanan, dan fasilitas umum Pemerintah Desa Kampung Baru."/>
    {{-- Leaflet Map CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
@endsection

@section('content')
{{-- Hero Section --}}
<section class="bg-village-primary text-white py-12 md:py-16">
    <div class="max-w-6xl mx-auto px-4">
        <nav class="text-sm text-village-light/70 mb-3 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-white font-medium">Kontak & Lokasi</span>
        </nav>
        <h1 class="text-3xl md:text-4xl font-bold tracking-tight">Hubungi Kami</h1>
        <p class="text-village-light/80 text-base md:text-lg mt-2 max-w-2xl">
            Pusat layanan informasi masyarakat, pengaduan, dan lokasi kantor Pemerintah Desa Kampung Baru.
        </p>
    </div>
</section>

{{-- Main Content --}}
<section class="max-w-6xl mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Kolom Kiri: Informasi Kontak & Jam Operasional (5 cols) --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-6">
                <h2 class="text-xl font-bold text-gray-900 border-b border-gray-100 pb-3">Kantor Balai Desa</h2>

                <div class="space-y-4 text-sm text-gray-600">
                    {{-- Alamat --}}
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-village-primary/10 text-village-primary flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Alamat Kantor</p>
                            <p class="mt-0.5 leading-relaxed">{{ $profile->alamat_kantor ?? 'Jl. Raya Desa Kampung Baru No. 01' }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">Kec. {{ $profile->kecamatan ?? 'Kecamatan' }}, Kab. {{ $profile->kabupaten ?? 'Kabupaten' }} {{ $profile->kode_pos ?? '' }}</p>
                        </div>
                    </div>

                    {{-- Telepon & WA --}}
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-village-primary/10 text-village-primary flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Telepon / WhatsApp</p>
                            <p class="mt-0.5">{{ $profile->telepon ?? '-' }}</p>
                            @if($profile->whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $profile->whatsapp) }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-600 hover:text-green-700 mt-1">
                                    <span>Chat WhatsApp Resmi</span> →
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-village-primary/10 text-village-primary flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Email Resmi</p>
                            <p class="mt-0.5">{{ $profile->email ?? 'desa@kampungbaru.desa.id' }}</p>
                        </div>
                    </div>

                    {{-- Jam Pelayanan --}}
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-village-accent/20 text-village-primary flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Jam Pelayanan Masyarakat</p>
                            <p class="mt-0.5 leading-relaxed">{{ $profile->jam_pelayanan ?? 'Senin - Jumat: 08.00 - 15.30 WIB' }}</p>
                            <p class="text-xs text-amber-600 font-medium mt-0.5">Sabtu, Minggu & Hari Libur Nasional Tutup</p>
                        </div>
                    </div>
                </div>

                {{-- Tombol Aksi Cepat --}}
                <div class="pt-4 border-t border-gray-100 flex flex-col gap-2.5">
                    @if($profile->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $profile->whatsapp) }}?text=Halo%20Admin%20Desa%20Kampung%20Baru"
                       target="_blank" rel="noopener"
                       class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 px-4 rounded-xl text-sm transition-colors shadow-sm">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.56 4.14 1.54 5.874L.063 23.5l5.773-1.516A11.953 11.953 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.885 0-3.654-.498-5.182-1.372l-.371-.22-3.427.9.916-3.342-.242-.385A9.956 9.956 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                        </svg>
                        Hubungi via WhatsApp
                    </a>
                    @endif
                    <a href="{{ route('aspirations.index') }}"
                       class="w-full inline-flex items-center justify-center gap-2 bg-village-primary hover:bg-village-secondary text-white font-medium py-2.5 px-4 rounded-xl text-sm transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                        Sampaikan Aspirasi Online
                    </a>
                </div>
            </div>

            {{-- Fasilitas Publik di Desa --}}
            @if(isset($facilities) && $facilities->count())
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-base font-bold text-gray-900 mb-3">Fasilitas Umum & Desa</h3>
                <div class="space-y-3">
                    @foreach($facilities as $fac)
                    <div class="p-3 rounded-xl bg-gray-50 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-village-primary/10 text-village-primary flex items-center justify-center text-sm font-semibold flex-shrink-0">
                            🏢
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 text-sm truncate">{{ $fac->nama }}</p>
                            @if($fac->alamat)
                            <p class="text-xs text-gray-500 line-clamp-1 mt-0.5">{{ $fac->alamat }}</p>
                            @endif
                            @if($fac->kategori)
                            <span class="inline-block mt-1 px-2 py-0.5 bg-gray-200 text-gray-700 text-[10px] rounded font-medium">{{ $fac->kategori }}</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Kolom Kanan: Peta Interaktif Leaflet (7 cols) --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Peta Lokasi Kantor Desa</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Navigasi dan titik koordinat resmi Balai Desa</p>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ $profile->latitude ?? -6.2 }},{{ $profile->longitude ?? 106.8 }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Buka di Google Maps ↗
                    </a>
                </div>

                {{-- Map Container --}}
                <div id="contactMap" class="w-full h-[450px] rounded-xl border border-gray-200 z-0"></div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
                    <span>Koordinat: <code class="font-mono bg-gray-100 px-2 py-0.5 rounded">{{ $profile->latitude ?? '-6.200000' }}, {{ $profile->longitude ?? '106.800000' }}</code></span>
                    <span>Zoom: {{ $profile->zoom_level ?? 15 }}x</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
{{-- Leaflet JS --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lat = {{ $profile->latitude ?? -6.200000 }};
        const lng = {{ $profile->longitude ?? 106.800000 }};
        const zoom = {{ $profile->zoom_level ?? 15 }};

        const map = L.map('contactMap').setView([lat, lng], zoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Marker Kantor Desa
        const villageIcon = L.icon({
            iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
        });

        const marker = L.marker([lat, lng], { icon: villageIcon }).addTo(map);
        marker.bindPopup("<b>Kantor Desa {{ $profile->nama_desa ?? 'Kampung Baru' }}</b><br>{{ $profile->alamat_kantor ?? 'Balai Desa' }}").openPopup();

        // Marker Fasilitas bila ada koordinat
        @if(isset($facilities))
            @foreach($facilities as $f)
                @if($f->latitude && $f->longitude)
                    L.marker([{{ $f->latitude }}, {{ $f->longitude }}])
                        .addTo(map)
                        .bindPopup("<b>{{ $f->nama }}</b><br>{{ $f->kategori ?? 'Fasilitas Desa' }}");
                @endif
            @endforeach
        @endif
    });
</script>
@endpush
