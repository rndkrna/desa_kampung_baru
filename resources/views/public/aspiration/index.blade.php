@extends('layouts.app')

@section('head')
    <x-seo title="Aspirasi & Pengaduan" description="Sampaikan aspirasi, saran, dan pengaduan Anda kepada Pemerintah Desa Kampung Baru."/>
@endsection

@section('content')
{{-- Hero --}}
<section class="bg-village-primary text-white py-14">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-3">Aspirasi & Pengaduan</h1>
        <p class="text-village-light/80 text-lg">Suarakan ide dan keluhan Anda demi kemajuan desa.</p>
    </div>
</section>

<section class="max-w-5xl mx-auto px-4 py-12 space-y-12">
    <div class="grid md:grid-cols-2 gap-10">
        {{-- Form Kirim Aspirasi --}}
        <div>
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <span class="w-8 h-8 bg-village-primary text-white rounded-full flex items-center justify-center text-sm font-bold">1</span>
                Kirim Aspirasi
            </h2>

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
                <ul class="text-sm text-red-700 space-y-1 list-disc list-inside">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('aspirations.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" placeholder="Boleh dikosongkan jika anonim"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div>
                    <label for="kontak" class="block text-sm font-medium text-gray-700 mb-1">Kontak (Email / No. WhatsApp)</label>
                    <input id="kontak" type="text" name="kontak" value="{{ old('kontak') }}" placeholder="cth: 0812xxxx atau email@contoh.id"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select id="kategori" name="kategori" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach(['Infrastruktur', 'Pelayanan', 'Kesehatan', 'Pendidikan', 'Ekonomi', 'Sosial', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                    <input id="judul" type="text" name="judul" value="{{ old('judul') }}" required minlength="10"
                           placeholder="Minimal 10 karakter"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div>
                    <label for="isi" class="block text-sm font-medium text-gray-700 mb-1">Isi Aspirasi <span class="text-red-500">*</span></label>
                    <textarea id="isi" name="isi" rows="5" required minlength="20"
                              placeholder="Jelaskan aspirasi atau pengaduan Anda secara jelas (minimal 20 karakter)..."
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('isi') }}</textarea>
                </div>
                <div>
                    <label for="lampiran" class="block text-sm font-medium text-gray-700 mb-1">Lampiran Foto / Dokumen (Opsional)</label>
                    <input id="lampiran" type="file" name="lampiran" accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-village-primary/10 file:text-village-primary hover:file:bg-village-primary/20 cursor-pointer">
                    <p class="text-xs text-gray-400 mt-1">Format JPG, PNG, atau PDF. Maksimal 10 MB.</p>
                </div>
                <div>
                    <label for="is_anonim" class="flex items-center gap-2 cursor-pointer">
                        <input id="is_anonim" type="checkbox" name="is_anonim" value="1"
                               {{ old('is_anonim') ? 'checked' : '' }}
                               class="w-4 h-4 text-village-primary rounded">
                        <span class="text-sm text-gray-600">Kirim sebagai anonim (identitas tidak ditampilkan ke publik)</span>
                    </label>
                </div>
                <button type="submit"
                        class="w-full bg-village-primary hover:bg-village-secondary text-white font-medium py-3 rounded-xl transition-colors">
                    Kirim Aspirasi
                </button>
            </form>
        </div>

        {{-- Cek Status --}}
        <div class="space-y-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <span class="w-8 h-8 bg-village-accent text-village-dark rounded-full flex items-center justify-center text-sm font-bold">2</span>
                    Cek Status Aspirasi
                </h2>

                <form method="GET" action="{{ route('aspirations.check') }}" class="space-y-4">
                    <div>
                        <label for="ref" class="block text-sm font-medium text-gray-700 mb-1">Nomor Referensi <span class="text-red-500">*</span></label>
                        <input id="ref" type="text" name="ref" value="{{ old('ref', request('ref')) }}" required
                               placeholder="cth: ASP-202612-ABCD"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono uppercase focus:ring-2 focus:ring-village-accent focus:border-transparent">
                    </div>
                    <button type="submit"
                            class="w-full bg-village-accent hover:brightness-105 text-village-dark font-semibold py-3 rounded-xl transition-all">
                        Cek Status
                    </button>
                </form>
            </div>

            <div class="bg-village-bg border border-village-border rounded-xl p-5 text-sm text-village-muted space-y-2">
                <h3 class="font-bold text-village-primary">Informasi Penanganan Aspirasi</h3>
                <p>Setiap aspirasi yang masuk akan memperoleh nomor referensi unik (contoh: <span class="font-mono text-village-dark">ASP-202612-XXXX</span>). Simpan nomor tersebut untuk memantau status tindak lanjut dari Pemerintah Desa.</p>
            </div>
        </div>
    </div>

    {{-- Tanggapan Terbaru Pemerintah Desa --}}
    @if(isset($recentResponses) && $recentResponses->count())
    <div class="border-t border-gray-200 pt-10">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Tindak Lanjut Aspirasi Terbaru</h2>
        <p class="text-sm text-gray-500 mb-6">Ringkasan aspirasi warga yang telah mendapat tanggapan resmi dari Pemerintah Desa.</p>
        <div class="grid md:grid-cols-2 gap-5">
            @foreach($recentResponses as $resp)
            <div class="bg-white border border-gray-200 rounded-2xl p-5 space-y-3 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-village-primary/10 text-village-primary">{{ $resp->kategori }}</span>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $resp->status_badge_color }}">{{ $resp->status_label }}</span>
                </div>
                <h3 class="font-semibold text-gray-900">{{ $resp->judul }}</h3>
                <p class="text-xs text-gray-400">Oleh {{ $resp->display_name }} &bull; {{ $resp->created_at->format('d M Y') }}</p>
                <div class="bg-village-bg rounded-xl p-3 text-sm text-gray-700 border border-village-border">
                    <p class="text-xs font-bold text-village-primary uppercase mb-1">Respon Desa</p>
                    <p>{{ $resp->respon_publik }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</section>
@endsection
