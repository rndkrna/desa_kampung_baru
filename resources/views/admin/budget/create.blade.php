@extends('layouts.admin')

@section('title', 'Tambah Laporan APBDes')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.budget.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Tambah Laporan APBDes</h1>
    </div>

    <form method="POST" action="{{ route('admin.budget.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-800 border-b pb-2">Informasi Anggaran</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Anggaran <span class="text-red-500">*</span></label>
                    <input type="number" name="tahun_anggaran" value="{{ old('tahun_anggaran', date('Y')) }}"
                           min="2000" max="2100" required
                           class="w-32 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('tahun_anggaran') border-red-400 @enderror">
                    @error('tahun_anggaran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Pendapatan (Rp) <span class="text-red-500">*</span></label>
                    <input type="text" inputmode="numeric" data-nominal-input name="total_pendapatan" value="{{ old('total_pendapatan') }}"
                           required placeholder="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('total_pendapatan') border-red-400 @enderror">
                    @error('total_pendapatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Belanja (Rp) <span class="text-red-500">*</span></label>
                    <input type="text" inputmode="numeric" data-nominal-input name="total_belanja" value="{{ old('total_belanja') }}"
                           required placeholder="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('total_belanja') border-red-400 @enderror">
                    @error('total_belanja') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pembiayaan (Rp)</label>
                    <input type="text" inputmode="numeric" data-nominal-input name="pembiayaan" value="{{ old('pembiayaan', 0) }}"
                           placeholder="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Realisasi (%)</label>
                    <input type="number" name="realisasi_persen" value="{{ old('realisasi_persen', 0) }}"
                           min="0" max="100" step="0.01" placeholder="0.00"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('keterangan') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">File PDF Laporan</label>
                    <input type="file" name="file_pdf" accept=".pdf"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer @error('file_pdf') border-red-400 @enderror">
                    <p class="text-xs text-gray-400 mt-1">Maks. 10 MB, format .pdf</p>
                    @error('file_pdf') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1"
                               {{ old('is_published') ? 'checked' : '' }}
                               class="w-4 h-4 text-village-primary rounded">
                        <span class="text-sm font-medium text-gray-700">Publikasikan laporan ini (tampil di halaman publik)</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('admin.budget.index') }}"
               class="px-5 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
            <button type="submit"
                    class="px-5 py-2 bg-village-primary text-white rounded-lg text-sm font-medium hover:bg-village-secondary transition-colors">
                Simpan Laporan
            </button>
        </div>
    </form>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const formatRibuan = (val) => {
        const digits = String(val).replace(/\D/g, '');
        return digits ? digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    };
    const inputs = document.querySelectorAll('[data-nominal-input]');
    inputs.forEach((input) => {
        if (input.value) input.value = formatRibuan(parseInt(input.value, 10) || input.value);
        input.addEventListener('input', () => {
            input.value = formatRibuan(input.value);
        });
        input.form?.addEventListener('submit', () => {
            input.value = input.value.replace(/\./g, '') || '0';
        });
    });
});
</script>
@endpush
@endsection
