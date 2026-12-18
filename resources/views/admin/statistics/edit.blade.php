@extends('layouts.admin')

@section('title', 'Edit Statistik — ' . \Carbon\Carbon::parse($statistic->periode)->format('F Y'))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.statistics.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">
            Edit Statistik — {{ \Carbon\Carbon::parse($statistic->periode)->format('F Y') }}
        </h1>
    </div>

    <form method="POST" action="{{ route('admin.statistics.update', $statistic) }}" class="space-y-6">
        @csrf @method('PUT')

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-800 border-b pb-2">Data Dasar Kependudukan</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                    <input type="month" name="periode"
                           value="{{ \Carbon\Carbon::parse($statistic->periode)->format('Y-m') }}"
                           readonly
                           class="w-full border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-sm text-gray-500 cursor-not-allowed">
                    <p class="text-xs text-gray-400 mt-1">Periode tidak dapat diubah</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumber Data</label>
                    <input type="text" name="sumber_data"
                           value="{{ old('sumber_data', $statistic->sumber_data) }}"
                           placeholder="cth: Disdukcapil, Sensus 2024"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Penduduk <span class="text-red-500">*</span></label>
                    <input type="number" name="total_penduduk"
                           value="{{ old('total_penduduk', $statistic->total_penduduk) }}" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('total_penduduk') border-red-400 @enderror">
                    @error('total_penduduk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total KK <span class="text-red-500">*</span></label>
                    <input type="number" name="total_kk"
                           value="{{ old('total_kk', $statistic->total_kk) }}" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('total_kk') border-red-400 @enderror">
                    @error('total_kk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Laki-laki <span class="text-red-500">*</span></label>
                    <input type="number" name="laki_laki"
                           value="{{ old('laki_laki', $statistic->laki_laki) }}" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('laki_laki') border-red-400 @enderror">
                    @error('laki_laki') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Perempuan <span class="text-red-500">*</span></label>
                    <input type="number" name="perempuan"
                           value="{{ old('perempuan', $statistic->perempuan) }}" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('perempuan') border-red-400 @enderror">
                    @error('perempuan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
            <div>
                <h2 class="text-base font-semibold text-gray-800 border-b pb-2">Data Distribusi Kependudukan</h2>
                <p class="text-xs text-gray-500 mt-2">Ubah nama kategori atau jumlahnya langsung di bawah ini. Klik <strong>+ Tambah Baris</strong> untuk menambah kategori baru.</p>
            </div>

            @foreach([
                ['name' => 'data_usia', 'label' => 'Data Usia', 'raw' => $statistic->data_usia],
                ['name' => 'data_pendidikan', 'label' => 'Data Pendidikan', 'raw' => $statistic->data_pendidikan],
                ['name' => 'data_pekerjaan', 'label' => 'Data Pekerjaan', 'raw' => $statistic->data_pekerjaan],
                ['name' => 'data_agama', 'label' => 'Data Agama', 'raw' => $statistic->data_agama],
            ] as $field)
            @php
                $initialRows = old($field['name'])
                    ? (json_decode(old($field['name']), true) ?: [])
                    : (is_array($field['raw']) ? $field['raw'] : []);
            @endphp
            <div x-data="{ rows: {{ json_encode($initialRows) }} }" class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-semibold text-gray-800">{{ $field['label'] }}</label>
                    <button type="button" @click="rows.push({ label: '', jumlah: 0 })"
                            class="inline-flex items-center gap-1 px-3 py-1 bg-village-primary text-white rounded-lg text-xs font-medium hover:bg-village-secondary transition-colors">
                        + Tambah Baris
                    </button>
                </div>

                <input type="hidden" name="{{ $field['name'] }}" :value="JSON.stringify(rows.filter(r => r.label.trim() !== ''))">

                <div class="space-y-2">
                    <template x-for="(row, idx) in rows" :key="idx">
                        <div class="flex items-center gap-2">
                            <input type="text" x-model="row.label" placeholder="Nama kategori"
                                   class="flex-1 border border-gray-300 rounded-lg px-3 py-1.5 text-sm bg-white focus:ring-2 focus:ring-village-primary focus:border-transparent">
                            <input type="number" x-model.number="row.jumlah" min="0" placeholder="Jumlah"
                                   class="w-28 border border-gray-300 rounded-lg px-3 py-1.5 text-sm bg-white focus:ring-2 focus:ring-village-primary focus:border-transparent">
                            <button type="button" @click="rows.splice(idx, 1)"
                                    class="px-2.5 py-1.5 text-xs text-red-600 hover:bg-red-50 rounded-lg border border-red-200 bg-white transition-colors" title="Hapus baris">
                                Hapus
                            </button>
                        </div>
                    </template>
                    <p x-show="rows.length === 0" class="text-xs text-gray-400 italic">Belum ada data. Klik "+ Tambah Baris" untuk mengisi.</p>
                </div>
                @error($field['name']) <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            @endforeach
        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('admin.statistics.index') }}"
               class="px-5 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
            <button type="submit"
                    class="px-5 py-2 bg-village-primary text-white rounded-lg text-sm font-medium hover:bg-village-secondary transition-colors">
                Perbarui Data
            </button>
        </div>
    </form>
</div>
@endsection
