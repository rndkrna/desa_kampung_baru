@extends('layouts.app')

@section('title', 'Profil Desa — ' . ($profile?->nama_desa ?? 'Pemerintah Desa Kampung Baru'))
@section('meta_description', 'Kenali sejarah, visi dan misi, kondisi geografis, serta potensi unggulan Pemerintah Desa Kampung Baru.')

@section('content')

<!-- Header Breadcrumb & Judul Halaman -->
<div class="bg-gradient-to-b from-village-primary to-village-secondary text-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs text-white/70 mb-3">
            <a href="{{ url('/') }}" class="hover:text-village-accent transition-colors">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-white font-medium">Profil Desa</span>
        </div>
        <h1 class="font-heading font-black text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight">
            Profil {{ $profile?->nama_desa ?? 'Desa Kampung Baru' }}
        </h1>
        <p class="text-white/80 text-sm sm:text-base mt-2 max-w-2xl">
            Informasi lengkap mengenai sejarah berdirinya desa, visi-misi pembangunan, batas wilayah, dan potensi sumber daya lokal.
        </p>
    </div>
</div>

<!-- Konten Utama Profil (Tab Alpine.js + Sidebar Info Ringkas) -->
<div class="py-12 md:py-16 bg-white"
     x-data="{
         validTabs: ['sejarah', 'visi-misi', 'geografis', 'potensi', 'program'],
         activeTab: 'sejarah',
         init() {
             const syncHash = () => {
                 const h = window.location.hash.replace('#', '');
                 if (this.validTabs.includes(h)) this.activeTab = h;
             };
             syncHash();
             window.addEventListener('hashchange', syncHash);
         }
     }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- KIRI (8 Kolom): Tab Navigasi & Konten Detail -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Tab Navigasi Horizontal -->
                <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-village-border no-scrollbar">
                    <button
                        @click="activeTab = 'sejarah'; window.location.hash = 'sejarah'"
                        :class="activeTab === 'sejarah' ? 'bg-village-primary text-white shadow-sm' : 'bg-gray-100 text-village-dark hover:bg-gray-200'"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-heading font-semibold whitespace-nowrap transition-all flex items-center gap-2"
                    >
                        <i data-lucide="history" class="w-4 h-4"></i>
                        <span>Sejarah Desa</span>
                    </button>

                    <button
                        @click="activeTab = 'visi-misi'; window.location.hash = 'visi-misi'"
                        :class="activeTab === 'visi-misi' ? 'bg-village-primary text-white shadow-sm' : 'bg-gray-100 text-village-dark hover:bg-gray-200'"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-heading font-semibold whitespace-nowrap transition-all flex items-center gap-2"
                    >
                        <i data-lucide="target" class="w-4 h-4"></i>
                        <span>Visi & Misi</span>
                    </button>

                    <button
                        @click="activeTab = 'geografis'; window.location.hash = 'geografis'"
                        :class="activeTab === 'geografis' ? 'bg-village-primary text-white shadow-sm' : 'bg-gray-100 text-village-dark hover:bg-gray-200'"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-heading font-semibold whitespace-nowrap transition-all flex items-center gap-2"
                    >
                        <i data-lucide="map" class="w-4 h-4"></i>
                        <span>Kondisi Geografis</span>
                    </button>

                    <button
                        @click="activeTab = 'potensi'; window.location.hash = 'potensi'"
                        :class="activeTab === 'potensi' ? 'bg-village-primary text-white shadow-sm' : 'bg-gray-100 text-village-dark hover:bg-gray-200'"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-heading font-semibold whitespace-nowrap transition-all flex items-center gap-2"
                    >
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                        <span>Potensi Desa</span>
                    </button>

                    <button
                        @click="activeTab = 'program'; window.location.hash = 'program'"
                        :class="activeTab === 'program' ? 'bg-village-primary text-white shadow-sm' : 'bg-gray-100 text-village-dark hover:bg-gray-200'"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-heading font-semibold whitespace-nowrap transition-all flex items-center gap-2"
                    >
                        <i data-lucide="check-square" class="w-4 h-4"></i>
                        <span>Program Kerja</span>
                    </button>
                </div>

                <!-- 1. Konten Tab: Sejarah Desa -->
                <div x-show="activeTab === 'sejarah'" x-transition class="card p-6 sm:p-8 border border-village-border">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-lg bg-village-primary/10 text-village-primary flex items-center justify-center">
                            <i data-lucide="history" class="w-5 h-5"></i>
                        </span>
                        <h2 class="font-heading font-extrabold text-2xl text-village-primary">Sejarah Berdirinya Desa</h2>
                    </div>
                    <div class="prose-desa text-sm sm:text-base leading-relaxed">
                        @if($profile?->sejarah)
                            {!! \App\Helpers\HtmlSanitizer::clean($profile->sejarah) !!}
                        @else
                            <p>Desa Kampung Baru terbentuk dari persatuan masyarakat yang berpegang teguh pada nilai-nilai kebersamaan dan gotong royong.</p>
                        @endif
                    </div>
                </div>

                <!-- 2. Konten Tab: Visi & Misi -->
                <div x-show="activeTab === 'visi-misi'" x-transition style="display: none;" class="card p-6 sm:p-8 border border-village-border space-y-6">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-8 h-8 rounded-lg bg-village-accent/20 text-amber-900 flex items-center justify-center">
                                <i data-lucide="target" class="w-5 h-5 text-village-accent"></i>
                            </span>
                            <h2 class="font-heading font-extrabold text-2xl text-village-primary">Visi Desa</h2>
                        </div>
                        <div class="p-5 rounded-xl bg-village-bg border-l-4 border-village-accent text-village-dark font-medium italic text-base sm:text-lg">
                            @if($profile?->visi)
                                {!! \App\Helpers\HtmlSanitizer::clean($profile->visi) !!}
                            @else
                                "Terwujudnya Desa Kampung Baru yang Maju, Mandiri, Religius, Sejahtera, dan Berbasis Digital."
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-8 h-8 rounded-lg bg-village-primary/10 text-village-primary flex items-center justify-center">
                                <i data-lucide="list-checks" class="w-5 h-5"></i>
                            </span>
                            <h2 class="font-heading font-extrabold text-2xl text-village-primary">Misi Pembangunan</h2>
                        </div>
                        <div class="prose-desa text-sm sm:text-base leading-relaxed">
                            @if($profile?->misi)
                                {!! \App\Helpers\HtmlSanitizer::clean($profile->misi) !!}
                            @else
                                <ul class="list-disc list-inside space-y-2">
                                    <li>Mewujudkan tata kelola pemerintahan yang bersih dan transparan.</li>
                                    <li>Meningkatkan kualitas pelayanan publik berbasis digital.</li>
                                    <li>Memajukan perekonomian warga melalui optimalisasi UMKM dan pertanian.</li>
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 3. Konten Tab: Kondisi Geografis -->
                <div x-show="activeTab === 'geografis'" x-transition style="display: none;" class="card p-6 sm:p-8 border border-village-border">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                            <i data-lucide="map" class="w-5 h-5"></i>
                        </span>
                        <h2 class="font-heading font-extrabold text-2xl text-village-primary">Letak & Kondisi Geografis</h2>
                    </div>
                    <div class="prose-desa text-sm sm:text-base leading-relaxed">
                        @if($profile?->kondisi_geografis)
                            {!! \App\Helpers\HtmlSanitizer::clean($profile->kondisi_geografis) !!}
                        @else
                            <p>Desa Kampung Baru terletak pada wilayah dataran subur yang strategis untuk pertanian dan pemukiman.</p>
                        @endif
                    </div>
                </div>

                <!-- 4. Konten Tab: Potensi Desa -->
                <div x-show="activeTab === 'potensi'" x-transition style="display: none;" class="card p-6 sm:p-8 border border-village-border">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                            <i data-lucide="sparkles" class="w-5 h-5"></i>
                        </span>
                        <h2 class="font-heading font-extrabold text-2xl text-village-primary">Potensi Sumber Daya Desa</h2>
                    </div>
                    <div class="prose-desa text-sm sm:text-base leading-relaxed">
                        @if($profile?->potensi_desa)
                            {!! \App\Helpers\HtmlSanitizer::clean($profile->potensi_desa) !!}
                        @else
                            <p>Potensi utama desa meliputi sektor pertanian organik, peternakan, serta kerajinan dan kuliner UMKM lokal.</p>
                        @endif
                    </div>
                </div>

                <!-- 5. Konten Tab: Program Kerja -->
                <div x-show="activeTab === 'program'" x-transition style="display: none;" class="card p-6 sm:p-8 border border-village-border">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                            <i data-lucide="check-square" class="w-5 h-5"></i>
                        </span>
                        <h2 class="font-heading font-extrabold text-2xl text-village-primary">Program Kerja Prioritas</h2>
                    </div>
                    <div class="prose-desa text-sm sm:text-base leading-relaxed">
                        @if($profile?->program_kerja)
                            {!! \App\Helpers\HtmlSanitizer::clean($profile->program_kerja) !!}
                        @else
                            <p>Program prioritas difokuskan pada peningkatan infrastruktur jalan lingkungan, pelayanan terpadu, dan pemberdayaan ekonomi masyarakat.</p>
                        @endif
                    </div>
                </div>

            </div>

            <!-- KANAN (4 Kolom): Kartu Data Identitas & Kontak Singkat -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Kartu Identitas Desa -->
                <div class="card p-6 border border-village-border bg-village-bg">
                    <h3 class="font-heading font-bold text-lg text-village-primary mb-4 flex items-center gap-2">
                        <i data-lucide="info" class="w-5 h-5 text-village-accent"></i>
                        <span>Identitas Wilayah</span>
                    </h3>

                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex justify-between py-2 border-b border-gray-200">
                            <span class="text-village-muted">Nama Desa</span>
                            <span class="font-semibold text-village-dark">{{ $profile?->nama_desa ?? 'Desa Kampung Baru' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-200">
                            <span class="text-village-muted">Kecamatan</span>
                            <span class="font-semibold text-village-dark">{{ $profile?->kecamatan ?? 'Makmur' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-200">
                            <span class="text-village-muted">Kabupaten</span>
                            <span class="font-semibold text-village-dark">{{ $profile?->kabupaten ?? 'Sejahtera' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-200">
                            <span class="text-village-muted">Provinsi</span>
                            <span class="font-semibold text-village-dark">{{ $profile?->provinsi ?? 'Jawa Barat' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-200">
                            <span class="text-village-muted">Kode Pos</span>
                            <span class="font-semibold text-village-dark">{{ $profile?->kode_pos ?? '40123' }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-village-muted">Jam Pelayanan</span>
                            <span class="font-semibold text-village-dark text-right">{{ $profile?->jam_pelayanan ?? '08.00 – 15.00 WIB' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Banner Tautan ke Struktur Pemerintahan -->
                <div class="card p-6 bg-village-primary text-white border-0 shadow-lg text-center space-y-3">
                    <div class="w-12 h-12 mx-auto rounded-full bg-white/10 flex items-center justify-center text-village-accent">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <h4 class="font-heading font-bold text-lg text-white">Struktur Pemerintahan</h4>
                    <p class="text-xs text-white/80 leading-relaxed">
                        Ketahui susunan perangkat desa, anggota BPD, LPM, dan pengurus TP-PKK Desa Kampung Baru.
                    </p>
                    <a href="{{ url('/pemerintahan') }}" class="btn bg-village-accent text-village-dark hover:brightness-110 text-xs py-2.5 px-4 rounded-xl font-semibold inline-flex items-center gap-1.5 shadow">
                        <span>Lihat Perangkat Desa</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection
