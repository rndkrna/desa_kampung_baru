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

<section class="max-w-4xl mx-auto px-4 py-12">
    <div class="grid md:grid-cols-2 gap-10">
        {{-- Form Kirim Aspirasi --}}
        <div>
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <span class="w-8 h-8 bg-village-primary text-white rounded-full flex items-center justify-center text-sm font-bold">1</span>
                Kirim Aspirasi
            </h2>

            @if(session('aspiration_success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-5 mb-6">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-green-800">Aspirasi berhasil terkirim!</p>
                        <p class="text-sm text-green-700 mt-1">No. Referensi: <strong class="font-mono">{{ session('aspiration_ref') }}</strong></p>
                        <p class="text-xs text-green-600 mt-1">Simpan nomor referensi untuk mengecek status aspirasi Anda.</p>
                    </div>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
                <ul class="text-sm text-red-700 space-y-1 list-disc list-inside">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('aspirations.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pengirim" value="{{ old('nama_pengirim') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                        <input type="text" name="telepon" value="{{ old('telepon') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="kategori"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach(['Infrastruktur', 'Layanan Administrasi', 'Kebersihan', 'Keamanan', 'Sosial', 'Pendidikan', 'Kesehatan', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Isi Aspirasi <span class="text-red-500">*</span></label>
                    <textarea name="isi" rows="5" required
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent">{{ old('isi') }}</textarea>
                </div>
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_anonymous" value="1"
                               {{ old('is_anonymous') ? 'checked' : '' }}
                               class="w-4 h-4 text-village-primary rounded">
                        <span class="text-sm text-gray-600">Kirim sebagai anonim</span>
                    </label>
                </div>
                <button type="submit"
                        class="w-full bg-village-primary hover:bg-village-secondary text-white font-medium py-3 rounded-xl transition-colors">
                    Kirim Aspirasi
                </button>
            </form>
        </div>

        {{-- Cek Status --}}
        <div>
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <span class="w-8 h-8 bg-village-accent text-white rounded-full flex items-center justify-center text-sm font-bold">2</span>
                Cek Status Aspirasi
            </h2>

            <form method="GET" action="{{ route('aspirations.check') }}" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Referensi</label>
                    <input type="text" name="nomor_referensi" value="{{ old('nomor_referensi', request('nomor_referensi')) }}"
                           placeholder="cth: ASP-202411-0001"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-village-accent focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pengirim</label>
                    <input type="text" name="nama_pengirim" value="{{ old('nama_pengirim', request('nama_pengirim')) }}"
                           placeholder="Sesuai nama saat mengirim"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-accent focus:border-transparent">
                </div>
                <button type="submit"
                        class="w-full bg-village-accent hover:opacity-90 text-white font-medium py-3 rounded-xl transition-opacity">
                    Cek Status
                </button>
            </form>

            @if(isset($foundAspiration))
            @php
                $statusColors = ['menunggu'=>'yellow','diproses'=>'blue','selesai'=>'green','ditolak'=>'red'];
                $c = $statusColors[$foundAspiration->status] ?? 'gray';
                $statusLabels = ['menunggu'=>'Menunggu','diproses'=>'Sedang Diproses','selesai'=>'Selesai','ditolak'=>'Ditolak'];
            @endphp
            <div class="mt-6 border-2 border-village-accent/30 rounded-xl p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-sm text-gray-500">{{ $foundAspiration->nomor_referensi }}</span>
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-{{ $c }}-100 text-{{ $c }}-700">
                        {{ $statusLabels[$foundAspiration->status] ?? $foundAspiration->status }}
                    </span>
                </div>
                <h3 class="font-semibold text-gray-900">{{ $foundAspiration->judul }}</h3>
                <p class="text-sm text-gray-600">Dikirim: {{ $foundAspiration->created_at->format('d F Y') }}</p>
                @if($foundAspiration->balasan)
                <div class="bg-village-primary/5 border border-village-primary/20 rounded-lg p-3 mt-2">
                    <p class="text-xs font-semibold text-village-primary uppercase tracking-wide mb-1">Tanggapan Desa</p>
                    <p class="text-sm text-gray-700">{{ $foundAspiration->balasan }}</p>
                </div>
                @else
                <p class="text-xs text-gray-400 italic">Belum ada tanggapan dari pemerintah desa.</p>
                @endif
            </div>
            @elseif(request()->has('nomor_referensi') && !isset($foundAspiration))
            <div class="mt-6 bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                Data aspirasi tidak ditemukan. Pastikan nomor referensi dan nama sesuai.
            </div>
            @endif

            {{-- Info box --}}
            <div class="mt-8 bg-village-primary/5 rounded-xl p-5 space-y-3">
                <h3 class="font-semibold text-village-primary">Informasi Penting</h3>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li class="flex gap-2"><span class="text-village-accent">•</span> Aspirasi akan diproses dalam 3–7 hari kerja</li>
                    <li class="flex gap-2"><span class="text-village-accent">•</span> Simpan nomor referensi untuk memantau status</li>
                    <li class="flex gap-2"><span class="text-village-accent">•</span> Aspirasi anonim tetap dapat dicek menggunakan nomor referensi</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
