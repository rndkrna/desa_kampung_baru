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

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-800 border-b pb-2">Data Distribusi (Format JSON)</h2>
            <p class="text-xs text-gray-500">Isi dengan array JSON. Contoh: <code class="bg-gray-100 px-1 rounded">[{"label":"0-14 tahun","jumlah":520},{"label":"15-64 tahun","jumlah":1850}]</code></p>

            @foreach([
                ['name' => 'data_usia', 'label' => 'Data Usia', 'placeholder' => '[{"label":"0-14 tahun","jumlah":520},{"label":"15-64 tahun","jumlah":1850},{"label":"65+ tahun","jumlah":130}]'],
                ['name' => 'data_pendidikan', 'label' => 'Data Pendidikan', 'placeholder' => '[{"label":"SD","jumlah":600},{"label":"SMP","jumlah":400},{"label":"SMA","jumlah":700},{"label":"S1","jumlah":200}]'],
                ['name' => 'data_pekerjaan', 'label' => 'Data Pekerjaan', 'placeholder' => '[{"label":"Petani","jumlah":800},{"label":"PNS","jumlah":120},{"label":"Wiraswasta","jumlah":350}]'],
                ['name' => 'data_agama', 'label' => 'Data Agama', 'placeholder' => '[{"label":"Islam","jumlah":2400},{"label":"Kristen","jumlah":50}]'],
            ] as $field)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ $field['label'] }}</label>
                <textarea name="{{ $field['name'] }}" rows="3"
                          placeholder="{{ $field['placeholder'] }}"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-village-primary focus:border-transparent @error($field['name']) border-red-400 @enderror">{{ old($field['name']) }}</textarea>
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
