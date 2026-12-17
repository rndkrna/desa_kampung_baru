@extends('layouts.app')

@section('title', 'Transparansi APBDes — ' . ($profile?->nama_desa ?? 'Pemerintah Desa Kampung Baru'))
@section('meta_description', 'Laporan keterbukaan anggaran pendapatan dan belanja desa (APBDes) Desa Kampung Baru secara transparan dan akuntabel.')

@section('content')

<!-- Header Breadcrumb & Judul -->
<div class="bg-gradient-to-b from-village-primary to-village-secondary text-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs text-white/70 mb-3">
            <a href="{{ url('/') }}" class="hover:text-village-accent transition-colors">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-white font-medium">Transparansi Anggaran</span>
        </div>
        <h1 class="font-heading font-black text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight">
            Transparansi APBDes
        </h1>
        <p class="text-white/80 text-sm sm:text-base mt-2 max-w-2xl">
            Laporan Anggaran Pendapatan dan Belanja Desa (APBDes) serta realisasi pembangunan fisik dan pemberdayaan masyarakat.
        </p>
    </div>
</div>

<div class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

        <!-- Banner Laporan Tahun Berjalan -->
        @if($latestBudget)
            <div class="card p-8 sm:p-10 border border-village-border bg-gradient-to-br from-village-primary to-village-secondary text-white shadow-xl relative overflow-hidden" data-reveal>
                <div class="relative z-10 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-white/20 pb-4">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-village-accent/20 text-village-accent text-xs font-semibold uppercase tracking-wider mb-1">
                                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                Tahun Anggaran {{ $latestBudget->tahun_anggaran }}
                            </span>
                            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-white">
                                Ringkasan APBDes Tahun {{ $latestBudget->tahun_anggaran }}
                            </h2>
                        </div>
                        @if($latestBudget->file_pdf)
                            <a href="{{ asset('storage/' . $latestBudget->file_pdf) }}" target="_blank" rel="noopener noreferrer" class="btn bg-village-accent text-village-dark font-bold text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center gap-2 hover:brightness-110 shadow shrink-0">
                                <i data-lucide="download" class="w-4 h-4"></i>
                                <span>Unduh PDF Resmi</span>
                            </a>
                        @endif
                    </div>

                    <!-- 3 Kotak Angka Keuangan -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white/10 backdrop-blur-md rounded-xl p-5 border border-white/15">
                            <span class="text-xs uppercase tracking-wider text-emerald-300 font-semibold block mb-1">Total Pendapatan</span>
                            <div class="font-heading font-black text-2xl sm:text-3xl text-white">
                                {{ $latestBudget->formatted_pendapatan }}
                            </div>
                            <span class="text-[11px] text-white/70 block mt-1">DD, ADD, Bagi Hasil, & PADes</span>
                        </div>

                        <div class="bg-white/10 backdrop-blur-md rounded-xl p-5 border border-white/15">
                            <span class="text-xs uppercase tracking-wider text-amber-300 font-semibold block mb-1">Total Belanja</span>
                            <div class="font-heading font-black text-2xl sm:text-3xl text-white">
                                {{ $latestBudget->formatted_belanja }}
                            </div>
                            <span class="text-[11px] text-white/70 block mt-1">Pemerintahan, Pembangunan, Kemasyarakatan</span>
                        </div>

                        <div class="bg-white/10 backdrop-blur-md rounded-xl p-5 border border-white/15">
                            <span class="text-xs uppercase tracking-wider text-village-accent font-semibold block mb-1">Realisasi Anggaran</span>
                            <div class="font-heading font-black text-2xl sm:text-3xl text-village-accent">
                                {{ $latestBudget->realisasi_persen }}%
                            </div>
                            <!-- Progress Bar -->
                            <div class="w-full h-2.5 bg-white/20 rounded-full mt-2 overflow-hidden">
                                <div class="h-full bg-village-accent rounded-full" style="width: {{ min(100, (float)$latestBudget->realisasi_persen) }}%"></div>
                            </div>
                        </div>
                    </div>

                    @if($latestBudget->keterangan)
                        <div class="text-xs sm:text-sm text-white/80 leading-relaxed pt-2">
                            <p>{{ $latestBudget->keterangan }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Riwayat Transparansi APBDes per Tahun -->
        <div data-reveal>
            <div class="border-b border-village-border pb-4 mb-8">
                <span class="badge-green mb-1">Arsip APBDes</span>
                <h2 class="font-heading font-extrabold text-2xl text-village-primary">
                    Riwayat Laporan Keuangan Desa
                </h2>
                <p class="text-village-muted text-sm mt-1">
                    Daftar laporan APBDes tahunan yang telah diverifikasi dan disahkan dalam musyawarah desa.
                </p>
            </div>

            <div class="space-y-4">
                @forelse($budgetReports as $report)
                    <div class="card p-6 border border-village-border card-hover flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-2">
                            <div class="flex items-center gap-3">
                                <span class="font-heading font-black text-xl text-village-primary">
                                    Tahun Anggaran {{ $report->tahun_anggaran }}
                                </span>
                                <span class="badge bg-emerald-100 text-emerald-800 font-semibold text-xs px-2.5 py-0.5 rounded-full">
                                    Realisasi {{ $report->realisasi_persen }}%
                                </span>
                            </div>
                            <div class="flex items-center gap-6 text-xs sm:text-sm text-village-muted flex-wrap">
                                <span>Pendapatan: <strong class="text-village-dark">{{ $report->formatted_pendapatan }}</strong></span>
                                <span>•</span>
                                <span>Belanja: <strong class="text-village-dark">{{ $report->formatted_belanja }}</strong></span>
                                <span>•</span>
                                <span>Pembiayaan: <strong class="text-village-dark">{{ $report->formatted_pembiayaan }}</strong></span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            @if($report->file_pdf)
                                <a href="{{ asset('storage/' . $report->file_pdf) }}" target="_blank" rel="noopener noreferrer" class="btn-outline text-xs py-2 px-3.5 rounded-lg flex items-center gap-1.5">
                                    <i data-lucide="file-text" class="w-4 h-4"></i>
                                    <span>Unduh PDF</span>
                                </a>
                            @endif
                            <a href="{{ url('/transparansi/' . $report->tahun_anggaran) }}" class="btn-primary text-xs py-2 px-4 rounded-lg flex items-center gap-1.5">
                                <span>Rincian</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-village-muted">
                        <i data-lucide="landmark" class="w-12 h-12 mx-auto text-gray-300 mb-2"></i>
                        <p class="font-medium">Belum ada laporan APBDes yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

@endsection
