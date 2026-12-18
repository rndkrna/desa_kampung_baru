@extends('layouts.admin')

@section('title', 'Laporan APBDes')

@section('content')
<div class="space-y-6" x-data="{ showImport: false }">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan APBDes</h1>
            <p class="text-sm text-gray-500 mt-1">Transparansi Anggaran Pendapatan & Belanja Desa</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.budget.export-csv') }}"
               class="inline-flex items-center gap-1.5 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 px-3.5 py-2 rounded-lg text-sm font-medium transition-colors">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Export CSV</span>
            </a>
            <button type="button" @click="showImport = !showImport"
                    class="inline-flex items-center gap-1.5 border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 px-3.5 py-2 rounded-lg text-sm font-medium transition-colors">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span>Import CSV</span>
            </button>
            <a href="{{ route('admin.budget.create') }}"
               class="inline-flex items-center gap-2 bg-village-primary hover:bg-village-secondary text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Laporan
            </a>
        </div>
    </div>

    {{-- Form Import CSV --}}
    <div x-show="showImport" style="display: none;" class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="POST" action="{{ route('admin.budget.import-csv') }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row sm:items-center gap-3">
            @csrf
            <div class="flex-1">
                <input type="file" name="csv_file" accept=".csv,.txt" required
                       class="w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-village-primary/10 file:text-village-primary">
                <p class="text-[11px] text-gray-400 mt-1">Kolom CSV: <code>tahun_anggaran, total_pendapatan, total_belanja, pembiayaan, realisasi_persen, keterangan, is_published</code> (gunakan Export CSV sebagai contoh template).</p>
            </div>
            <button type="submit" class="px-4 py-2 bg-village-primary text-white rounded-lg text-sm font-medium hover:bg-village-secondary transition-colors shrink-0">
                Proses Import
            </button>
        </form>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
        {{ session('success') }}
    </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs text-gray-600 uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3">Tahun</th>
                        <th class="px-4 py-3 text-right">Total Pendapatan</th>
                        <th class="px-4 py-3 text-right">Total Belanja</th>
                        <th class="px-4 py-3">Realisasi</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">PDF</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($budgets as $budget)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-bold text-village-primary text-lg">{{ $budget->tahun_anggaran }}</td>
                        <td class="px-4 py-3 text-right text-gray-800">{{ format_rupiah($budget->total_pendapatan) }}</td>
                        <td class="px-4 py-3 text-right text-gray-800">{{ format_rupiah($budget->total_belanja) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2 min-w-[120px]">
                                <div class="flex-1 bg-gray-100 rounded-full h-2">
                                    <div class="bg-village-secondary h-2 rounded-full"
                                         style="width: {{ min(100, $budget->realisasi_persen ?? 0) }}%"></div>
                                </div>
                                <span class="text-xs font-medium text-gray-700 w-10 text-right">{{ number_format($budget->realisasi_persen ?? 0, 1) }}%</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="{{ route('admin.budget.toggle-publish', $budget) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium transition-colors {{ $budget->is_published ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                    {{ $budget->is_published ? '✓ Dipublikasi' : '○ Draft' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($budget->file_pdf)
                            <a href="{{ route('admin.budget.download-pdf', $budget) }}"
                               class="inline-flex items-center gap-1 text-xs text-red-600 hover:underline">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 18h12V6l-4-4H4v16zm8-14l3 3h-3V4z"/>
                                </svg>
                                PDF
                            </a>
                            @else
                            <span class="text-xs text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.budget.edit', $budget) }}"
                                   class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.budget.destroy', $budget) }}"
                                      onsubmit="return confirm('Hapus laporan APBDes {{ $budget->tahun_anggaran }}?')">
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
                            Belum ada data laporan APBDes.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($budgets->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $budgets->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
