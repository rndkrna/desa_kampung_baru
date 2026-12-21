@extends('layouts.admin')

@section('title', 'Detail Permohonan — ' . ($serviceRequest->nomor_tiket ?? '#' . $serviceRequest->id))
@section('page_title', 'Detail Permohonan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.service-requests.index') }}" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Permohonan</h1>
                <p class="text-sm font-mono text-gray-500">{{ $serviceRequest->nomor_tiket ?? '#' . $serviceRequest->id }}</p>
            </div>
        </div>
        <a href="{{ route('admin.service-requests.print', $serviceRequest) }}" target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-2 px-4 py-2 bg-village-primary hover:bg-village-secondary text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak Surat (PDF)</span>
        </a>
    </div>

    @php
        $statusLabels = [
            'diajukan'        => 'Diajukan',
            'verifikasi'      => 'Dalam Verifikasi',
            'diproses'        => 'Sedang Diproses',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'selesai'         => 'Selesai',
            'ditolak'         => 'Ditolak',
        ];
    @endphp

    {{-- Data Permohonan --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">{{ $serviceRequest->service->nama_layanan ?? 'Layanan Tidak Ditemukan' }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">Diajukan: {{ $serviceRequest->created_at->format('d F Y, H:i') }}</p>
            </div>
            <span class="flex-shrink-0 inline-flex px-3 py-1 rounded-full text-sm font-medium {{ $serviceRequest->status_badge_color }}">
                {{ $serviceRequest->status_label }}
            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Nama Pemohon</p>
                <p class="font-medium text-gray-800 mt-1">{{ $serviceRequest->nama_pemohon }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">NIK (internal)</p>
                <p class="font-medium text-gray-800 mt-1 font-mono">{{ $serviceRequest->nik }}</p>
            </div>
            @if($serviceRequest->nomor_kk)
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">No. KK (internal)</p>
                <p class="font-medium text-gray-800 mt-1 font-mono">{{ $serviceRequest->nomor_kk }}</p>
            </div>
            @endif
            @if($serviceRequest->kontak)
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Kontak</p>
                <p class="font-medium text-gray-800 mt-1">{{ $serviceRequest->kontak }}</p>
            </div>
            @endif
            @if($serviceRequest->alamat)
            <div class="col-span-2">
                <p class="text-xs text-gray-400 uppercase tracking-wide">Alamat</p>
                <p class="font-medium text-gray-800 mt-1">{{ $serviceRequest->alamat }}</p>
            </div>
            @endif
            @if($serviceRequest->keperluan)
            <div class="col-span-full">
                <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Keperluan / Keterangan</p>
                <div class="bg-gray-50 rounded-lg p-3 text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $serviceRequest->keperluan }}</div>
            </div>
            @endif
        </div>

        {{-- File lampiran --}}
        @if($serviceRequest->files->count())
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">File Lampiran ({{ $serviceRequest->files->count() }})</p>
            <div class="space-y-3">
                @foreach($serviceRequest->files as $file)
                @php
                    $isImage = str_starts_with((string) $file->mime_type, 'image/');
                    $isPdf = $file->mime_type === 'application/pdf';
                    $previewUrl = route('admin.service-requests.file.download', [$serviceRequest, $file, 'preview' => 1]);
                    $downloadUrl = route('admin.service-requests.file.download', [$serviceRequest, $file]);
                @endphp
                <div class="p-3 bg-gray-50 rounded-lg border space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2 min-w-0">
                            <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                            </svg>
                            <span class="text-sm text-gray-700 truncate">{{ $file->nama_asli ?? basename($file->path_privat) }}</span>
                            @if($file->ukuran_byte)
                            <span class="text-xs text-gray-400 shrink-0">({{ $file->formatted_size }})</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            @if($isImage || $isPdf)
                            <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 text-xs text-blue-600 hover:underline font-medium">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                <span>Pratinjau</span>
                            </a>
                            @endif
                            <a href="{{ $downloadUrl }}"
                               class="inline-flex items-center gap-1 text-xs text-village-secondary hover:underline font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                <span>Download</span>
                            </a>
                        </div>
                    </div>

                    @if($isImage)
                    <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer" class="block">
                        <img src="{{ $previewUrl }}"
                             alt="{{ $file->nama_asli ?? 'Lampiran' }}"
                             class="max-h-72 rounded-lg border border-gray-200 bg-white object-contain">
                    </a>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($serviceRequest->catatan_operator)
        <div class="border-t pt-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Catatan Petugas</p>
            <div class="bg-village-primary/5 border border-village-primary/20 rounded-lg p-4 text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $serviceRequest->catatan_operator }}</div>
        </div>
        @endif
    </div>

    {{-- Form Update Status --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-4">Perbarui Status Permohonan</h3>
        <form method="POST" action="{{ route('admin.service-requests.update', $serviceRequest) }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                    <select id="status" name="status" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                        @foreach($statusLabels as $key => $label)
                        <option value="{{ $key }}" {{ $serviceRequest->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label for="catatan_operator" class="block text-sm font-medium text-gray-700 mb-1">Catatan Petugas</label>
                <textarea id="catatan_operator" name="catatan_operator" rows="4"
                          placeholder="Tuliskan keterangan, alasan penolakan, atau instruksi perbaikan..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('catatan_operator', $serviceRequest->catatan_operator) }}</textarea>
                @error('catatan_operator') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.service-requests.index') }}"
                   class="px-5 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">Kembali</a>
                <button type="submit"
                        class="px-5 py-2 bg-village-primary text-white rounded-lg text-sm font-medium hover:bg-village-secondary transition-colors">
                    Simpan Status
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
