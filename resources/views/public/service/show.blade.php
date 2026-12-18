@extends('layouts.app')

@section('head')
    <x-seo :title="$service->nama_layanan"
            :description="$service->deskripsi ?? 'Layanan administrasi ' . $service->nama_layanan . ' — Desa Kampung Baru'"/>
@endsection

@section('content')
<section class="bg-village-primary text-white py-10">
    <div class="max-w-4xl mx-auto px-4">
        <nav class="text-sm text-village-light/70 mb-3 flex gap-1" aria-label="Breadcrumb">
            <a href="{{ route('services.index') }}" class="hover:text-white">Layanan</a>
            <span>/</span>
            <span>{{ $service->nama_layanan }}</span>
        </nav>
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white/15 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                <i data-lucide="file-text" class="w-7 h-7 text-village-accent"></i>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-bold">{{ $service->nama_layanan }}</h1>
                <div class="flex flex-wrap items-center gap-2 mt-1.5 text-xs">
                    @if($service->is_online)
                    <span class="inline-flex px-2.5 py-0.5 bg-green-400/25 text-green-100 rounded-full font-medium">✓ Tersedia Online</span>
                    @endif
                    <span class="inline-flex px-2.5 py-0.5 bg-white/15 text-white rounded-full">Estimasi: {{ $service->estimasi_hari ?? 1 }} hari kerja</span>
                    <span class="inline-flex px-2.5 py-0.5 bg-village-accent/25 text-village-accent rounded-full font-semibold">Biaya: {{ $service->biaya ?? 'Gratis' }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="max-w-4xl mx-auto px-4 py-10">
    <div class="grid md:grid-cols-2 gap-10">
        {{-- Info Layanan --}}
        <div class="space-y-6">
            @if($service->deskripsi)
            <div>
                <h2 class="text-base font-semibold text-gray-900 mb-2">Tentang Layanan</h2>
                <p class="text-gray-600 leading-relaxed">{{ $service->deskripsi }}</p>
            </div>
            @endif

            @if($service->persyaratan)
            <div>
                <h2 class="text-base font-semibold text-gray-900 mb-3">Persyaratan</h2>
                <div class="bg-village-primary/5 rounded-xl p-4">
                    <ul class="space-y-2">
                        @foreach(array_filter(explode("\n", \App\Helpers\HtmlSanitizer::toPlainText($service->persyaratan))) as $syarat)
                        <li class="flex items-start gap-2 text-sm text-gray-700">
                            <svg class="w-4 h-4 text-village-secondary mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ ltrim(trim($syarat), '-•* ') }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            @if(!$service->is_online)
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 text-sm text-orange-800">
                <p class="font-medium mb-1">Layanan Tatap Muka</p>
                <p>Silakan datang langsung ke Kantor Desa Kampung Baru dengan membawa dokumen persyaratan di atas.</p>
            </div>
            @endif
        </div>

        {{-- Form Pengajuan Online --}}
        @if($service->is_online)
        <div>
            <h2 class="text-base font-semibold text-gray-900 mb-4">Form Pengajuan Online</h2>

            @if(session('submission_success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-5">
                <p class="font-semibold text-green-800">Permohonan berhasil dikirim!</p>
                <p class="text-sm text-green-700 mt-1">No. Tiket: <strong class="font-mono">{{ session('ticket_number') }}</strong></p>
                <p class="text-xs text-green-600 mt-1">
                    Simpan nomor tiket untuk memantau status permohonan Anda di halaman
                    <a href="{{ route('services.rekap', ['tiket' => session('ticket_number')]) }}" class="underline font-semibold">Rekap & Cek Tiket</a>.
                </p>
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
                <ul class="text-sm text-red-700 space-y-1 list-disc list-inside">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('services.submit', $service->slug) }}"
                  enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="nama_pemohon" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input id="nama_pemohon" type="text" name="nama_pemohon" value="{{ old('nama_pemohon') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK (16 Digit) <span class="text-red-500">*</span></label>
                        <input id="nik" type="text" name="nik" value="{{ old('nik') }}" required
                               maxlength="16" placeholder="16 digit NIK"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-village-primary focus:border-transparent">
                    </div>
                    <div>
                        <label for="kontak" class="block text-sm font-medium text-gray-700 mb-1">WhatsApp / Telepon <span class="text-red-500">*</span></label>
                        <input id="kontak" type="tel" name="kontak" value="{{ old('kontak') }}" required
                               placeholder="08xxxxxxxxxx"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                    </div>
                </div>
                <p class="text-xs text-gray-400 -mt-2">NIK hanya digunakan untuk verifikasi petugas dan tidak ditampilkan publik.</p>
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat Domisili</label>
                    <input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}"
                           placeholder="Dusun / RT / RW"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div>
                    <label for="keperluan" class="block text-sm font-medium text-gray-700 mb-1">Keperluan / Keterangan <span class="text-red-500">*</span></label>
                    <textarea id="keperluan" name="keperluan" rows="3" required
                              placeholder="Jelaskan keperluan pengajuan surat..."
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('keperluan') }}</textarea>
                </div>
                <div>
                    <label for="files" class="block text-sm font-medium text-gray-700 mb-1">Lampiran Dokumen</label>
                    <input id="files" type="file" name="files[]" multiple accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-village-primary file:text-white hover:file:bg-village-secondary cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1">PDF/JPG/PNG, maks. 5 MB per file (maks. 5 berkas)</p>
                </div>
                <button type="submit"
                        class="w-full bg-village-primary hover:bg-village-secondary text-white font-medium py-3 rounded-xl transition-colors">
                    Ajukan Permohonan
                </button>
            </form>
        </div>
        @endif
    </div>
</section>
@endsection
