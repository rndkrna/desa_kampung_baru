@extends('layouts.app')

@section('title', 'Data & Statistik Kependudukan — ' . ($profile?->nama_desa ?? 'Pemerintah Desa Kampung Baru'))
@section('meta_description', 'Grafik dan ringkasan data kependudukan Desa Kampung Baru: rasio gender, kelompok usia, tingkat pendidikan, dan profesi warga.')

@section('content')

<!-- Header Breadcrumb & Judul -->
<div class="bg-gradient-to-b from-village-primary to-village-secondary text-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-xs text-white/70 mb-3">
            <a href="{{ url('/') }}" class="hover:text-village-accent transition-colors">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            <span class="text-white font-medium">Statistik Kependudukan</span>
        </div>
        <h1 class="font-heading font-black text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight">
            Data & Statistik Kependudukan
        </h1>
        <p class="text-white/80 text-sm sm:text-base mt-2 max-w-2xl">
            Transparansi demografi kependudukan {{ $profile?->nama_desa ?? 'Desa Kampung Baru' }} berdasarkan data agregat terverifikasi.
        </p>
    </div>
</div>

<div class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

        <!-- 4 Kartu Ringkasan Angka Besar (Count-Up) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6" data-reveal>
            <!-- 1. Total Penduduk -->
            <div class="card p-6 border-t-4 border-t-village-primary text-center card-hover">
                <div class="w-12 h-12 mx-auto rounded-full bg-village-primary/10 text-village-primary flex items-center justify-center mb-3">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div class="font-heading font-black text-3xl sm:text-4xl text-village-primary tracking-tight">
                    <span data-count="{{ $statistics?->total_penduduk ?? 4850 }}">0</span>
                </div>
                <div class="text-xs sm:text-sm font-semibold text-village-dark mt-2">Total Penduduk</div>
                <div class="text-xs text-village-muted mt-0.5">Jiwa Terdaftar</div>
            </div>

            <!-- 2. Kepala Keluarga -->
            <div class="card p-6 border-t-4 border-t-village-secondary text-center card-hover">
                <div class="w-12 h-12 mx-auto rounded-full bg-village-secondary/10 text-village-secondary flex items-center justify-center mb-3">
                    <i data-lucide="home" class="w-6 h-6"></i>
                </div>
                <div class="font-heading font-black text-3xl sm:text-4xl text-village-secondary tracking-tight">
                    <span data-count="{{ $statistics?->total_kk ?? 1420 }}">0</span>
                </div>
                <div class="text-xs sm:text-sm font-semibold text-village-dark mt-2">Kepala Keluarga</div>
                <div class="text-xs text-village-muted mt-0.5">Buku KK Aktif</div>
            </div>

            <!-- 3. Laki-Laki -->
            <div class="card p-6 border-t-4 border-t-blue-600 text-center card-hover">
                <div class="w-12 h-12 mx-auto rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-3">
                    <i data-lucide="user" class="w-6 h-6"></i>
                </div>
                <div class="font-heading font-black text-3xl sm:text-4xl text-blue-700 tracking-tight">
                    <span data-count="{{ $statistics?->laki_laki ?? 2470 }}">0</span>
                </div>
                <div class="text-xs sm:text-sm font-semibold text-village-dark mt-2">Laki-Laki</div>
                <div class="text-xs text-village-muted mt-0.5">{{ number_format((($statistics?->laki_laki ?? 2470) / ($statistics?->total_penduduk ?: 1)) * 100, 1) }}% dari Total</div>
            </div>

            <!-- 4. Perempuan -->
            <div class="card p-6 border-t-4 border-t-rose-500 text-center card-hover">
                <div class="w-12 h-12 mx-auto rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mb-3">
                    <i data-lucide="user-check" class="w-6 h-6"></i>
                </div>
                <div class="font-heading font-black text-3xl sm:text-4xl text-rose-600 tracking-tight">
                    <span data-count="{{ $statistics?->perempuan ?? 2380 }}">0</span>
                </div>
                <div class="text-xs sm:text-sm font-semibold text-village-dark mt-2">Perempuan</div>
                <div class="text-xs text-village-muted mt-0.5">{{ number_format((($statistics?->perempuan ?? 2380) / ($statistics?->total_penduduk ?: 1)) * 100, 1) }}% dari Total</div>
            </div>
        </div>

        <!-- 4 Grid Visualisasi Grafik (Chart.js) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" data-reveal>

            <!-- Grafik 1: Proporsi Jenis Kelamin (Doughnut Chart) -->
            <div class="card p-6 sm:p-8 border border-village-border">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-heading font-bold text-lg text-village-primary">Proporsi Jenis Kelamin</h2>
                        <p class="text-xs text-village-muted">Perbandingan jumlah warga pria dan wanita</p>
                    </div>
                    <i data-lucide="pie-chart" class="w-5 h-5 text-village-secondary"></i>
                </div>
                <div class="relative h-64 flex items-center justify-center">
                    <canvas id="genderChart"></canvas>
                </div>
            </div>

            <!-- Grafik 2: Distribusi Kelompok Usia (Bar Chart) -->
            <div class="card p-6 sm:p-8 border border-village-border">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-heading font-bold text-lg text-village-primary">Piramida Kelompok Usia</h2>
                        <p class="text-xs text-village-muted">Rentang usia produktif dan non-produktif</p>
                    </div>
                    <i data-lucide="bar-chart-2" class="w-5 h-5 text-village-secondary"></i>
                </div>
                <div class="relative h-64">
                    <canvas id="ageChart"></canvas>
                </div>
            </div>

            <!-- Grafik 3: Tingkat Pendidikan (Bar Chart) -->
            <div class="card p-6 sm:p-8 border border-village-border">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-heading font-bold text-lg text-village-primary">Tingkat Pendidikan Terakhir</h2>
                        <p class="text-xs text-village-muted">Jenjang pendidikan masyarakat terdata</p>
                    </div>
                    <i data-lucide="graduation-cap" class="w-5 h-5 text-village-secondary"></i>
                </div>
                <div class="relative h-64">
                    <canvas id="educationChart"></canvas>
                </div>
            </div>

            <!-- Grafik 4: Mata Pencaharian / Profesi (Horizontal Bar Chart) -->
            <div class="card p-6 sm:p-8 border border-village-border">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-heading font-bold text-lg text-village-primary">Mata Pencaharian & Profesi</h2>
                        <p class="text-xs text-village-muted">Komposisi bidang pekerjaan warga desa</p>
                    </div>
                    <i data-lucide="briefcase" class="w-5 h-5 text-village-secondary"></i>
                </div>
                <div class="relative h-64">
                    <canvas id="professionChart"></canvas>
                </div>
            </div>

        </div>

        <!-- Catatan Kepatuhan Privasi Data & Sumber Resmi -->
        <div class="card p-6 border border-emerald-200 bg-emerald-50/60 rounded-2xl flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
            <div class="text-xs sm:text-sm text-emerald-950 space-y-1">
                <h2 class="font-heading font-bold text-emerald-900 text-base">Keterbukaan Data & Perlindungan Privasi (UU PDP)</h2>
                <p>
                    Seluruh data yang dipublikasikan pada halaman ini merupakan data agregat murni hasil rekapitulasi statistik resmi. Pemerintah Desa Kampung Baru tidak mempublikasikan identitas pribadi (seperti NIK, nomor KK, nomor kontak, maupun alamat rumah warga) demi menjunjung tinggi kerahasiaan dan privasi masyarakat.
                </p>
                @if($statistics?->sumber_data)
                    <p class="text-emerald-800 font-semibold pt-1">
                        Sumber Data: {{ $statistics->sumber_data }} (Pembaruan Terakhir: {{ $statistics->periode }})
                    </p>
                @endif
            </div>
        </div>

    </div>
</div>

@push('scripts')
<!-- Inisialisasi Visualisasi Chart.js -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    // 1. Gender Doughnut Chart
    const ctxGender = document.getElementById('genderChart')?.getContext('2d');
    if (ctxGender) {
        new Chart(ctxGender, {
            type: 'doughnut',
            data: {
                labels: @json($chartGender['labels']),
                datasets: [{
                    data: @json($chartGender['data']),
                    backgroundColor: ['#174B3A', '#D6A84B'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // 2. Kelompok Usia Bar Chart
    const ctxAge = document.getElementById('ageChart')?.getContext('2d');
    if (ctxAge) {
        new Chart(ctxAge, {
            type: 'bar',
            data: {
                labels: @json($chartUsia['labels']),
                datasets: [{
                    label: 'Jiwa',
                    data: @json($chartUsia['data']),
                    backgroundColor: '#2E7658',
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    // 3. Pendidikan Bar Chart
    const ctxEdu = document.getElementById('educationChart')?.getContext('2d');
    if (ctxEdu) {
        new Chart(ctxEdu, {
            type: 'bar',
            data: {
                labels: @json($chartPendidikan['labels']),
                datasets: [{
                    label: 'Orang',
                    data: @json($chartPendidikan['data']),
                    backgroundColor: '#D6A84B',
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    // 4. Profesi Horizontal Bar Chart
    const ctxProf = document.getElementById('professionChart')?.getContext('2d');
    if (ctxProf) {
        new Chart(ctxProf, {
            type: 'bar',
            data: {
                labels: @json($chartPekerjaan['labels']),
                datasets: [{
                    label: 'Jiwa',
                    data: @json($chartPekerjaan['data']),
                    backgroundColor: '#174B3A',
                    borderRadius: 6,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });
    }
});
</script>
@endpush

@endsection
