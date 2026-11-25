@extends('layouts.admin')

@section('title', 'Detail Permohonan — ' . ($serviceRequest->nomor_tiket ?? '#' . $serviceRequest->id))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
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

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    @php
        $statusColors = [
            'menunggu'     => 'bg-yellow-100 text-yellow-700 border-yellow-200',
            'diproses'     => 'bg-blue-100 text-blue-700 border-blue-200',
            'selesai'      => 'bg-green-100 text-green-700 border-green-200',
            'ditolak'      => 'bg-red-100 text-red-700 border-red-200',
            'perlu_revisi' => 'bg-orange-100 text-orange-700 border-orange-200',
        ];
        $statusLabels = [
            'menunggu'     => 'Menunggu',
            'diproses'     => 'Diproses',
            'selesai'      => 'Selesai',
            'ditolak'      => 'Ditolak',
            'perlu_revisi' => 'Perlu Revisi',
        ];
    @endphp

    {{-- Data Permohonan --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">{{ $serviceRequest->service->nama ?? 'Layanan Tidak Ditemukan' }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">Diajukan: {{ $serviceRequest->created_at->format('d F Y, H:i') }}</p>
            </div>
            <span class="flex-shrink-0 inline-flex px-3 py-1 rounded-full text-sm font-medium border {{ $statusColors[$serviceRequest->status] ?? 'bg-gray-100 text-gray-600 border-gray-200' }}">
                {{ $statusLabels[$serviceRequest->status] ?? $serviceRequest->status }}
            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Nama Pemohon</p>
                <p class="font-medium text-gray-800 mt-1">{{ $serviceRequest->nama_pemohon }}</p>
            </div>
            {{-- NIK tidak ditampilkan di UI publik / admin list —
                 hanya tampil di detail internal ini untuk petugas --}}
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">NIK (internal)</p>
                <p class="font-medium text-gray-800 mt-1 font-mono">{{ $serviceRequest->nik }}</p>
            </div>
            @if($serviceRequest->telepon)
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Telepon</p>
                <p class="font-medium text-gray-800 mt-1">{{ $serviceRequest->telepon }}</p>
            </div>
            @endif
            @if($serviceRequest->keterangan)
            <div class="col-span-full">
                <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Keterangan Pemohon</p>
                <div class="bg-gray-50 rounded-lg p-3 text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $serviceRequest->keterangan }}</div>
            </div>
            @endif
        </div>

        {{-- File lampiran --}}
        @if($serviceRequest->files->count())
        <div>
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">File Lampiran ({{ $serviceRequest->files->count() }})</p>
            <div class="space-y-2">
                @foreach($serviceRequest->files as $file)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                        </svg>
                        <span class="text-sm text-gray-700">{{ $file->nama_file ?? basename($file->path) }}</span>
                        @if($file->ukuran)
                        <span class="text-xs text-gray-400">({{ number_format($file->ukuran / 1024, 1) }} KB)</span>
                        @endif
                    </div>
                    <a href="{{ route('admin.service-requests.file.download', [$serviceRequest, $file]) }}"
                       class="inline-flex items-center gap-1 text-xs text-village-secondary hover:underline font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($serviceRequest->catatan)
        <div class="border-t pt-4">
            <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Catatan Petugas</p>
            <div class="bg-village-primary/5 border border-village-primary/20 rounded-lg p-4 text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $serviceRequest->catatan }}</div>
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                        @foreach($statusLabels as $key => $label)
                        <option value="{{ $key }}" {{ $serviceRequest->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Petugas</label>
                <textarea name="catatan" rows="4"
                          placeholder="Tuliskan keterangan, alasan penolakan, atau instruksi revisi..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('catatan', $serviceRequest->catatan) }}</textarea>
                @error('catatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
