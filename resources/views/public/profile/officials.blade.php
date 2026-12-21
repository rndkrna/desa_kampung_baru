@extends('layouts.app')

@section('title', 'Pemerintahan Desa — ' . ($profile?->nama_desa ?? 'Pemerintah Desa Kampung Baru'))
@section('meta_description', 'Susunan organisasi Kepala Desa, Perangkat Desa, Badan Permusyawaratan Desa (BPD), LPM, dan Lembaga Kemasyarakatan Desa Kampung Baru.')

@section('content')

<!-- Header Breadcrumb & Judul -->
<div class="bg-gradient-to-b from-village-primary to-village-secondary text-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs text-white/70 mb-3">
            <a href="{{ url('/') }}" class="hover:text-village-accent transition-colors">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-white font-medium">Pemerintahan Desa</span>
        </div>
        <h1 class="font-heading font-black text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight">
            Pemerintahan & Kelembagaan Desa
        </h1>
        <p class="text-white/80 text-sm sm:text-base mt-2 max-w-2xl">
            Aparatur pelayan masyarakat yang berdedikasi membangun Desa Kampung Baru secara profesional, transparan, dan akuntabel.
        </p>
    </div>
</div>

<div class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">

        <!-- =========================================================
             1. KEPALA DESA & PERANGKAT DESA
             ========================================================= -->
        <section data-reveal>
            <div class="border-b border-village-border pb-4 mb-8">
                <span class="badge-green mb-1">Aparatur Utama</span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-village-primary">
                    Kepala Desa & Perangkat Desa
                </h2>
                <p class="text-village-muted text-sm mt-1">
                    Unsur pimpinan dan pembantu Kepala Desa dalam melaksanakan tugas dan wewenang pemerintahan desa.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($perangkat as $official)
                    <div class="card overflow-hidden card-hover border border-village-border text-center group">
                        <!-- Foto Pejabat -->
                        <div class="relative aspect-[3/4] w-full bg-gray-100 overflow-hidden">
                            @if($official->foto)
                                <img
                                    src="{{ asset('storage/' . $official->foto) }}"
                                    alt="{{ $official->nama }}"
                                    onerror="this.onerror=null; this.src='{{ asset('images/default-avatar.png') }}';"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-350"
                                >
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-b from-village-primary to-village-secondary text-white">
                                    <i data-lucide="user" class="w-20 h-20 text-village-accent/70"></i>
                                    <span class="text-[10px] uppercase font-semibold mt-2 tracking-wider text-white/80">Foto Aparatur</span>
                                </div>
                            @endif

                            <div class="absolute top-3 right-3">
                                <span class="badge bg-village-primary text-village-accent text-[11px] font-semibold px-2 py-0.5 rounded shadow">
                                    {{ $official->jabatan }}
                                </span>
                            </div>
                        </div>

                        <!-- Keterangan Pejabat -->
                        <div class="p-5">
                            <h3 class="font-heading font-bold text-base text-village-primary group-hover:text-village-secondary transition-colors">
                                {{ $official->nama }}
                            </h3>
                            <p class="text-xs font-semibold text-village-secondary mt-1">
                                {{ $official->jabatan }}
                            </p>
                            @if($official->nip)
                                <p class="text-[11px] text-village-muted mt-0.5">
                                    NIP: {{ $official->nip }}
                                </p>
                            @endif
                            @if($official->periode_mulai && $official->periode_selesai)
                                <p class="text-[11px] text-village-muted mt-1 inline-block bg-gray-50 px-2.5 py-0.5 rounded">
                                    Periode: {{ $official->periode_mulai }} – {{ $official->periode_selesai }}
                                </p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-village-muted">
                        <p>Data aparatur perangkat desa sedang diperbarui.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- =========================================================
             2. KEPALA DUSUN & PENGURUS DUSUN
             ========================================================= -->
        @if(isset($dusun) && $dusun->isNotEmpty())
            <section data-reveal>
                <div class="border-b border-village-border pb-4 mb-8">
                    <span class="badge-green mb-1">Kewilayahan Dusun</span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-village-primary">
                        Kepala Dusun & Pengurus Dusun
                    </h2>
                    <p class="text-village-muted text-sm mt-1">
                        Unsur kewilayahan yang membantu Kepala Desa dalam penyelenggaraan pemerintahan dan pelayanan masyarakat di tingkat dusun.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($dusun as $official)
                        <div class="card overflow-hidden card-hover border border-village-border text-center group">
                            <div class="relative aspect-[3/4] w-full bg-gray-100 overflow-hidden">
                                @if($official->foto)
                                    <img
                                        src="{{ asset('storage/' . $official->foto) }}"
                                        alt="{{ $official->nama }}"
                                        onerror="this.onerror=null; this.src='{{ asset('images/default-avatar.png') }}';"
                                        loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-350"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-b from-village-primary to-village-secondary text-white">
                                        <i data-lucide="user" class="w-20 h-20 text-village-accent/70"></i>
                                        <span class="text-[10px] uppercase font-semibold mt-2 tracking-wider text-white/80">Foto Pengurus Dusun</span>
                                    </div>
                                @endif

                                <div class="absolute top-3 right-3">
                                    <span class="badge bg-village-primary text-village-accent text-[11px] font-semibold px-2 py-0.5 rounded shadow">
                                        {{ $official->jabatan }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-5">
                                <h3 class="font-heading font-bold text-base text-village-primary group-hover:text-village-secondary transition-colors">
                                    {{ $official->nama }}
                                </h3>
                                <p class="text-xs font-semibold text-village-secondary mt-1">
                                    {{ $official->jabatan }}
                                </p>
                                @if($official->nip)
                                    <p class="text-[11px] text-village-muted mt-0.5">
                                        NIP: {{ $official->nip }}
                                    </p>
                                @endif
                                @if($official->periode_mulai && $official->periode_selesai)
                                    <p class="text-[11px] text-village-muted mt-1 inline-block bg-gray-50 px-2.5 py-0.5 rounded">
                                        Periode: {{ $official->periode_mulai }} – {{ $official->periode_selesai }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- =========================================================
             3. BADAN PERMUSYAWARATAN DESA (BPD)
             ========================================================= -->
        @if($bpd->isNotEmpty())
            <section data-reveal>
                <div class="border-b border-village-border pb-4 mb-8">
                    <span class="badge-accent mb-1">Fungsi Pengawasan & Legislasi</span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-village-primary">
                        Badan Permusyawaratan Desa (BPD)
                    </h2>
                    <p class="text-village-muted text-sm mt-1">
                        Lembaga yang melaksanakan fungsi pemerintahan desa bersama Kepala Desa, menampung dan menyalurkan aspirasi masyarakat.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($bpd as $official)
                        <div class="card p-5 border border-village-border text-center card-hover">
                            <div class="w-16 h-16 mx-auto rounded-full bg-village-accent/20 text-amber-900 flex items-center justify-center mb-3">
                                <i data-lucide="scale" class="w-8 h-8 text-village-accent"></i>
                            </div>
                            <h3 class="font-heading font-bold text-base text-village-primary">
                                {{ $official->nama }}
                            </h3>
                            <p class="text-xs font-semibold text-village-secondary mt-1">
                                {{ $official->jabatan }}
                            </p>
                            @if($official->periode_mulai)
                                <p class="text-[11px] text-village-muted mt-1">
                                    Periode: {{ $official->periode_mulai }} – {{ $official->periode_selesai ?? 'Sekarang' }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if($lpm->isNotEmpty())
            <section data-reveal>
                <div class="border-b border-village-border pb-4 mb-8">
                    <span class="badge-green mb-1">Partisipasi & Pembangunan</span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-village-primary">
                        Lembaga Pemberdayaan Masyarakat (LPM)
                    </h2>
                    <p class="text-village-muted text-sm mt-1">
                        Mitra pemerintah desa dalam menyusun rencana pembangunan partisipatif dan menggerakkan swadaya masyarakat.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($lpm as $official)
                        <div class="card p-5 border border-village-border text-center card-hover">
                            <div class="w-16 h-16 mx-auto rounded-full bg-village-primary/10 text-village-primary flex items-center justify-center mb-3">
                                <i data-lucide="users" class="w-8 h-8"></i>
                            </div>
                            <h3 class="font-heading font-bold text-base text-village-primary">
                                {{ $official->nama }}
                            </h3>
                            <p class="text-xs font-semibold text-village-secondary mt-1">
                                {{ $official->jabatan }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- =========================================================
             3. TIM PENGGERAK PKK DESA
             ========================================================= -->
        @if($pkk->isNotEmpty())
            <section data-reveal>
                <div class="border-b border-village-border pb-4 mb-8">
                    <span class="badge-green mb-1">Pemberdayaan Kesejahteraan Keluarga</span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-village-primary">
                        Tim Penggerak PKK Desa
                    </h2>
                    <p class="text-village-muted text-sm mt-1">
                        Gerakan pembangunan masyarakat yang tumbuh dari bawah untuk mewujudkan keluarga yang beriman, sehat, dan berdaya.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($pkk as $official)
                        <div class="card p-5 border border-village-border text-center card-hover">
                            <div class="w-16 h-16 mx-auto rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center mb-3">
                                <i data-lucide="heart-handshake" class="w-8 h-8"></i>
                            </div>
                            <h3 class="font-heading font-bold text-base text-village-primary">
                                {{ $official->nama }}
                            </h3>
                            <p class="text-xs font-semibold text-village-secondary mt-1">
                                {{ $official->jabatan }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</div>

@endsection
