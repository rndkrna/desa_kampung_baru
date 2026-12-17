@extends('layouts.app')

@section('head')
    <x-seo title="Agenda Kegiatan Desa" description="Jadwal acara, musyawarah, gotong royong, dan agenda kegiatan resmi Pemerintah Desa Kampung Baru."/>
@endsection

@section('content')
{{-- Hero Header --}}
<section class="bg-gradient-to-b from-village-primary to-village-secondary text-white py-12 md:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-white/75 mb-3 flex items-center gap-2" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-village-accent transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-white font-medium">Agenda Kegiatan</span>
        </nav>
        <h1 class="font-heading font-extrabold text-3xl md:text-4xl text-white tracking-tight">
            Agenda & Kegiatan Desa
        </h1>
        <p class="text-white/80 text-sm sm:text-base mt-2 max-w-2xl">
            Informasi jadwal resmi kegiatan kemasyarakatan, musyawarah desa, posyandu, dan program kerja pemerintah desa.
        </p>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-14">
    {{-- Agenda Mendatang --}}
    <div>
        <div class="flex items-center justify-between border-b border-village-border pb-4 mb-8">
            <div>
                <span class="badge bg-emerald-100 text-emerald-800 mb-1">Akan Datang</span>
                <h2 class="font-heading font-extrabold text-2xl text-village-primary">Jadwal Agenda Mendatang</h2>
            </div>
        </div>

        @if($upcomingEvents->count())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($upcomingEvents as $event)
                    <article class="card overflow-hidden border border-village-border card-hover flex flex-col">
                        <div class="aspect-[16/9] bg-village-primary/10 relative overflow-hidden">
                            @if($event->foto)
                                <img src="{{ Storage::url($event->foto) }}"
                                     alt="{{ $event->judul }}"
                                     onerror="this.onerror=null; this.src='{{ asset('images/default-event.jpg') }}';"
                                     loading="lazy"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-village-primary to-village-secondary text-white">
                                    <i data-lucide="calendar-days" class="w-12 h-12 text-village-accent"></i>
                                </div>
                            @endif
                            <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm rounded-xl px-3 py-1.5 text-center shadow">
                                <span class="block text-[10px] font-bold uppercase text-village-secondary">
                                    {{ $event->tanggal_mulai?->translatedFormat('M Y') }}
                                </span>
                                <span class="block font-heading font-black text-lg text-village-primary leading-none">
                                    {{ $event->tanggal_mulai?->format('d') }}
                                </span>
                            </div>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                <h3 class="font-heading font-bold text-lg text-village-primary leading-snug">
                                    {{ $event->judul }}
                                </h3>
                                @if($event->deskripsi)
                                    <p class="text-sm text-village-muted mt-2 line-clamp-3">{{ $event->deskripsi }}</p>
                                @endif
                            </div>

                            <div class="pt-3 border-t border-gray-100 space-y-1.5 text-xs text-village-muted">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-village-accent shrink-0"></i>
                                    <span>{{ $event->jam_mulai ? substr($event->jam_mulai, 0, 5) . ' WIB' : '08.00 WIB' }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-village-accent shrink-0"></i>
                                    <span class="truncate">{{ $event->lokasi }}</span>
                                </div>
                                @if($event->penyelenggara)
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="users" class="w-3.5 h-3.5 text-village-accent shrink-0"></i>
                                        <span class="truncate">{{ $event->penyelenggara }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $upcomingEvents->links() }}
            </div>
        @else
            <div class="card p-12 text-center border border-village-border text-village-muted">
                <i data-lucide="calendar-x" class="w-12 h-12 mx-auto text-gray-300 mb-3"></i>
                <p class="font-medium text-village-dark">Belum ada agenda kegiatan mendatang yang dijadwalkan.</p>
                <p class="text-xs mt-1">Silakan pantau warta berita atau hubungi kantor desa untuk informasi terbaru.</p>
            </div>
        @endif
    </div>

    {{-- Arsip Kegiatan Sebelumnya --}}
    @if($pastEvents->count())
        <div>
            <div class="border-b border-village-border pb-4 mb-6">
                <span class="badge bg-gray-100 text-gray-700 mb-1">Arsip</span>
                <h2 class="font-heading font-extrabold text-xl text-village-primary">Kegiatan yang Telah Dilaksanakan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($pastEvents as $past)
                    <div class="card p-4 border border-village-border flex items-start gap-4">
                        <div class="w-14 h-14 rounded-xl bg-gray-100 text-village-primary flex flex-col items-center justify-center shrink-0">
                            <span class="text-[10px] font-bold uppercase">{{ $past->tanggal_mulai?->translatedFormat('M') }}</span>
                            <span class="font-heading font-extrabold text-lg leading-none">{{ $past->tanggal_mulai?->format('d') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-heading font-bold text-sm text-village-primary truncate">{{ $past->judul }}</h3>
                            <p class="text-xs text-village-muted mt-1">{{ $past->lokasi }} &bull; {{ $past->tanggal_mulai?->translatedFormat('d F Y') }}</p>
                            @if($past->deskripsi)
                                <p class="text-xs text-gray-600 mt-1 line-clamp-2">{{ $past->deskripsi }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
