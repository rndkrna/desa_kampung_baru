@extends('layouts.admin')

@section('title', 'Tambah Data Statistik')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.statistics.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Tambah Data Statistik</h1>
    </div>

    <form method="POST" action="{{ route('admin.statistics.store') }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-800 border-b pb-2">Data Dasar Kependudukan</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Periode <span class="text-red-500">*</span></label>
                    <input type="month" name="periode" value="{{ old('periode') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('periode') border-red-400 @enderror">
                    @error('periode') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumber Data</label>
                    <input type="text" name="sumber_data" value="{{ old('sumber_data') }}"
                           placeholder="cth: Disdukcapil, Sensus 2024"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Penduduk <span class="text-red-500">*</span></label>
                    <input type="number" name="total_penduduk" value="{{ old('total_penduduk') }}" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('total_penduduk') border-red-400 @enderror">
                    @error('total_penduduk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total KK <span class="text-red-500">*</span></label>
                    <input type="number" name="total_kk" value="{{ old('total_kk') }}" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('total_kk') border-red-400 @enderror">
                    @error('total_kk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Laki-laki <span class="text-red-500">*</span></label>
                    <input type="number" name="laki_laki" value="{{ old('laki_laki') }}" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('laki_laki') border-red-400 @enderror">
                    @error('laki_laki') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Perempuan <span class="text-red-500">*</span></label>
                    <input type="number" name="perempuan" value="{{ old('perempuan') }}" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('perempuan') border-red-400 @enderror">
                    @error('perempuan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
            <div>
                <h2 class="text-base font-semibold text-gray-800 border-b pb-2">Data Distribusi Kependudukan</h2>
                <p class="text-xs text-gray-500 mt-2">Isi kategori dan jumlahnya pada kolom di bawah. Klik <strong>+ Tambah Baris</strong> untuk menambah kategori baru.</p>
            </div>

            @foreach([
                ['name' => 'data_usia', 'label' => 'Data Usia', 'default' => [['label' => '0-14 tahun', 'jumlah' => 0], ['label' => '15-64 tahun', 'jumlah' => 0], ['label' => '65+ tahun', 'jumlah' => 0]]],
                ['name' => 'data_pendidikan', 'label' => 'Data Pendidikan', 'default' => [['label' => 'SD', 'jumlah' => 0], ['label' => 'SMP', 'jumlah' => 0], ['label' => 'SMA', 'jumlah' => 0], ['label' => 'S1', 'jumlah' => 0]]],
                ['name' => 'data_pekerjaan', 'label' => 'Data Pekerjaan', 'default' => [['label' => 'Petani', 'jumlah' => 0], ['label' => 'Wiraswasta', 'jumlah' => 0], ['label' => 'PNS', 'jumlah' => 0]]],
                ['name' => 'data_agama', 'label' => 'Data Agama', 'default' => [['label' => 'Islam', 'jumlah' => 0], ['label' => 'Kristen', 'jumlah' => 0]]],
            ] as $field)
            @php
                $initialRows = old($field['name']) ? (json_decode(old($field['name']), true) ?: $field['default']) : $field['default'];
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
                            <input type="text" x-model="row.label" placeholder="Nama kategori (cth: SD / Petani)"
                                   class="flex-1 border border-gray-300 rounded-lg px-3 py-1.5 text-sm bg-white focus:ring-2 focus:ring-village-primary focus:border-transparent">
                            <input type="number" x-model.number="row.jumlah" min="0" placeholder="Jumlah"
                                   class="w-28 border border-gray-300 rounded-lg px-3 py-1.5 text-sm bg-white focus:ring-2 focus:ring-village-primary focus:border-transparent">
                            <button type="button" @click="rows.splice(idx, 1)" x-show="rows.length > 0"
                                    class="px-2.5 py-1.5 text-xs text-red-600 hover:bg-red-50 rounded-lg border border-red-200 bg-white transition-colors" title="Hapus baris">
                                Hapus
                            </button>
                        </div>
                    </template>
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
                Simpan Data
            </button>
        </div>
    </form>
</div>
@endsection
