@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Sistem')

@section('content')

<div class="space-y-8">

    <!-- 1. Sambutan & Quick Action -->
    <div class="card p-6 sm:p-8 bg-gradient-to-r from-village-primary via-village-primary to-village-secondary text-white border-0 shadow-lg relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-village-accent/20 text-village-accent text-xs font-semibold uppercase tracking-wider">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    Selamat Bertugas
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-white">
                    Halo, {{ auth()->user()->name ?? 'Administrator' }}!
                </h2>
                <p class="text-sm text-white/80 max-w-xl">
                    Portal terpadu untuk memperbarui informasi publik, memproses surat permohonan warga, dan memantau transparansi Desa Kampung Baru.
                </p>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('admin.news.create') }}" class="btn bg-village-accent text-village-dark hover:brightness-110 font-heading font-bold text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center gap-2 shadow">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Tulis Berita Baru</span>
                </a>
                <a href="{{ route('admin.service-requests.index') }}" class="btn bg-white/15 hover:bg-white/25 text-white text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center gap-2 backdrop-blur-sm">
                    <i data-lucide="inbox" class="w-4 h-4"></i>
                    <span>Periksa Surat Masuk</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. 5 Kartu Statistik Cepat -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6">
        <!-- 1. Berita Published -->
        <div class="card p-5 border border-village-border card-hover">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-village-muted">Berita Terbit</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <i data-lucide="newspaper" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="font-heading font-black text-2xl sm:text-3xl text-village-primary">
                {{ $stats['berita_published'] ?? 0 }}
            </div>
            <span class="text-[11px] text-village-muted block mt-1">Total: {{ $stats['total_berita'] ?? 0 }} artikel</span>
        </div>

        <!-- 2. Agenda Mendatang -->
        <div class="card p-5 border border-village-border card-hover">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-village-muted">Agenda Mendatang</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="font-heading font-black text-2xl sm:text-3xl text-blue-700">
                {{ $stats['agenda_mendatang'] ?? 0 }}
            </div>
            <span class="text-[11px] text-village-muted block mt-1">Kegiatan terjadwal</span>
        </div>

        <!-- 3. Surat Pending -->
        <div class="card p-5 border border-village-border card-hover">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-village-muted">Permohonan Baru</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                    <i data-lucide="inbox" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="font-heading font-black text-2xl sm:text-3xl text-amber-800">
                {{ $stats['layanan_pending'] ?? 0 }}
            </div>
            <span class="text-[11px] text-amber-700 font-medium block mt-1">Perlu diverifikasi</span>
        </div>

        <!-- 4. Aspirasi Baru -->
        <div class="card p-5 border border-village-border card-hover">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-village-muted">Aspirasi Masuk</span>
                <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center">
                    <i data-lucide="message-square" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="font-heading font-black text-2xl sm:text-3xl text-rose-700">
                {{ $stats['aspirasi_baru'] ?? 0 }}
            </div>
            <span class="text-[11px] text-rose-600 font-medium block mt-1">Belum ditanggapi</span>
        </div>

        <!-- 5. Total Lapak UMKM -->
        <div class="card p-5 border border-village-border card-hover col-span-2 md:col-span-1">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-village-muted">Lapak UMKM</span>
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center">
                    <i data-lucide="store" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="font-heading font-black text-2xl sm:text-3xl text-purple-800">
                {{ $stats['total_lapak'] ?? 0 }}
            </div>
            <span class="text-[11px] text-village-muted block mt-1">Usaha terdaftar</span>
        </div>
    </div>

    <!-- 3. Grafik Tren Partisipasi & Permohonan (Chart.js) -->
    <div class="card p-6 sm:p-8 border border-village-border">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="font-heading font-bold text-lg text-village-primary">
                    Tren Interaksi & Pelayanan Masyarakat (6 Bulan Terakhir)
                </h3>
                <p class="text-xs text-village-muted mt-0.5">
                    Grafik perbandingan pengajuan surat administrasi dan penyampaian aspirasi warga.
                </p>
            </div>
            <div class="flex items-center gap-4 text-xs font-semibold">
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-village-primary"></span> Layanan Surat</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-village-accent"></span> Aspirasi Masuk</span>
            </div>
        </div>
        <div class="h-64 sm:h-72 w-full">
            <canvas id="trendsChart"></canvas>
        </div>
    </div>

    <!-- 4. Dua Tabel Aktivitas Terbaru (Pengajuan Surat & Aspirasi) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Tabel 1: Pengajuan Layanan Surat Terbaru -->
        <div class="card p-6 border border-village-border flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <i data-lucide="inbox" class="w-5 h-5 text-village-primary"></i>
                        <h3 class="font-heading font-bold text-base text-village-primary">Pengajuan Surat Terbaru</h3>
                    </div>
                    <a href="{{ route('admin.service-requests.index') }}" class="text-xs font-semibold text-village-primary hover:underline">
                        Lihat Semua →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-village-muted uppercase tracking-wider font-semibold border-b border-gray-200">
                            <tr>
                                <th class="py-2.5 px-3">No. Tiket</th>
                                <th class="py-2.5 px-3">Pemohon</th>
                                <th class="py-2.5 px-3">Layanan</th>
                                <th class="py-2.5 px-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentServiceRequests as $req)
                                <tr class="hover:bg-gray-50/60 transition-colors">
                                    <td class="py-3 px-3 font-mono font-bold text-village-primary">
                                        <a href="{{ route('admin.service-requests.show', $req) }}" class="hover:underline">
                                            {{ $req->nomor_tiket }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-3 font-medium text-village-dark">
                                        {{ $req->nama_pemohon }}
                                    </td>
                                    <td class="py-3 px-3 text-village-muted truncate max-w-[140px]">
                                        {{ $req->service?->nama_layanan ?? '-' }}
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="badge {{ $req->status_badge_color }} text-[10px] font-semibold px-2 py-0.5 rounded">
                                            {{ $req->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-village-muted">
                                        Belum ada pengajuan surat masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tabel 2: Aspirasi Masyarakat Terbaru -->
        <div class="card p-6 border border-village-border flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <i data-lucide="message-square" class="w-5 h-5 text-village-primary"></i>
                        <h3 class="font-heading font-bold text-base text-village-primary">Aspirasi Warga Terbaru</h3>
                    </div>
                    <a href="{{ route('admin.aspirations.index') }}" class="text-xs font-semibold text-village-primary hover:underline">
                        Lihat Semua →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-village-muted uppercase tracking-wider font-semibold border-b border-gray-200">
                            <tr>
                                <th class="py-2.5 px-3">No. Ref</th>
                                <th class="py-2.5 px-3">Judul Aspirasi</th>
                                <th class="py-2.5 px-3">Kategori</th>
                                <th class="py-2.5 px-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentAspirations as $asp)
                                <tr class="hover:bg-gray-50/60 transition-colors">
                                    <td class="py-3 px-3 font-mono font-bold text-village-primary">
                                        <a href="{{ route('admin.aspirations.show', $asp) }}" class="hover:underline">
                                            {{ $asp->nomor_referensi }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-3 font-medium text-village-dark truncate max-w-[160px]">
                                        {{ $asp->judul }}
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="inline-block bg-gray-100 text-gray-700 px-2 py-0.5 rounded text-[10px]">
                                            {{ $asp->kategori }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="badge {{ $asp->status_badge_color }} text-[10px] font-semibold px-2 py-0.5 rounded">
                                            {{ $asp->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-village-muted">
                                        Belum ada aspirasi masyarakat yang masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    const ctx = document.getElementById('trendsChart')?.getContext('2d');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartTrends['labels']),
            datasets: [
                {
                    label: 'Pengajuan Surat',
                    data: @json($chartTrends['services']),
                    borderColor: '#174B3A',
                    backgroundColor: 'rgba(23, 75, 58, 0.1)',
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#174B3A',
                    pointRadius: 4,
                },
                {
                    label: 'Aspirasi Warga',
                    data: @json($chartTrends['aspirations']),
                    borderColor: '#D6A84B',
                    backgroundColor: 'rgba(214, 168, 75, 0.1)',
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#D6A84B',
                    pointRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
});
</script>
@endpush

@endsection
