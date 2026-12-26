@extends('layouts.app')

@section('head')
    <x-seo title="Layanan Penduduk Tidak Tetap" description="Layanan pelaporan diri, pendaftaran, dan penerbitan Surat Keterangan Penduduk Tidak Tetap / Pendatang di Desa Kampung Baru."/>
@endsection

@section('content')
{{-- Hero Header --}}
<section class="bg-village-primary text-white py-12 md:py-16">
    <div class="max-w-4xl mx-auto px-4">
        <nav class="text-sm text-village-light/70 mb-3 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('services.manual') }}" class="hover:text-white transition-colors">Layanan</a>
            <span>/</span>
            <span class="text-white font-medium">Penduduk Tidak Tetap</span>
        </nav>
        <h1 class="text-3xl md:text-4xl font-bold tracking-tight">Layanan Penduduk Tidak Tetap</h1>
        <p class="text-village-light/80 text-base md:text-lg mt-2 max-w-2xl">
            Fasilitas lapor diri resmi bagi warga pendatang, penyewa kontrakan/kos, pekerja musiman, atau pelajar yang berdomisili sementara di Desa Kampung Baru.
        </p>
    </div>
</section>

{{-- Content & Form --}}
<section class="max-w-4xl mx-auto px-4 py-12">
    {{-- Kotak Ketentuan & Hukum --}}
    <div class="bg-amber-50/80 border border-amber-200 rounded-2xl p-6 mb-8 text-amber-900 text-sm">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-amber-200/70 text-amber-800 flex items-center justify-center font-bold flex-shrink-0 mt-0.5">
                ⚖
            </div>
            <div>
                <h3 class="font-bold text-base text-amber-950 mb-1">Ketentuan Wajib Lapor Penduduk Tidak Tetap</h3>
                <p class="leading-relaxed text-amber-900/90">
                    Sesuai Peraturan Administrasi Kependudukan, setiap warga luar daerah yang bertempat tinggal di wilayah Desa Kampung Baru selama lebih dari 14 (empat belas) hari berturut-turut diwajibkan melapor kepada Ketua RT/RW setempat serta mendaftarkan diri ke Pemerintah Desa untuk mendapatkan Surat Bukti Lapor Penduduk Tidak Tetap.
                </p>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 rounded-2xl p-6 mb-8 text-green-900 shadow-sm">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-bold text-base text-green-950">{{ session('success') }}</p>
                <p class="text-xs text-green-700 mt-0.5">Petugas desa akan memverifikasi berkas Anda. Anda dapat mengecek status tiket pada menu Rekap Layanan.</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Form Lapor Diri --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6 pb-3 border-b border-gray-100 flex items-center gap-2">
            <span class="w-7 h-7 rounded-lg bg-village-primary/10 text-village-primary flex items-center justify-center text-sm font-bold">📝</span>
            Formulir Pendaftaran Penduduk Tidak Tetap
        </h2>

        <form method="POST" action="{{ route('services.penduduk-tidak-tetap.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap (Sesuai KTP) <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pemohon" value="{{ old('nama_pemohon') }}" required placeholder="cth: Budi Setiawan"
                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('nama_pemohon') border-red-400 @enderror">
                    @error('nama_pemohon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Induk Kependudukan (NIK) <span class="text-red-500">*</span></label>
                    <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" required placeholder="16 digit NIK KTP asal"
                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-village-primary focus:border-transparent @error('nik') border-red-400 @enderror">
                    @error('nik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nomor_kk" class="block text-sm font-medium text-gray-700 mb-1">Nomor Kartu Keluarga (KK)</label>
                    <input id="nomor_kk" type="text" name="nomor_kk" value="{{ old('nomor_kk') }}" maxlength="16" placeholder="16 digit No. KK (opsional)"
                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:ring-2 focus:ring-village-primary focus:border-transparent @error('nomor_kk') border-red-400 @enderror">
                    @error('nomor_kk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp / Telepon Aktif <span class="text-red-500">*</span></label>
                    <input type="tel" name="kontak" value="{{ old('kontak') }}" required placeholder="cth: 081234567890"
                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('kontak') border-red-400 @enderror">
                    @error('kontak') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan / Aktivitas <span class="text-red-500">*</span></label>
                    <input type="text" name="pekerjaan" value="{{ old('pekerjaan') }}" required placeholder="cth: Karyawan Swasta, Buruh Pabrik, Mahasiswa"
                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('pekerjaan') border-red-400 @enderror">
                    @error('pekerjaan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Asal Lengkap (Sesuai KTP) <span class="text-red-500">*</span></label>
                    <textarea name="alamat_asal" rows="2" required placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten/Kota, Provinsi asal"
                              class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('alamat_asal') border-red-400 @enderror">{{ old('alamat_asal') }}</textarea>
                    @error('alamat_asal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Domisili di Desa Kampung Baru <span class="text-red-500">*</span></label>
                    <textarea name="alamat_domisili" rows="2" required placeholder="Nama kontrakan/kos/rumah tinggal, RT/RW, Dusun di Desa Kampung Baru"
                              class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('alamat_domisili') border-red-400 @enderror">{{ old('alamat_domisili') }}</textarea>
                    @error('alamat_domisili') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mulai Tinggal Sejak <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', date('Y-m-d')) }}" required
                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('tanggal_mulai') border-red-400 @enderror">
                    @error('tanggal_mulai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="estimasi_tinggal" class="block text-sm font-medium text-gray-700 mb-1">Estimasi Lama Tinggal <span class="text-red-500">*</span></label>
                    <input id="estimasi_tinggal" type="text" name="estimasi_tinggal" value="{{ old('estimasi_tinggal', '6 Bulan') }}" required placeholder="cth: 3 Bulan, 1 Tahun, dsb."
                           class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('estimasi_tinggal') border-red-400 @enderror">
                    @error('estimasi_tinggal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tujuan / Keperluan Tinggal Sementara <span class="text-red-500">*</span></label>
                    <textarea name="keperluan" rows="2" required placeholder="Alasan tinggal di desa, misal bekerja di proyek X, magang, usaha dagang..."
                              class="w-full border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent @error('keperluan') border-red-400 @enderror">{{ old('keperluan') }}</textarea>
                    @error('keperluan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unggah Foto KTP Asal (Opsional)</label>
                    <input type="file" name="foto_ktp" accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full text-xs text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-village-primary/10 file:text-village-primary hover:file:bg-village-primary/20 cursor-pointer">
                    <p class="text-[11px] text-gray-400 mt-1">Maksimal 10 MB (Format: JPG, PNG, atau PDF). Disimpan secara privat dan aman.</p>
                    @error('foto_ktp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                <p class="text-xs text-gray-500">Dengan mengirim formulir, data Anda dijamin kerahasiaannya sesuai UU PDP.</p>
                <button type="submit"
                        class="px-6 py-3 bg-village-primary hover:bg-village-secondary text-white font-semibold rounded-xl text-sm transition-colors shadow-sm">
                    Kirim Laporan Diri
                </button>
            </div>
        </form>
    </div>
</section>
@endsection
