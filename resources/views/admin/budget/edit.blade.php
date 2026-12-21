@extends('layouts.admin')

@section('title', 'Edit APBDes ' . $budget->tahun_anggaran)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.budget.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Edit APBDes {{ $budget->tahun_anggaran }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.budget.update', $budget) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-800 border-b pb-2">Informasi Anggaran</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Anggaran</label>
                    <input type="number" name="tahun_anggaran" value="{{ $budget->tahun_anggaran }}" readonly
                           class="w-32 border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-sm text-gray-500 cursor-not-allowed">
                    <p class="text-xs text-gray-400 mt-1">Tahun tidak dapat diubah</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Pendapatan (Rp) <span class="text-red-500">*</span></label>
                    <input type="text" inputmode="numeric" data-nominal-input name="total_pendapatan"
                           value="{{ old('total_pendapatan', (int) $budget->total_pendapatan) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('total_pendapatan') border-red-400 @enderror">
                    @error('total_pendapatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Belanja (Rp) <span class="text-red-500">*</span></label>
                    <input type="text" inputmode="numeric" data-nominal-input name="total_belanja"
                           value="{{ old('total_belanja', (int) $budget->total_belanja) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('total_belanja') border-red-400 @enderror">
                    @error('total_belanja') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pembiayaan (Rp)</label>
                    <input type="text" inputmode="numeric" data-nominal-input name="pembiayaan"
                           value="{{ old('pembiayaan', (int) $budget->pembiayaan) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Realisasi (%)</label>
                    <input type="number" name="realisasi_persen"
                           value="{{ old('realisasi_persen', $budget->realisasi_persen) }}" min="0" max="100" step="0.01"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('keterangan', $budget->keterangan) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ganti File PDF Laporan</label>
                    @if($budget->file_pdf)
                    <div class="flex items-center gap-3 mb-2 p-3 bg-gray-50 rounded-lg border">
                        <svg class="w-8 h-8 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 18h12V6l-4-4H4v16zm8-14l3 3h-3V4z"/>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700">File PDF tersedia</p>
                            <a href="{{ route('admin.budget.download-pdf', $budget) }}"
                               class="text-xs text-village-secondary hover:underline">Download PDF saat ini</a>
                        </div>
                    </div>
                    @endif
                    <input type="file" name="file_pdf" accept=".pdf"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer @error('file_pdf') border-red-400 @enderror">
                    <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengganti file. Maks. 10 MB.</p>
                    @error('file_pdf') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1"
                               {{ old('is_published', $budget->is_published) ? 'checked' : '' }}
                               class="w-4 h-4 text-village-primary rounded">
                        <span class="text-sm font-medium text-gray-700">Publikasikan laporan ini</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="{{ route('admin.budget.index') }}"
               class="px-5 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">Batal</a>
            <button type="submit"
                    class="px-5 py-2 bg-village-primary text-white rounded-lg text-sm font-medium hover:bg-village-secondary transition-colors">
                Perbarui Laporan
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
