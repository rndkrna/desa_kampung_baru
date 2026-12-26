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
                           placeholder="Dusun / Jalan / Desa Kampung Baru"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>

                @php
                    $slugLower = strtolower($service->slug . ' ' . $service->nama_layanan);
                @endphp

                {{-- Form Khusus Sesuai Jenis Layanan (Standar Resmi Kampong Kampung Baru) --}}
                @if(str_contains($slugLower, 'tidak-mampu') || str_contains($slugLower, 'sktm') || str_contains($slugLower, 'tidak mampu') || str_contains($slugLower, 'miskin'))
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-bold text-village-primary uppercase tracking-wide">Data Surat Keterangan Tidak Mampu / Miskin</p>
                            <a href="{{ route('services.template-sktm') }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 text-[11px] font-semibold text-village-primary hover:underline">
                                <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                <span>Template Surat Pernyataan Tidak Mampu &rarr;</span>
                            </a>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tempat / Tanggal Lahir <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Tempat/Tgl Lahir]" value="{{ old('extra.Tempat/Tgl Lahir') }}" required placeholder="Contoh: Kampung Baru, 21-12-1999"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="extra[Jenis Kelamin]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Status Perkawinan <span class="text-red-500">*</span></label>
                                <select name="extra[Status Perkawinan]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Belum Kawin">Belum Kawin</option>
                                    <option value="Kawin">Kawin</option>
                                    <option value="Cerai Hidup">Cerai Hidup</option>
                                    <option value="Cerai Mati">Cerai Mati</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Agama <span class="text-red-500">*</span></label>
                                <select name="extra[Agama]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Pekerjaan <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Pekerjaan]" value="{{ old('extra.Pekerjaan') }}" required placeholder="Contoh: Petani/Pekebun"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                @elseif(str_contains($slugLower, 'usaha') || str_contains($slugLower, 'sku'))
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                        <p class="text-xs font-bold text-village-primary uppercase tracking-wide">Data Surat Keterangan Usaha (SKU)</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tempat, Tanggal Lahir <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Tempat, tanggal lahir]" value="{{ old('extra.Tempat, tanggal lahir') }}" required placeholder="Contoh: Kampung Baru, 27-03-1985"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="extra[Jenis kelamin]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Agama <span class="text-red-500">*</span></label>
                                <select name="extra[Agama]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Pekerjaan <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Pekerjaan]" value="{{ old('extra.Pekerjaan') }}" required placeholder="Contoh: Mengurus Rumah Tangga"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama / Jenis Usaha <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Jenis Usaha]" value="{{ old('extra.Jenis Usaha') }}" required placeholder="Contoh: Jualan Ikan / Warung Sembako"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                @elseif(str_contains($slugLower, 'berkelakuan-baik') || str_contains($slugLower, 'kelakuan baik') || str_contains($slugLower, 'skbb'))
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                        <p class="text-xs font-bold text-village-primary uppercase tracking-wide">Data Surat Keterangan Berkelakuan Baik (SKBB)</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tempat / Tgl Lahir <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Tempat/Tgl lahir]" value="{{ old('extra.Tempat/Tgl lahir') }}" required placeholder="Contoh: Selok Aceh, 01-01-1990"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="extra[Jenis Kelamin]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Agama <span class="text-red-500">*</span></label>
                                <select name="extra[Agama]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Pekerjaan di KTP <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Pekerjaan di KTP]" value="{{ old('extra.Pekerjaan di KTP') }}" required placeholder="Contoh: Wiraswasta"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                @elseif(str_contains($slugLower, 'pekerjaan'))
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                        <p class="text-xs font-bold text-village-primary uppercase tracking-wide">Data Surat Keterangan Pekerjaan</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tempat / Tgl Lahir <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Tempat/Tgl lahir]" value="{{ old('extra.Tempat/Tgl lahir') }}" required placeholder="Contoh: Medan, 30-08-1981"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="extra[Jenis Kelamin]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Agama <span class="text-red-500">*</span></label>
                                <select name="extra[Agama]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Pekerjaan di KTP <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Pekerjaan di KTP]" value="{{ old('extra.Pekerjaan di KTP') }}" required placeholder="Contoh: Karyawan Swasta"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Pekerjaan Sekarang <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Pekerjaan Sekarang]" value="{{ old('extra.Pekerjaan Sekarang') }}" required placeholder="Contoh: SOPIR / NELAYAN"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                @elseif(str_contains($slugLower, 'domisili'))
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                        <p class="text-xs font-bold text-village-primary uppercase tracking-wide">Data Surat Keterangan Domisili</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tempat / Tgl Lahir <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Tempat/Tgl.Lahir]" value="{{ old('extra.Tempat/Tgl.Lahir') }}" required placeholder="Contoh: Medan, 26-08-1971"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="extra[Jenis Kelamin]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Agama <span class="text-red-500">*</span></label>
                                <select name="extra[Agama]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Status Perkawinan <span class="text-red-500">*</span></label>
                                <select name="extra[Status Perkawinan]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Belum Kawin">Belum Kawin</option>
                                    <option value="Kawin">Kawin</option>
                                    <option value="Cerai Hidup">Cerai Hidup</option>
                                    <option value="Cerai Mati">Cerai Mati</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Pekerjaan <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Pekerjaan]" value="{{ old('extra.Pekerjaan') }}" required placeholder="Contoh: Perdagangan"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                @elseif(str_contains($slugLower, 'nikah') || str_contains($slugLower, 'n1'))
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                        <p class="text-xs font-bold text-village-primary uppercase tracking-wide">Data Khusus Pengantar Nikah (N1 - N4 KUA)</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tempat / Tanggal Lahir <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Tempat, Tgl Lahir]" value="{{ old('extra.Tempat, Tgl Lahir') }}" required placeholder="Contoh: Aceh Singkil, 10-04-1998"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Status Perkawinan <span class="text-red-500">*</span></label>
                                <select name="extra[Status Perkawinan]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Jejaka">Jejaka</option>
                                    <option value="Perawan">Perawan</option>
                                    <option value="Duda">Duda</option>
                                    <option value="Janda">Janda</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap Ayah <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Nama Ayah]" value="{{ old('extra.Nama Ayah') }}" required placeholder="Nama ayah kandung"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap Ibu <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Nama Ibu]" value="{{ old('extra.Nama Ibu') }}" required placeholder="Nama ibu kandung"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Calon Pasangan <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Nama Calon Pasangan]" value="{{ old('extra.Nama Calon Pasangan') }}" required placeholder="Nama lengkap calon suami/istri"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                @elseif(str_contains($slugLower, 'kematian') || str_contains($slugLower, 'waris'))
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                        <p class="text-xs font-bold text-village-primary uppercase tracking-wide">Data Khusus Keterangan Kematian / Ahli Waris</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Almarhum / Almarhumah <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Nama Almarhum]" value="{{ old('extra.Nama Almarhum') }}" required placeholder="Nama lengkap sesuai KTP/KK"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Meninggal Dunia <span class="text-red-500">*</span></label>
                                <input type="date" name="extra[Tanggal Meninggal]" value="{{ old('extra.Tanggal Meninggal') }}" required
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Hubungan Pemohon dengan Almarhum <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Hubungan Keluarga]" value="{{ old('extra.Hubungan Keluarga') }}" required placeholder="Contoh: Anak Kandung / Istri / Suami"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                @elseif(str_contains($slugLower, 'skck') || str_contains($slugLower, 'kepolisian'))
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                        <p class="text-xs font-bold text-village-primary uppercase tracking-wide">Data Khusus Pengantar SKCK (Standar Kepolisian)</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tempat / Tanggal Lahir <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Tempat, Tgl Lahir]" value="{{ old('extra.Tempat, Tgl Lahir') }}" required placeholder="Contoh: Aceh Singkil, 15 Agustus 1997"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="extra[Jenis Kelamin]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Agama <span class="text-red-500">*</span></label>
                                <select name="extra[Agama]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Status Perkawinan</label>
                                <select name="extra[Status Perkawinan]" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="Belum Kawin">Belum Kawin</option>
                                    <option value="Kawin">Kawin</option>
                                    <option value="Cerai Hidup">Cerai Hidup</option>
                                    <option value="Cerai Mati">Cerai Mati</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Pekerjaan <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Pekerjaan]" value="{{ old('extra.Pekerjaan') }}" required placeholder="Contoh: Karyawan Swasta / Pelajar"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Kewarganegaraan</label>
                                <input type="text" name="extra[Kewarganegaraan]" value="{{ old('extra.Kewarganegaraan', 'Indonesia') }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                @elseif(str_contains($slugLower, 'beda-nama') || str_contains($slugLower, 'beda nama'))
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                        <p class="text-xs font-bold text-village-primary uppercase tracking-wide">Data Khusus Keterangan Beda Nama / Identitas</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Tertulis (Salah) &amp; Dokumen <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Data Tertulis Salah]" value="{{ old('extra.Data Tertulis Salah') }}" required placeholder="Contoh: Budi S. (di Ijazah)"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Seharusnya (Benar) &amp; Dokumen <span class="text-red-500">*</span></label>
                                <input type="text" name="extra[Data Benar]" value="{{ old('extra.Data Benar') }}" required placeholder="Contoh: Budi Santoso (di KTP)"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 space-y-3">
                        <p class="text-xs font-bold text-village-primary uppercase tracking-wide">Data Identitas Tambahan</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nomor KK (16 Digit)</label>
                                <input type="text" name="nomor_kk" value="{{ old('nomor_kk') }}" maxlength="16" placeholder="16 digit Nomor KK"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Pekerjaan</label>
                                <input type="text" name="extra[Pekerjaan]" value="{{ old('extra.Pekerjaan') }}" placeholder="Contoh: Karyawan / Petani"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                @endif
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
                    <p class="text-xs text-gray-400 mt-1">PDF/JPG/PNG, maks. 10 MB per file (maks. 5 berkas)</p>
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
