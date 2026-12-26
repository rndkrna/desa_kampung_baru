@extends('layouts.app')

@section('title', 'Beranda Resmi — ' . ($profile?->nama_desa ?? 'Pemerintah Desa Kampung Baru'))
@section('meta_description', 'Portal resmi Pemerintah Desa Kampung Baru. Temukan informasi pemerintahan, pelayanan publik, potensi desa, dan kabar terbaru.')

@section('content')

<!-- ===================================================================
     1. HERO / BANNER CAROUSEL (Swiper.js)
     =================================================================== -->
<section class="relative w-full overflow-hidden bg-village-primary text-white" aria-label="Banner Utama">
    <div class="swiper hero-swiper w-full h-[580px] sm:h-[640px] lg:h-[720px]">
        <div class="swiper-wrapper">

            <!-- Slide 1: Visi Utama & Sambutan -->
            <div class="swiper-slide relative flex items-center justify-center">
                @if($profile?->foto_kantor_url)
                    <img src="{{ $profile->foto_kantor_url }}" alt="Foto {{ $profile?->nama_desa ?? 'Desa Kampung Baru' }}" class="absolute inset-0 w-full h-full object-cover z-0">
                    <div class="absolute inset-0 z-10" style="background: linear-gradient(90deg, rgba(23, 75, 58, 0.90) 0%, rgba(23, 75, 58, 0.72) 55%, rgba(23, 75, 58, 0.35) 100%);"></div>
                @else
                    <!-- Background Gradient / Pattern -->
                    <div class="absolute inset-0 bg-gradient-to-r from-village-primary via-village-primary/90 to-village-secondary/80 z-10"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(#D6A84B_1px,transparent_1px)] [background-size:24px_24px] opacity-15"></div>
                @endif

                <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-24 sm:py-20 w-full">
                    <div class="max-w-3xl space-y-6">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-village-accent/20 border border-village-accent/40 text-village-accent text-xs sm:text-sm font-semibold tracking-wider uppercase backdrop-blur-sm animate-pulse">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            <span>WEBSITE RESMI PEMERINTAH {{ strtoupper($profile?->nama_desa ?? 'DESA KAMPUNG BARU') }}</span>
                        </div>

                        <h1 class="font-heading font-black text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-tight drop-shadow-md">
                            Bersama Membangun Desa yang <span class="text-village-accent underline decoration-village-accent/50 decoration-wavy decoration-2">Maju, Mandiri</span>, & Sejahtera
                        </h1>

                        <p class="text-base sm:text-lg lg:text-xl text-white/85 leading-relaxed font-sans max-w-2xl">
                            Selamat datang di portal pelayanan dan informasi publik resmi. Mengintegrasikan pelayanan administrasi, transparansi anggaran, dan potensi lokal dalam satu sentuhan digital.
                        </p>

                        <div class="flex items-center gap-4 pt-4 flex-wrap">
                            <a href="#quick-access" class="btn bg-village-accent text-village-dark hover:brightness-110 shadow-lg px-6 py-3.5 rounded-xl font-heading font-bold text-sm sm:text-base flex items-center gap-2 transition-all">
                                <i data-lucide="compass" class="w-5 h-5"></i>
                                <span>Jelajahi Desa</span>
                            </a>
                            <a href="{{ url('/layanan') }}" class="btn border-2 border-white/80 text-white hover:bg-white hover:text-village-primary px-6 py-3.5 rounded-xl font-heading font-semibold text-sm sm:text-base flex items-center gap-2 transition-all">
                                <i data-lucide="file-text" class="w-5 h-5"></i>
                                <span>Lihat Layanan Warga</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2: Pelayanan Online & Keterbukaan -->
            <div class="swiper-slide relative flex items-center justify-center">
                @if($profile?->foto_kantor_url)
                    <img src="{{ $profile->foto_kantor_url }}" alt="Foto {{ $profile?->nama_desa ?? 'Desa Kampung Baru' }}" class="absolute inset-0 w-full h-full object-cover z-0">
                    <div class="absolute inset-0 z-10" style="background: linear-gradient(90deg, rgba(46, 118, 88, 0.90) 0%, rgba(23, 75, 58, 0.75) 55%, rgba(38, 51, 45, 0.40) 100%);"></div>
                @else
                    <div class="absolute inset-0 bg-gradient-to-r from-village-secondary via-village-primary to-village-dark z-10"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:28px_28px] opacity-10"></div>
                @endif

                <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-24 sm:py-20 w-full">
                    <div class="max-w-3xl space-y-6">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/30 text-white text-xs sm:text-sm font-semibold tracking-wider uppercase backdrop-blur-sm">
                            <i data-lucide="shield-check" class="w-4 h-4 text-village-accent"></i>
                            <span>PELAYANAN PUBLIK TRANSPARAN</span>
                        </div>

                        <h2 class="font-heading font-black text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-tight drop-shadow-md">
                            Kemudahan Administrasi Surat Tanpa Antre di Kantor
                        </h2>

                        <p class="text-base sm:text-lg lg:text-xl text-white/85 leading-relaxed font-sans max-w-2xl">
                            Ajukan Surat Keterangan Usaha, Domisili, dan pengantar administrasi lainnya secara online kapan saja dari kenyamanan rumah Anda.
                        </p>

                        <div class="flex items-center gap-4 pt-4 flex-wrap">
                            <a href="{{ url('/layanan') }}" class="btn bg-village-accent text-village-dark hover:brightness-110 shadow-lg px-6 py-3.5 rounded-xl font-heading font-bold text-sm sm:text-base flex items-center gap-2 transition-all">
                                <i data-lucide="send" class="w-5 h-5"></i>
                                <span>Ajukan Surat Sekarang</span>
                            </a>
                            <a href="{{ url('/layanan/cek-status') }}" class="btn border-2 border-white/80 text-white hover:bg-white hover:text-village-primary px-6 py-3.5 rounded-xl font-heading font-semibold text-sm sm:text-base flex items-center gap-2 transition-all">
                                <i data-lucide="search" class="w-5 h-5"></i>
                                <span>Cek Status Pengajuan</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3: Aspirasi Warga & Transparansi APBDes -->
            <div class="swiper-slide relative flex items-center justify-center">
                @if($profile?->foto_kantor_url)
                    <img src="{{ $profile->foto_kantor_url }}" alt="Foto {{ $profile?->nama_desa ?? 'Desa Kampung Baru' }}" class="absolute inset-0 w-full h-full object-cover z-0">
                    <div class="absolute inset-0 z-10" style="background: linear-gradient(90deg, rgba(23, 75, 58, 0.92) 0%, rgba(6, 78, 59, 0.75) 55%, rgba(23, 75, 58, 0.38) 100%);"></div>
                @else
                    <div class="absolute inset-0 bg-gradient-to-r from-village-primary via-emerald-950 to-village-primary z-10"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(#D6A84B_1px,transparent_1px)] [background-size:20px_20px] opacity-10"></div>
                @endif

                <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-24 sm:py-20 w-full">
                    <div class="max-w-3xl space-y-6">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-village-accent/20 border border-village-accent/40 text-village-accent text-xs sm:text-sm font-semibold tracking-wider uppercase backdrop-blur-sm">
                            <i data-lucide="landmark" class="w-4 h-4"></i>
                            <span>AKUNTABILITAS & PARTISIPASI WARGA</span>
                        </div>

                        <h2 class="font-heading font-black text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-tight drop-shadow-md">
                            Keterbukaan APBDes & Sarana Aspirasi Langsung
                        </h2>

                        <p class="text-base sm:text-lg lg:text-xl text-white/85 leading-relaxed font-sans max-w-2xl">
                            Pantau alokasi Dana Desa dan sampaikan aspirasi, kritik, serta saran konstruktif untuk percepatan pembangunan di lingkungan Anda.
                        </p>

                        <div class="flex items-center gap-4 pt-4 flex-wrap">
                            <a href="{{ url('/transparansi') }}" class="btn bg-village-accent text-village-dark hover:brightness-110 shadow-lg px-6 py-3.5 rounded-xl font-heading font-bold text-sm sm:text-base flex items-center gap-2 transition-all">
                                <i data-lucide="pie-chart" class="w-5 h-5"></i>
                                <span>Lihat APBDes {{ $budget?->tahun_anggaran ?? date('Y') }}</span>
                            </a>
                            <a href="{{ url('/aspirasi') }}" class="btn border-2 border-white/80 text-white hover:bg-white hover:text-village-primary px-6 py-3.5 rounded-xl font-heading font-semibold text-sm sm:text-base flex items-center gap-2 transition-all">
                                <i data-lucide="message-square" class="w-5 h-5"></i>
                                <span>Kirim Aspirasi</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Kontrol Swiper (Pagination & Navigation) -->
        <div class="swiper-pagination !bottom-6"></div>
        <div class="swiper-button-prev !text-village-accent !hidden sm:!flex after:!text-2xl"></div>
        <div class="swiper-button-next !text-village-accent !hidden sm:!flex after:!text-2xl"></div>
    </div>
</section>

<!-- ===================================================================
     2. AKSES CEPAT (Quick Links - 6 Kartu Utama)
     =================================================================== -->
<section id="quick-access" class="py-16 md:py-20 bg-white" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-village-primary/10 text-village-primary text-xs font-semibold uppercase tracking-wider mb-2">
                <i data-lucide="zap" class="w-3.5 h-3.5 text-village-accent"></i>
                Layanan Terpadu
            </span>
            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-village-primary tracking-tight">
                Akses Cepat Informasi Desa
            </h2>
            <p class="text-village-muted text-base sm:text-lg mt-3">
                Pilih menu informasi atau layanan administrasi yang Anda butuhkan secara langsung.
            </p>
        </div>

        <!-- 6 Kartu Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-6">

            <!-- 1. Profil Desa -->
            <a href="{{ url('/profil') }}" class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-white via-white to-emerald-50/50 p-4 sm:p-6 border border-village-border/80 shadow-sm hover:shadow-xl hover:border-village-primary/40 hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-village-primary to-emerald-400 opacity-75 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-village-primary/10 text-village-primary ring-1 ring-village-primary/15 shadow-sm flex items-center justify-center shrink-0 group-hover:bg-village-primary group-hover:text-village-accent group-hover:scale-105 transition-all duration-300">
                        <i data-lucide="building-2" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm sm:text-lg text-village-primary group-hover:text-village-secondary transition-colors leading-snug">
                            Profil Desa
                        </h3>
                        <p class="text-xs sm:text-sm text-village-muted mt-1 leading-relaxed line-clamp-2 sm:line-clamp-none">
                            Kenali sejarah, visi-misi, wilayah geografis, dan potensi unggulan desa kami.
                        </p>
                    </div>
                </div>
                <div class="pt-3 mt-3 sm:pt-4 sm:mt-4 flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-village-primary/5 text-[11px] sm:text-xs font-semibold text-village-primary group-hover:bg-emerald-700 group-hover:!text-white transition-colors truncate">
                        <span>Selengkapnya</span>
                        <i data-lucide="arrow-right" class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 transition-transform group-hover:translate-x-0.5 duration-200"></i>
                    </span>
                </div>
            </a>

            <!-- 2. Pemerintahan Desa -->
            <a href="{{ url('/pemerintahan') }}" class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-white via-white to-teal-50/50 p-4 sm:p-6 border border-village-border/80 shadow-sm hover:shadow-xl hover:border-emerald-500/40 hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-600 to-teal-400 opacity-75 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200/70 shadow-sm flex items-center justify-center shrink-0 group-hover:bg-emerald-700 group-hover:!text-white group-hover:scale-105 transition-all duration-300">
                        <i data-lucide="users" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm sm:text-lg text-village-primary group-hover:text-village-secondary transition-colors leading-snug">
                            Pemerintahan Desa
                        </h3>
                        <p class="text-xs sm:text-sm text-village-muted mt-1 leading-relaxed line-clamp-2 sm:line-clamp-none">
                            Lihat struktur organisasi Kepala Desa, Perangkat, BPD, LPM, dan Lembaga Desa.
                        </p>
                    </div>
                </div>
                <div class="pt-3 mt-3 sm:pt-4 sm:mt-4 flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-[11px] sm:text-xs font-semibold text-emerald-800 group-hover:bg-emerald-700 group-hover:!text-white transition-colors truncate">
                        <span>Lihat Struktur</span>
                        <i data-lucide="arrow-right" class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 transition-transform group-hover:translate-x-0.5 duration-200"></i>
                    </span>
                </div>
            </a>

            <!-- 3. Statistik Penduduk -->
            <a href="{{ url('/statistik') }}" class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-white via-white to-blue-50/50 p-4 sm:p-6 border border-village-border/80 shadow-sm hover:shadow-xl hover:border-blue-500/40 hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-600 to-sky-400 opacity-75 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-blue-50 text-blue-700 ring-1 ring-blue-200/70 shadow-sm flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:!text-white group-hover:scale-105 transition-all duration-300">
                        <i data-lucide="bar-chart-3" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm sm:text-lg text-village-primary group-hover:text-village-secondary transition-colors leading-snug">
                            Statistik Desa
                        </h3>
                        <p class="text-xs sm:text-sm text-village-muted mt-1 leading-relaxed line-clamp-2 sm:line-clamp-none">
                            Pelajari ringkasan data kependudukan, kelompok usia, dan profesi yang telah diverifikasi.
                        </p>
                    </div>
                </div>
                <div class="pt-3 mt-3 sm:pt-4 sm:mt-4 flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 text-[11px] sm:text-xs font-semibold text-blue-700 group-hover:bg-blue-600 group-hover:!text-white transition-colors truncate">
                        <span>Data Penduduk</span>
                        <i data-lucide="arrow-right" class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 transition-transform group-hover:translate-x-0.5 duration-200"></i>
                    </span>
                </div>
            </a>

            <!-- 4. Layanan Administrasi -->
            <a href="{{ url('/layanan') }}" class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-white via-white to-amber-50/50 p-4 sm:p-6 border border-village-border/80 shadow-sm hover:shadow-xl hover:border-amber-500/40 hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 to-yellow-400 opacity-75 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-amber-50 text-amber-800 ring-1 ring-amber-200/70 shadow-sm flex items-center justify-center shrink-0 group-hover:bg-amber-600 group-hover:!text-white group-hover:scale-105 transition-all duration-300">
                        <i data-lucide="file-check-2" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm sm:text-lg text-village-primary group-hover:text-village-secondary transition-colors leading-snug">
                            Layanan Surat Online
                        </h3>
                        <p class="text-xs sm:text-sm text-village-muted mt-1 leading-relaxed line-clamp-2 sm:line-clamp-none">
                            Temukan persyaratan dokumen dan ajukan permohonan surat administrasi secara daring.
                        </p>
                    </div>
                </div>
                <div class="pt-3 mt-3 sm:pt-4 sm:mt-4 flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-[11px] sm:text-xs font-semibold text-amber-800 group-hover:bg-amber-600 group-hover:!text-white transition-colors truncate">
                        <span>Ajukan Surat</span>
                        <i data-lucide="arrow-right" class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 transition-transform group-hover:translate-x-0.5 duration-200"></i>
                    </span>
                </div>
            </a>

            <!-- 5. Transparansi APBDes -->
            <a href="{{ url('/transparansi') }}" class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-white via-white to-purple-50/50 p-4 sm:p-6 border border-village-border/80 shadow-sm hover:shadow-xl hover:border-purple-500/40 hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-purple-600 to-fuchsia-400 opacity-75 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-purple-50 text-purple-700 ring-1 ring-purple-200/70 shadow-sm flex items-center justify-center shrink-0 group-hover:bg-purple-600 group-hover:!text-white group-hover:scale-105 transition-all duration-300">
                        <i data-lucide="landmark" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm sm:text-lg text-village-primary group-hover:text-village-secondary transition-colors leading-snug">
                            Transparansi APBDes
                        </h3>
                        <p class="text-xs sm:text-sm text-village-muted mt-1 leading-relaxed line-clamp-2 sm:line-clamp-none">
                            Akses informasi terbuka pendapatan, belanja, dan realisasi pembangunan fisik desa.
                        </p>
                    </div>
                </div>
                <div class="pt-3 mt-3 sm:pt-4 sm:mt-4 flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-purple-50 text-[11px] sm:text-xs font-semibold text-purple-700 group-hover:bg-purple-600 group-hover:!text-white transition-colors truncate">
                        <span>Rincian Anggaran</span>
                        <i data-lucide="arrow-right" class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 transition-transform group-hover:translate-x-0.5 duration-200"></i>
                    </span>
                </div>
            </a>

            <!-- 6. Aspirasi Masyarakat -->
            <a href="{{ url('/aspirasi') }}" class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-white via-white to-rose-50/50 p-4 sm:p-6 border border-village-border/80 shadow-sm hover:shadow-xl hover:border-rose-500/40 hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-rose-500 to-pink-400 opacity-75 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-rose-50 text-rose-700 ring-1 ring-rose-200/70 shadow-sm flex items-center justify-center shrink-0 group-hover:bg-rose-600 group-hover:!text-white group-hover:scale-105 transition-all duration-300">
                        <i data-lucide="message-square-heart" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm sm:text-lg text-village-primary group-hover:text-village-secondary transition-colors leading-snug">
                            Aspirasi & Pengaduan
                        </h3>
                        <p class="text-xs sm:text-sm text-village-muted mt-1 leading-relaxed line-clamp-2 sm:line-clamp-none">
                            Kirimkan saran, aspirasi, atau laporan Anda dengan nomor referensi pemantauan resmi.
                        </p>
                    </div>
                </div>
                <div class="pt-3 mt-3 sm:pt-4 sm:mt-4 flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 text-[11px] sm:text-xs font-semibold text-rose-700 group-hover:bg-rose-600 group-hover:!text-white transition-colors truncate">
                        <span>Kirim Pesan</span>
                        <i data-lucide="arrow-right" class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0 transition-transform group-hover:translate-x-0.5 duration-200"></i>
                    </span>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- ===================================================================
     3. STATISTIK PENDUDUK (Count-Up Animation)
     =================================================================== -->
<section class="py-16 md:py-20 bg-village-bg border-y border-village-border" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-village-accent/20 text-amber-900 text-xs font-semibold uppercase tracking-wider mb-2">
                <i data-lucide="pie-chart" class="w-3.5 h-3.5 text-village-accent"></i>
                Demografi Desa
            </span>
            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-village-primary tracking-tight">
                Data & Statistik Penduduk
            </h2>
            <p class="text-village-muted text-base sm:text-lg mt-3">
                Ringkasan demografi kependudukan {{ $profile?->nama_desa ?? 'Desa Kampung Baru' }} berdasarkan pembaruan data resmi terverifikasi.
            </p>
            @if($statistics?->periode)
                <p class="text-xs text-village-muted mt-2">
                    Periode Laporan: <strong class="text-village-dark">{{ $statistics->periode }}</strong> • Sumber: {{ $statistics->sumber_data ?? 'SIAK Desa' }}
                </p>
            @endif
        </div>

        <!-- 5 Kartu Statistik -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6">

            <!-- 1. Total Penduduk -->
            <div class="card p-6 text-center card-hover border-t-4 border-t-village-primary">
                <div class="w-12 h-12 mx-auto rounded-full bg-village-primary/10 text-village-primary flex items-center justify-center mb-3">
                    <i data-lucide="users-round" class="w-6 h-6"></i>
                </div>
                <div class="font-heading font-black text-3xl sm:text-4xl text-village-primary tracking-tight">
                    <span data-count="{{ $statistics?->total_penduduk ?? 0 }}">0</span>
                </div>
                <div class="text-xs sm:text-sm font-semibold text-village-dark mt-2">
                    Total Penduduk
                </div>
                <div class="text-xs text-village-muted mt-0.5">Jiwa Terdaftar</div>
            </div>

            <!-- 2. Kepala Keluarga -->
            <div class="card p-6 text-center card-hover border-t-4 border-t-village-secondary">
                <div class="w-12 h-12 mx-auto rounded-full bg-village-secondary/10 text-village-secondary flex items-center justify-center mb-3">
                    <i data-lucide="home" class="w-6 h-6"></i>
                </div>
                <div class="font-heading font-black text-3xl sm:text-4xl text-village-secondary tracking-tight">
                    <span data-count="{{ $statistics?->total_kk ?? 0 }}">0</span>
                </div>
                <div class="text-xs sm:text-sm font-semibold text-village-dark mt-2">
                    Kepala Keluarga
                </div>
                <div class="text-xs text-village-muted mt-0.5">Buku KK</div>
            </div>

            <!-- 3. Laki-Laki -->
            <div class="card p-6 text-center card-hover border-t-4 border-t-blue-600">
                <div class="w-12 h-12 mx-auto rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-3">
                    <i data-lucide="user" class="w-6 h-6"></i>
                </div>
                <div class="font-heading font-black text-3xl sm:text-4xl text-blue-700 tracking-tight">
                    <span data-count="{{ $statistics?->laki_laki ?? 0 }}">0</span>
                </div>
                <div class="text-xs sm:text-sm font-semibold text-village-dark mt-2">
                    Laki-Laki
                </div>
                <div class="text-xs text-village-muted mt-0.5">Warga Pria</div>
            </div>

            <!-- 4. Perempuan -->
            <div class="card p-6 text-center card-hover border-t-4 border-t-rose-500">
                <div class="w-12 h-12 mx-auto rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mb-3">
                    <i data-lucide="user-check" class="w-6 h-6"></i>
                </div>
                <div class="font-heading font-black text-3xl sm:text-4xl text-rose-600 tracking-tight">
                    <span data-count="{{ $statistics?->perempuan ?? 0 }}">0</span>
                </div>
                <div class="text-xs sm:text-sm font-semibold text-village-dark mt-2">
                    Perempuan
                </div>
                <div class="text-xs text-village-muted mt-0.5">Warga Wanita</div>
            </div>

            <!-- 5. Dusun -->
            <div class="card p-6 text-center card-hover border-t-4 border-t-village-accent col-span-2 md:col-span-1">
                <div class="w-12 h-12 mx-auto rounded-full bg-amber-50 text-amber-700 flex items-center justify-center mb-3">
                    <i data-lucide="map-pinned" class="w-6 h-6"></i>
                </div>
                <div class="font-heading font-black text-3xl sm:text-4xl text-amber-800 tracking-tight">
                    <span data-count="{{ \App\Models\Official::active()->where('kategori', 'rtrw')->count() }}">0</span>
                </div>
                <div class="text-xs sm:text-sm font-semibold text-village-dark mt-2">
                    Wilayah Dusun
                </div>
                <div class="text-xs text-village-muted mt-0.5">Wilayah Pemukiman</div>
            </div>

        </div>

        <!-- Catatan Agregat & Tautan ke Halaman Statistik Detail -->
        <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4 p-4 rounded-xl bg-white border border-village-border text-xs sm:text-sm text-village-muted">
            <div class="flex items-center gap-2">
                <i data-lucide="info" class="w-4 h-4 text-village-primary shrink-0"></i>
                <span>Data ditampilkan dalam bentuk agregat statistik dan diperbarui secara berkala oleh aparat desa.</span>
            </div>
            <a href="{{ url('/statistik') }}" class="font-semibold text-village-primary hover:text-village-secondary flex items-center gap-1 shrink-0 hover:underline">
                <span>Lihat Grafik Kelompok Usia & Pendidikan</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</section>

<!-- ===================================================================
     4. BERITA TERKINI & KABAR DESA
     =================================================================== -->
<section class="py-16 md:py-20 bg-white" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-village-primary/10 text-village-primary text-xs font-semibold uppercase tracking-wider mb-2">
                    <i data-lucide="newspaper" class="w-3.5 h-3.5 text-village-accent"></i>
                    Warta Desa
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-village-primary tracking-tight">
                    Berita & Kabar Terkini
                </h2>
                <p class="text-village-muted text-base sm:text-lg mt-2">
                    Ikuti perkembangan kegiatan, program pembangunan, dan pengumuman resmi pemerintah desa.
                </p>
            </div>
            <a href="{{ url('/berita') }}" class="inline-flex items-center gap-1.5 font-heading font-semibold text-sm text-village-primary hover:text-village-secondary transition-colors shrink-0 group">
                <span>Lihat Semua Berita</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1.5"></i>
            </a>
        </div>

        <!-- Grid 3 Kolom Berita -->
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-8">
            @forelse($newsList as $item)
                <article class="card overflow-hidden card-hover flex flex-col justify-between group border border-village-border">
                    <div>
                        <!-- Thumbnail Foto -->
                        <div class="relative aspect-video w-full overflow-hidden bg-gray-100">
                            @if($item->foto_utama)
                                <img
                                    src="{{ asset('storage/' . $item->foto_utama) }}"
                                    alt="{{ $item->judul }}"
                                    onerror="this.onerror=null; this.src='{{ asset('images/default-news.jpg') }}';"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-350"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-village-primary/5 text-village-muted">
                                    <i data-lucide="image" class="w-12 h-12 text-village-border"></i>
                                </div>
                            @endif

                            <!-- Kategori Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="badge bg-village-primary/90 text-white backdrop-blur-sm text-xs font-semibold px-2.5 py-1 rounded-md shadow-sm">
                                    {{ $item->category?->nama ?? 'Umum' }}
                                </span>
                            </div>
                        </div>

                        <!-- Konten Berita -->
                        <div class="p-6">
                            <div class="flex items-center gap-3 text-xs text-village-muted mb-2.5">
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-village-accent"></i>
                                    <span>{{ $item->published_at?->translatedFormat('d M Y') ?? $item->created_at->translatedFormat('d M Y') }}</span>
                                </span>
                                <span>•</span>
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>{{ number_format($item->views) }} dibaca</span>
                                </span>
                            </div>

                            <h3 class="font-heading font-bold text-lg text-village-primary leading-snug group-hover:text-village-secondary transition-colors line-clamp-2">
                                <a href="{{ url('/berita/' . $item->slug) }}">
                                    {{ $item->judul }}
                                </a>
                            </h3>

                            <p class="text-sm text-village-muted mt-2.5 line-clamp-2 leading-relaxed">
                                {{ $item->ringkasan ?? Str::limit(strip_tags($item->isi), 110) }}
                            </p>
                        </div>
                    </div>

                    <div class="px-3.5 sm:px-6 pb-4 sm:pb-6 pt-2 border-t border-gray-50 flex flex-wrap items-center justify-between gap-2">
                        <a href="{{ url('/berita/' . $item->slug) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-village-primary group-hover:text-village-secondary">
                            <span>Baca Selengkapnya</span>
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12 text-village-muted">
                    <i data-lucide="newspaper" class="w-12 h-12 mx-auto text-gray-300 mb-2"></i>
                    <p class="font-medium">Belum ada berita yang dipublikasikan saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ===================================================================
     5. SAMBUTAN KEPALA DESA & AGENDA KEGIATAN
     =================================================================== -->
<section class="py-16 md:py-20 bg-village-bg border-y border-village-border" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- KIRI (7 Kolom): Sambutan Kepala Desa -->
            <div class="lg:col-span-7 bg-white rounded-2xl p-8 sm:p-10 border border-village-border shadow-card">
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-10 h-1 rounded-full bg-village-accent"></span>
                    <span class="text-xs uppercase font-semibold text-village-secondary tracking-wider">Pemimpin Desa</span>
                </div>

                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 mb-6">
                    <!-- Foto Kepala Desa -->
                    <div class="relative shrink-0">
                        <div class="w-32 h-40 sm:w-36 sm:h-44 rounded-2xl overflow-hidden border-4 border-white shadow-card-hover bg-village-primary/10">
                            @if($profile?->foto_kades)
                                <img src="{{ asset('storage/' . $profile->foto_kades) }}"
                                     alt="{{ $profile->nama_kades ?: 'Kepala Desa Kampung Baru' }}"
                                     onerror="this.onerror=null; this.src='{{ asset('images/default-avatar.png') }}';"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-b from-village-primary to-village-secondary text-white">
                                    <i data-lucide="user" class="w-14 h-14 text-village-accent"></i>
                                    <span class="text-[10px] uppercase font-semibold mt-1">Kepala Desa</span>
                                </div>
                            @endif
                        </div>
                        <div class="absolute -bottom-2 -right-2 bg-village-accent text-village-dark p-1.5 rounded-lg shadow">
                            <i data-lucide="badge-check" class="w-4 h-4"></i>
                        </div>
                    </div>

                    <!-- Profil Singkat -->
                    <div class="text-center sm:text-left">
                        <h3 class="font-heading font-extrabold text-2xl text-village-primary">
                            {{ $profile?->nama_kades ?? 'H. Muhammad Arifin, S.Sos.' }}
                        </h3>
                        <p class="text-sm font-semibold text-village-secondary mt-0.5">
                            Kepala Desa {{ $profile?->nama_desa ?? 'Kampung Baru' }}
                        </p>
                        <p class="text-xs text-village-muted mt-1">
                            Masa Bakti: {{ $profile?->periode_kades ?: '2021 – 2027' }}
                        </p>
                        <div class="mt-4 inline-flex items-center gap-1.5 text-xs text-village-primary bg-village-primary/5 px-3 py-1.5 rounded-lg">
                            <i data-lucide="heart-handshake" class="w-3.5 h-3.5 text-village-accent"></i>
                            <span>Melayani dengan Integritas & Keterbukaan</span>
                        </div>
                    </div>
                </div>

                <!-- Kutipan Sambutan -->
                <div class="relative pl-6 border-l-2 border-village-accent/60 italic text-village-dark text-sm sm:text-base leading-relaxed space-y-3">
                    @if($profile?->sambutan_kades)
                        <p>{{ \App\Helpers\HtmlSanitizer::excerpt($profile->sambutan_kades, 420) }}</p>
                    @else
                        <p>
                            "Selamat datang di website resmi Pemerintah Desa Kampung Baru. Website ini kami hadirkan sebagai wujud transparansi, pelayanan yang prima, dan jembatan aspirasi bagi seluruh masyarakat."
                        </p>
                    @endif
                </div>

                <div class="mt-6 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ url('/profil') }}" class="btn-primary justify-center text-xs sm:text-sm py-2.5 px-4 rounded-xl whitespace-nowrap">
                        <i data-lucide="book-open" class="w-4 h-4 shrink-0"></i>
                        <span>Baca Sambutan Lengkap</span>
                    </a>
                    <a href="{{ url('/pemerintahan') }}" class="text-xs font-semibold text-village-muted hover:text-village-primary flex items-center justify-center sm:justify-end gap-1 py-1.5 whitespace-nowrap">
                        <span>Aparatur Desa Lainnya</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 shrink-0"></i>
                    </a>
                </div>
            </div>

            <!-- KANAN (5 Kolom): Agenda Kegiatan Desa -->
            <div class="lg:col-span-5 bg-white rounded-2xl p-8 border border-village-border shadow-card flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <span class="text-xs uppercase font-semibold text-village-accent tracking-wider block">Jadwal Acara</span>
                            <h3 class="font-heading font-extrabold text-xl text-village-primary">Agenda Kegiatan Desa</h3>
                        </div>
                        <i data-lucide="calendar" class="w-6 h-6 text-village-primary"></i>
                    </div>

                    <!-- List Agenda -->
                    <div class="space-y-4">
                        @forelse($events as $agenda)
                            <div class="flex items-start gap-4 p-3.5 rounded-xl bg-village-bg hover:bg-emerald-50/60 transition-colors border border-village-border">
                                <!-- Kotak Tanggal Style Kalender -->
                                <div class="w-14 h-14 rounded-xl bg-village-primary text-white flex flex-col items-center justify-center shrink-0 shadow-sm">
                                    <span class="text-xs uppercase tracking-tight font-medium text-village-accent">
                                        {{ $agenda->tanggal_mulai ? $agenda->tanggal_mulai->translatedFormat('M') : 'HARI' }}
                                    </span>
                                    <span class="font-heading font-black text-lg leading-none">
                                        {{ $agenda->tanggal_mulai ? $agenda->tanggal_mulai->format('d') : '01' }}
                                    </span>
                                </div>

                                <div class="flex-grow min-w-0">
                                    <h4 class="font-heading font-bold text-sm text-village-primary truncate">
                                        {{ $agenda->judul }}
                                    </h4>
                                    <div class="flex items-center gap-3 text-xs text-village-muted mt-1">
                                        <span class="inline-flex items-center gap-1">
                                            <i data-lucide="clock" class="w-3 h-3 text-village-accent"></i>
                                            <span>{{ $agenda->jam_mulai ? substr($agenda->jam_mulai, 0, 5) . ' WIB' : '08.00 WIB' }}</span>
                                        </span>
                                        <span>•</span>
                                        <span class="inline-flex items-center gap-1 truncate">
                                            <i data-lucide="map-pin" class="w-3 h-3 text-village-accent"></i>
                                            <span class="truncate">{{ $agenda->lokasi }}</span>
                                        </span>
                                    </div>
                                    @if($agenda->deskripsi)
                                        <p class="text-xs text-village-muted mt-1.5 line-clamp-1">
                                            {{ $agenda->deskripsi }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-village-muted">
                                <i data-lucide="calendar-x" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
                                <p class="text-sm">Belum ada agenda yang dipublikasikan.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Footer Card Agenda -->
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-2 text-xs text-village-muted">
                    <span>Diperbarui oleh Bagian Umum</span>
                    <a href="{{ route('events.index') }}" class="font-semibold text-village-primary hover:underline flex items-center gap-1">
                        <span>Lihat Semua Agenda</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===================================================================
     6. LAPAK & JASA WARGA (UMKM DESA)
     =================================================================== -->
<section class="py-16 md:py-20 bg-white" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-village-accent/20 text-amber-900 text-xs font-semibold uppercase tracking-wider mb-2">
                    <i data-lucide="store" class="w-3.5 h-3.5 text-village-accent"></i>
                    Ekonomi Rakyat
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-village-primary tracking-tight">
                    Produk & Jasa Unggulan Warga
                </h2>
                <p class="text-village-muted text-base sm:text-lg mt-2">
                    Dukung pertumbuhan ekonomi lokal dengan mengenal dan membeli karya terbaik UMKM desa kami.
                </p>
            </div>
            <a href="{{ url('/lapak') }}" class="inline-flex items-center gap-1.5 font-heading font-semibold text-sm text-village-primary hover:text-village-secondary transition-colors shrink-0 group">
                <span>Lihat Semua Produk</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1.5"></i>
            </a>
        </div>

        <!-- Grid 4 Kolom Lapak -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
            @forelse($markets as $item)
                <div class="card overflow-hidden card-hover border border-village-border flex flex-col justify-between group">
                    <div>
                        <!-- Foto Produk -->
                        <a href="{{ route('market.show', $item->id) }}" class="relative aspect-square w-full overflow-hidden bg-white flex items-center justify-center p-2 border-b border-gray-50">
                            @if($item->cover_path)
                                <img
                                    src="{{ asset('storage/' . $item->cover_path) }}"
                                    alt="{{ $item->nama_usaha }}"
                                    onerror="this.onerror=null; this.src='{{ asset('images/default-product.jpg') }}';"
                                    loading="lazy"
                                    class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-350"
                                >
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-village-primary/5 text-village-muted">
                                    <i data-lucide="package" class="w-12 h-12 text-village-border"></i>
                                    <span class="text-xs mt-2 text-village-muted font-medium">Foto Produk</span>
                                </div>
                            @endif

                            <div class="absolute top-2.5 right-2.5">
                                <span class="badge bg-white/90 text-village-dark backdrop-blur-sm text-[11px] font-semibold px-2 py-0.5 rounded shadow-sm">
                                    {{ $item->kategori }}
                                </span>
                            </div>
                        </a>

                        <!-- Info Usaha -->
                        <div class="p-4">
                            <h3 class="font-heading font-bold text-base text-village-primary group-hover:text-village-secondary transition-colors line-clamp-1">
                                <a href="{{ route('market.show', $item->id) }}">{{ $item->nama_usaha }}</a>
                            </h3>
                            <div class="text-xs text-village-muted flex items-center gap-1 mt-1">
                                <i data-lucide="user" class="w-3 h-3 text-village-secondary"></i>
                                <span>{{ $item->nama_pemilik ?? 'Warga Desa' }}</span>
                            </div>
                            <div class="mt-2 text-sm font-heading font-bold text-emerald-700">
                                {{ $item->harga_info ?? 'Harga Terjangkau' }}
                            </div>
                            <p class="text-xs text-village-muted mt-2 line-clamp-2 leading-relaxed">
                                {{ $item->deskripsi ?? 'Produk berkualitas karya UMKM lokal Desa Kampung Baru.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Lihat Detail UMKM -->
                    <div class="p-4 pt-0">
                        <a
                            href="{{ route('market.show', $item->id) }}"
                            class="w-full btn bg-village-primary hover:bg-village-secondary text-white text-xs py-2.5 rounded-xl font-semibold flex items-center justify-center gap-1.5 shadow-sm transition-all"
                        >
                            <i data-lucide="store" class="w-4 h-4"></i>
                            <span>Lihat Detail UMKM</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-village-muted">
                    <i data-lucide="store" class="w-12 h-12 mx-auto text-gray-300 mb-2"></i>
                    <p class="font-medium">Belum ada lapak UMKM yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ===================================================================
     7. TRANSPARANSI APBDES (Ringkasan Anggaran)
     =================================================================== -->
<section class="py-16 md:py-20 bg-village-primary text-white relative overflow-hidden" data-reveal>
    <!-- Background Decor -->
    <div class="absolute inset-0 bg-[radial-gradient(#D6A84B_1px,transparent_1px)] [background-size:24px_24px] opacity-10 pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-village-accent/20 border border-village-accent/30 text-village-accent text-xs font-semibold uppercase tracking-wider mb-2">
                    <i data-lucide="landmark" class="w-3.5 h-3.5"></i>
                    Akuntabilitas Publik
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-white tracking-tight">
                    Transparansi Anggaran Desa (APBDes)
                </h2>
                <p class="text-white/80 text-base sm:text-lg mt-2 max-w-2xl">
                    Komitmen Pemerintah Desa Kampung Baru dalam keterbukaan pengelolaan keuangan dan alokasi Dana Desa.
                </p>
            </div>
            <a href="{{ url('/transparansi') }}" class="btn bg-village-accent text-village-dark hover:brightness-110 font-heading font-bold text-sm px-5 py-3 rounded-xl inline-flex items-center gap-2 shrink-0 shadow-lg">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                <span>Lihat Rincian Lengkap</span>
            </a>
        </div>

        <!-- 3 Kartu APBDes -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- 1. Pendapatan Desa -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/15 space-y-3">
                <div class="flex items-center justify-between text-xs font-semibold text-emerald-300 uppercase tracking-wide">
                    <span>Pendapatan Desa</span>
                    <i data-lucide="trending-up" class="w-4 h-4"></i>
                </div>
                <div class="font-heading font-black text-2xl sm:text-3xl text-white">
                    {{ $budget?->formatted_pendapatan ?? 'Rp 0' }}
                </div>
                <p class="text-xs text-white/70 leading-relaxed">
                    Berasal dari Dana Desa (DD), Alokasi Dana Desa (ADD), Bagi Hasil Pajak, dan Pendapatan Asli Desa (PADes).
                </p>
            </div>

            <!-- 2. Belanja Desa -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/15 space-y-3">
                <div class="flex items-center justify-between text-xs font-semibold text-amber-300 uppercase tracking-wide">
                    <span>Belanja Desa</span>
                    <i data-lucide="trending-down" class="w-4 h-4"></i>
                </div>
                <div class="font-heading font-black text-2xl sm:text-3xl text-white">
                    {{ $budget?->formatted_belanja ?? 'Rp 0' }}
                </div>
                <p class="text-xs text-white/70 leading-relaxed">
                    Dialokasikan untuk penyelenggaraan pemerintahan, pembangunan infrastruktur, pembinaan, dan penanggulangan bencana.
                </p>
            </div>

            <!-- 3. Realisasi Anggaran (Progress Bar) -->
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/15 space-y-3">
                <div class="flex items-center justify-between text-xs font-semibold text-village-accent uppercase tracking-wide">
                    <span>Tingkat Realisasi</span>
                    <i data-lucide="percent" class="w-4 h-4"></i>
                </div>
                <div class="font-heading font-black text-2xl sm:text-3xl text-village-accent">
                    {{ $budget?->realisasi_persen ?? '0' }}%
                </div>
                <!-- Progress Bar -->
                <div class="w-full h-3 rounded-full bg-white/20 overflow-hidden">
                    <div
                        class="h-full bg-village-accent rounded-full transition-all duration-700"
                        style="width: {{ min(100, (float)($budget?->realisasi_persen ?? 0)) }}%"
                    ></div>
                </div>
                <p class="text-xs text-white/70">
                    Tahun Anggaran {{ $budget?->tahun_anggaran ?? date('Y') }}
                </p>
            </div>

        </div>
    </div>
</section>

<!-- ===================================================================
     8. GALERI FOTO KEGIATAN DESA
     =================================================================== -->
<section class="py-16 md:py-20 bg-white" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-village-primary/10 text-village-primary text-xs font-semibold uppercase tracking-wider mb-2">
                    <i data-lucide="camera" class="w-3.5 h-3.5 text-village-accent"></i>
                    Dokumentasi
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-village-primary tracking-tight">
                    Galeri Kegiatan & Momen Desa
                </h2>
                <p class="text-village-muted text-base sm:text-lg mt-2">
                    Potret kebersamaan masyarakat, kebudayaan lokal, dan gotong royong warga Desa Kampung Baru.
                </p>
            </div>
            <a href="{{ url('/galeri') }}" class="inline-flex items-center gap-1.5 font-heading font-semibold text-sm text-village-primary hover:text-village-secondary transition-colors shrink-0 group">
                <span>Buka Seluruh Album</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1.5"></i>
            </a>
        </div>

        <!-- Grid Foto Galeri dari Database (GLightbox support) -->
        @php
            $galleryCards = collect();
            foreach ($galleries as $album) {
                $firstItem = $album->items->first();
                $imgPath = $firstItem?->path_foto ?: $album->foto_sampul;
                if ($imgPath) {
                    $galleryCards->push([
                        'url'   => asset('storage/' . $imgPath),
                        'title' => $firstItem?->caption ?: $album->nama_album,
                        'album' => $album->nama_album,
                        'href'  => route('gallery.show', $album->slug),
                    ]);
                }
                if ($galleryCards->count() >= 8) break;
            }
        @endphp

        @if($galleryCards->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($galleryCards as $photo)
                <a
                    href="{{ $photo['url'] }}"
                    class="glightbox group relative aspect-square rounded-2xl overflow-hidden bg-village-primary/10 block shadow-sm border border-village-border"
                    data-gallery="desa-gallery"
                    data-title="{{ $photo['title'] }}"
                    data-description="{{ $photo['album'] }}"
                >
                    <img src="{{ $photo['url'] }}"
                         alt="{{ $photo['title'] }}"
                         onerror="this.onerror=null; this.src='{{ asset('images/default-gallery.jpg') }}';"
                         loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-350">

                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 via-black/30 to-transparent p-3 text-white">
                        <span class="text-xs font-heading font-bold line-clamp-1 block">{{ $photo['title'] }}</span>
                        <span class="text-[10px] text-white/80 line-clamp-1 block">{{ $photo['album'] }}</span>
                    </div>

                    <!-- Overlay Hover Icon -->
                    <div class="absolute inset-0 bg-village-primary/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-250">
                        <div class="w-10 h-10 rounded-full bg-village-accent text-village-dark flex items-center justify-center shadow-lg">
                            <i data-lucide="zoom-in" class="w-5 h-5"></i>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        @else
        <div class="card p-10 text-center border border-village-border text-village-muted">
            <i data-lucide="images" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
            <p class="text-sm font-medium">Dokumentasi kegiatan desa akan segera ditampilkan di sini.</p>
            <a href="{{ route('gallery.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-village-primary hover:underline mt-2">
                <span>Kunjungi Halaman Galeri</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- ===================================================================
     9. PETA INTERAKTIF DESA (Leaflet & OpenStreetMap)
     =================================================================== -->
<section class="py-16 md:py-20 bg-village-bg border-t border-village-border" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-village-primary/10 text-village-primary text-xs font-semibold uppercase tracking-wider mb-2">
                <i data-lucide="map" class="w-3.5 h-3.5 text-village-accent"></i>
                Geospasial Desa
            </span>
            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-village-primary tracking-tight">
                Peta Lokasi & Fasilitas Umum
            </h2>
            <p class="text-village-muted text-base sm:text-lg mt-2">
                Temukan letak kantor pelayanan desa, sarana kesehatan, sekolah, tempat ibadah, dan fasilitas umum lainnya.
            </p>
        </div>

        <!-- Wadah Peta Leaflet -->
        <div class="card p-3 rounded-2xl overflow-hidden border border-village-border shadow-card bg-white">
            <div
                id="village-map"
                data-lat="{{ $profile?->latitude ?? 2.28051 }}"
                data-lng="{{ $profile?->longitude ?? 97.963135 }}"
                data-zoom="{{ $profile?->zoom_level ?? 15 }}"
                data-label="{{ $profile?->nama_desa ?? 'Kantor Desa Kampung Baru' }}"
                data-facilities='@json($facilities, JSON_HEX_APOS | JSON_HEX_QUOT)'
                class="w-full h-[420px] sm:h-[480px] rounded-xl z-10"
            ></div>
        </div>

        <!-- Tombol Buka di Google Maps & Keterangan Legenda -->
        <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-sm text-village-muted">
            <div class="flex items-center gap-4 flex-wrap">
                <span class="font-semibold text-village-dark">Kategori Fasilitas:</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-village-primary"></span> Kantor Desa</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Kesehatan</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> Pendidikan</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span> Ibadah</span>
            </div>
            <a
                href="https://www.google.com/maps/search/?api=1&query={{ $profile?->latitude ?? 2.28051 }},{{ $profile?->longitude ?? 97.963135 }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-outline text-xs py-2 px-3.5 rounded-lg flex items-center gap-1.5 shrink-0"
            >
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                <span>Buka di Google Maps</span>
            </a>
        </div>
    </div>
</section>

@endsection
