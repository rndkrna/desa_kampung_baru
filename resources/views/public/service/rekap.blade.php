@extends('layouts.app')

@section('head')
    <x-seo title="Rekap Layanan & Transparansi Pelayanan" description="Statistik ringkasan pelayanan masyarakat serta pelacakan status tiket pengajuan surat di Pemerintah Desa Kampung Baru."/>
@endsection

@section('content')
{{-- Hero Header --}}
<section class="bg-village-primary text-white py-12 md:py-16">
    <div class="max-w-6xl mx-auto px-4">
        <nav class="text-sm text-village-light/70 mb-3 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('services.manual') }}" class="hover:text-white transition-colors">Layanan</a>
            <span>/</span>
            <span class="text-white font-medium">Rekap Layanan</span>
        </nav>
        <h1 class="text-3xl md:text-4xl font-bold tracking-tight">Rekap Layanan Masyarakat</h1>
        <p class="text-village-light/80 text-base md:text-lg mt-2 max-w-2xl">
            Transparansi keterbukaan pelayanan publik dan pelacakan status surat permohonan warga Desa Kampung Baru.
        </p>
    </div>
</section>

{{-- Content --}}
<section class="max-w-6xl mx-auto px-4 py-12 space-y-12">
    {{-- 1. Kartu Rekapitulasi Pelayanan --}}
    <div>
        <h2 class="text-xl font-bold text-gray-900 mb-1">Transparansi Pelayanan</h2>
        <p class="text-xs text-gray-500 mb-6">Ringkasan pelayanan masyarakat berdasarkan data yang tercatat dalam sistem</p>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            {{-- Diterima --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengajuan Diterima</span>
                    <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm">📥</span>
                </div>
                <p class="text-3xl font-extrabold text-blue-600">{{ number_format($totalDiterima) }}</p>
                <p class="text-xs text-gray-400 mt-1">Total berkas teregistrasi</p>
            </div>

            {{-- Diproses --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Sedang Diproses</span>
                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-sm">⏳</span>
                </div>
                <p class="text-3xl font-extrabold text-amber-600">{{ number_format($totalDiproses) }}</p>
                <p class="text-xs text-gray-400 mt-1">Dalam verifikasi & pengerjaan</p>
            </div>

            {{-- Selesai --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Selesai Diterbitkan</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-sm">✓</span>
                </div>
                <p class="text-3xl font-extrabold text-emerald-600">{{ number_format($totalSelesai) }}</p>
                <p class="text-xs text-gray-400 mt-1">Dokumen berhasil disahkan</p>
            </div>

            {{-- Perlu Perbaikan --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Perlu Perbaikan</span>
                    <span class="w-8 h-8 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center font-bold text-sm">⚠️</span>
                </div>
                <p class="text-3xl font-extrabold text-orange-600">{{ number_format($totalPerbaikan) }}</p>
                <p class="text-xs text-gray-400 mt-1">Berkas kurang / ditolak</p>
            </div>
        </div>
    </div>

    {{-- 2. Form Cek Status Tiket Pengajuan --}}
    <div class="bg-white rounded-2xl border-2 border-village-accent/30 p-6 sm:p-8 shadow-sm">
        <div class="max-w-2xl mx-auto text-center space-y-3 mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Lacak Status Surat Anda</h2>
            <p class="text-sm text-gray-500">
                Masukkan nomor tiket atau kode referensi yang Anda peroleh saat mengajukan layanan untuk melihat progres berkas.
            </p>
        </div>

        <form method="GET" action="{{ route('services.rekap') }}" class="max-w-xl mx-auto flex flex-col sm:flex-row gap-3">
            <input type="text" name="tiket" value="{{ request('tiket') }}" required placeholder="cth: PTT-202611-ABCD atau TIKET-..."
                   class="flex-1 border border-gray-300 rounded-xl px-4 py-3 text-sm font-mono focus:ring-2 focus:ring-village-accent focus:border-transparent uppercase">
            <button type="submit"
                    class="px-6 py-3 bg-village-accent hover:opacity-95 text-village-dark font-bold rounded-xl text-sm transition-opacity shadow-sm flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <span>Cek Progres</span>
            </button>
        </form>

        {{-- Hasil Pencarian Tiket --}}
        @if($searched)
            <div id="cek-tiket-hasil" class="scroll-mt-28">
            @if($searchedRequest)
            <div class="max-w-xl mx-auto mt-8 border border-gray-200 rounded-2xl p-6 bg-gray-50/70 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                    <div>
                        <span class="text-xs font-mono text-gray-500 uppercase">Nomor Tiket</span>
                        <p class="font-mono font-bold text-base text-gray-900">{{ $searchedRequest->nomor_tiket }}</p>
                    </div>
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $searchedRequest->status_badge_color }}">
                        {{ $searchedRequest->status_label }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs text-gray-600">
                    <div>
                        <p class="text-gray-400">Layanan</p>
                        <p class="font-semibold text-gray-900 mt-0.5">{{ $searchedRequest->service->nama_layanan ?? 'Layanan' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Tanggal Pengajuan</p>
                        <p class="font-semibold text-gray-900 mt-0.5">{{ $searchedRequest->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                @if($searchedRequest->catatan_operator)
                <div class="p-3.5 rounded-xl bg-village-primary/10 border border-village-primary/20 text-xs text-gray-800">
                    <p class="font-bold text-village-primary mb-1">Catatan Petugas:</p>
                    <p class="leading-relaxed">{{ $searchedRequest->catatan_operator }}</p>
                </div>
                @endif
            </div>
            @else
            <div class="max-w-xl mx-auto mt-6 p-4 rounded-xl bg-red-50 border border-red-200 text-center text-xs text-red-700">
                Nomor tiket <strong>"{{ request('tiket') }}"</strong> tidak ditemukan dalam sistem. Pastikan kode yang dimasukkan tepat.
            </div>
            @endif
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    document.getElementById('cek-tiket-hasil')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            </script>
        @endif
    </div>

    {{-- 3. Rekap Berdasarkan Jenis Layanan Populer --}}
    @if(isset($servicesBreakdown) && $servicesBreakdown->count())
    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Volume Pelayanan per Jenis Surat</h3>
        <div class="space-y-3">
            @foreach($servicesBreakdown as $srv)
            <div class="flex items-center justify-between p-3.5 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-village-primary/10 text-village-primary flex items-center justify-center text-sm">📄</span>
                    <div>
                        <p class="font-semibold text-sm text-gray-900">{{ $srv->nama_layanan }}</p>
                        <p class="text-[11px] text-gray-500">Estimasi: {{ $srv->estimasi_hari ?? 1 }} hari kerja</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-village-primary bg-village-primary/10 px-3 py-1 rounded-full">
                    {{ $srv->requests_count }} Permohonan
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- 4. Tren Permohonan 6 Bulan Terakhir --}}
    @if(isset($monthlyLabels) && count($monthlyLabels))
    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Tren Permohonan 6 Bulan Terakhir</h3>
        <p class="text-xs text-gray-500 mb-4">Grafik volume permohonan layanan yang tercatat setiap bulan</p>
        <div class="relative h-64">
            <canvas id="rekapMonthlyChart"></canvas>
        </div>
    </div>
    {{-- Daftar Semua Permohonan Pengajuan --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5 pb-4 border-b border-gray-100">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-gray-900">Daftar Permohonan Pengajuan</h2>
                <p class="text-xs text-gray-500 mt-1">Klik nomor tiket untuk melihat detail status &amp; catatan petugas (nama pemohon disamarkan demi privasi).</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="px-4 py-3 rounded-l-xl">Nomor Tiket</th>
                        <th class="px-4 py-3">Pemohon</th>
                        <th class="px-4 py-3">Jenis Layanan</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 rounded-r-xl">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php /** @var \Illuminate\Pagination\LengthAwarePaginator $recentRequests */ @endphp
                    @forelse($recentRequests as $req)
                        @php
                            /** @var \App\Models\ServiceRequest $req */
                            $rawName = trim((string) $req->nama_pemohon);
                            $maskedName = strlen($rawName) > 2
                                ? substr($rawName, 0, 1) . str_repeat('*', max(2, min(5, strlen($rawName) - 2))) . substr($rawName, -1)
                                : $rawName;
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            <td class="px-4 py-3 font-mono font-bold text-village-primary whitespace-nowrap">
                                <a href="{{ route('services.rekap', ['tiket' => $req->nomor_tiket]) }}" class="hover:underline">
                                    {{ $req->nomor_tiket }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $maskedName }}</td>
                            <td class="px-4 py-3 text-gray-800 font-medium">{{ $req->service->nama_layanan ?? 'Layanan' }}</td>
                            <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $req->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $req->status_badge_color }}">
                                    {{ $req->status_label }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada permohonan pengajuan yang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($recentRequests) && $recentRequests->hasPages())
            <div class="mt-5">
                {{ $recentRequests->links() }}
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;
            const ctx = document.getElementById('rekapMonthlyChart')?.getContext('2d');
            if (!ctx) return;
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($monthlyLabels),
                    datasets: [{
                        label: 'Jumlah Permohonan',
                        data: @json($monthlyCounts),
                        backgroundColor: '#174B3A',
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        });
    </script>
    @endpush
    @endif
</section>
@endsection
