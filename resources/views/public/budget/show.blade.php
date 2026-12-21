@extends('layouts.app')

@section('title', 'Rincian APBDes ' . $budget->tahun_anggaran . ' — ' . ($profile?->nama_desa ?? 'Pemerintah Desa Kampung Baru'))

@section('content')

<!-- Header Breadcrumb & Judul -->
<div class="bg-gradient-to-b from-village-primary to-village-secondary text-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs text-white/70 mb-3">
            <a href="{{ url('/') }}" class="hover:text-village-accent transition-colors">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <a href="{{ url('/transparansi') }}" class="hover:text-village-accent transition-colors">Transparansi APBDes</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-white font-medium">Tahun {{ $budget->tahun_anggaran }}</span>
        </div>
        <h1 class="font-heading font-black text-3xl sm:text-4xl text-white tracking-tight">
            Rincian APBDes Tahun Anggaran {{ $budget->tahun_anggaran }}
        </h1>
        <p class="text-white/80 text-sm sm:text-base mt-2">
            Laporan pertanggungjawaban realisasi pendapatan, belanja, dan pembiayaan desa.
        </p>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <!-- 3 Kartu Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="card p-6 border border-village-border text-center">
                <span class="text-xs font-semibold text-emerald-700 uppercase tracking-wide block mb-1">Total Pendapatan</span>
                <div class="font-heading font-black text-2xl text-village-primary">{{ $budget->formatted_pendapatan }}</div>
            </div>
            <div class="card p-6 border border-village-border text-center">
                <span class="text-xs font-semibold text-amber-700 uppercase tracking-wide block mb-1">Total Belanja</span>
                <div class="font-heading font-black text-2xl text-village-primary">{{ $budget->formatted_belanja }}</div>
            </div>
            <div class="card p-6 border border-village-border text-center">
                <span class="text-xs font-semibold text-village-accent uppercase tracking-wide block mb-1">Persentase Realisasi</span>
                <div class="font-heading font-black text-2xl text-village-accent">{{ $budget->realisasi_persen }}%</div>
            </div>
        </div>

        <!-- Grafik Visualisasi APBDes -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 card p-6 border border-village-border">
                <h2 class="font-heading font-bold text-base sm:text-lg text-village-primary mb-4">Perbandingan Pendapatan, Belanja & Pembiayaan</h2>
                <div class="relative h-64">
                    <canvas id="budgetBarChart"></canvas>
                </div>
            </div>
            <div class="lg:col-span-5 card p-6 border border-village-border flex flex-col justify-between">
                <h2 class="font-heading font-bold text-base sm:text-lg text-village-primary mb-4">Capaian Realisasi Anggaran</h2>
                <div class="relative h-56 flex items-center justify-center">
                    <canvas id="budgetDoughnutChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Keterangan Tambahan -->
        @if($budget->keterangan)
            <div class="card p-8 border border-village-border">
                <h2 class="font-heading font-bold text-lg text-village-primary mb-3">Catatan & Penjelasan Anggaran</h2>
                <div class="prose-desa text-sm sm:text-base leading-relaxed">
                    <p>{{ $budget->keterangan }}</p>
                </div>
            </div>
        @endif

        <!-- Aksi Kembali & Unduh -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            <a href="{{ url('/transparansi') }}" class="btn-outline text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center gap-1.5">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Daftar APBDes</span>
            </a>
            @if($budget->file_pdf)
                <a href="{{ asset('storage/' . $budget->file_pdf) }}" target="_blank" rel="noopener noreferrer" class="btn-primary text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center gap-1.5">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span>Unduh Dokumen PDF</span>
                </a>
            @endif
        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const pendapatan = {{ (float) $budget->total_pendapatan }};
    const belanja = {{ (float) $budget->total_belanja }};
    const pembiayaan = {{ (float) ($budget->pembiayaan ?? 0) }};
    const realisasi = Math.min(100, Math.max(0, {{ (float) $budget->realisasi_persen }}));
    const sisa = Math.max(0, +(100 - realisasi).toFixed(2));

    const formatRp = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v);

    const barCtx = document.getElementById('budgetBarChart');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Total Pendapatan', 'Total Belanja', 'Pembiayaan'],
                datasets: [{
                    label: 'Nominal (Rp)',
                    data: [pendapatan, belanja, pembiayaan],
                    backgroundColor: ['#059669', '#d97706', '#2563eb'],
                    borderRadius: 8,
                    maxBarThickness: 56,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => formatRp(ctx.raw)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (val) => formatRp(val)
                        }
                    }
                }
            }
        });
    }

    const doughnutCtx = document.getElementById('budgetDoughnutChart');
    if (doughnutCtx) {
        new Chart(doughnutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Terealisasi (%)', 'Sisa (%)'],
                datasets: [{
                    data: [realisasi, sisa],
                    backgroundColor: ['#d4af37', '#e5e7eb'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.label}: ${ctx.raw}%`
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection
