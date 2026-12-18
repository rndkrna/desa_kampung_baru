@extends('layouts.admin')

@section('title', 'Statistik Kependudukan')

@section('content')
<div class="space-y-6" x-data="{ showImport: false }">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Statistik Kependudukan</h1>
            <p class="text-sm text-gray-500 mt-1">Data statistik penduduk Desa Kampung Baru per periode</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.statistics.export-csv') }}"
               class="inline-flex items-center gap-1.5 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 px-3.5 py-2 rounded-lg text-sm font-medium transition-colors">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Export CSV</span>
            </a>
            <button type="button" @click="showImport = !showImport"
                    class="inline-flex items-center gap-1.5 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 px-3.5 py-2 rounded-lg text-sm font-medium transition-colors">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span>Import CSV</span>
            </button>
            <a href="{{ route('admin.statistics.create') }}"
               class="inline-flex items-center gap-2 bg-village-primary hover:bg-village-secondary text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Data Statistik
            </a>
        </div>
    </div>

    {{-- Form Import CSV --}}
    <div x-show="showImport" style="display: none;" class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="POST" action="{{ route('admin.statistics.import-csv') }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row sm:items-center gap-3">
            @csrf
            <div class="flex-1">
                <input type="file" name="csv_file" accept=".csv,.txt" required
                       class="w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-village-primary/10 file:text-village-primary">
                <p class="text-[11px] text-gray-400 mt-1">Kolom CSV: <code>periode (YYYY-MM), total_penduduk, total_kk, laki_laki, perempuan, sumber_data</code> (gunakan Export CSV sebagai contoh template).</p>
            </div>
            <button type="submit" class="px-4 py-2 bg-village-primary text-white rounded-lg text-sm font-medium hover:bg-village-secondary transition-colors shrink-0">
                Proses Import
            </button>
        </form>
    </div>

    {{-- Latest Stats Cards --}}
    @if($latest)
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Total Penduduk</p>
            <p class="text-2xl font-bold text-village-primary mt-1">{{ number_format($latest->total_penduduk) }}</p>
            <p class="text-xs text-gray-400 mt-1">Periode {{ \Carbon\Carbon::parse($latest->periode)->format('M Y') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Laki-laki</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ number_format($latest->laki_laki) }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $latest->total_penduduk > 0 ? number_format($latest->laki_laki / $latest->total_penduduk * 100, 1) : 0 }}%</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Perempuan</p>
            <p class="text-2xl font-bold text-pink-600 mt-1">{{ number_format($latest->perempuan) }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $latest->total_penduduk > 0 ? number_format($latest->perempuan / $latest->total_penduduk * 100, 1) : 0 }}%</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Total KK</p>
            <p class="text-2xl font-bold text-village-accent mt-1">{{ number_format($latest->total_kk) }}</p>
            <p class="text-xs text-gray-400 mt-1">Kepala Keluarga</p>
        </div>
    </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs text-gray-600 uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3 text-right">Total Penduduk</th>
                        <th class="px-4 py-3 text-right">Laki-laki</th>
                        <th class="px-4 py-3 text-right">Perempuan</th>
                        <th class="px-4 py-3 text-right">Total KK</th>
                        <th class="px-4 py-3">Sumber Data</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($statistics as $stat)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ \Carbon\Carbon::parse($stat->periode)->format('F Y') }}
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-village-primary">
                            {{ number_format($stat->total_penduduk) }}
                        </td>
                        <td class="px-4 py-3 text-right text-blue-600">{{ number_format($stat->laki_laki) }}</td>
                        <td class="px-4 py-3 text-right text-pink-600">{{ number_format($stat->perempuan) }}</td>
                        <td class="px-4 py-3 text-right text-gray-700">{{ number_format($stat->total_kk) }}</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $stat->sumber_data ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.statistics.edit', $stat) }}"
                                   class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.statistics.destroy', $stat) }}"
                                      onsubmit="return confirm('Hapus data statistik periode ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                            Belum ada data statistik kependudukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($statistics->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $statistics->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
