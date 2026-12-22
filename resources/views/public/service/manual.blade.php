@extends('layouts.app')

@section('head')
    <x-seo title="Layanan Manual Administrasi Kependudukan — Aceh Singkil"
           description="Standar dan panduan lengkap persyaratan, tata cara, dan prosedur pelayanan administrasi kependudukan manual Disdukcapil Kabupaten Aceh Singkil dan Kantor Desa Kampung Baru."/>
@endsection

@section('content')
{{-- Hero Header --}}
<section class="bg-village-primary text-white py-12 md:py-16 print:hidden">
    <div class="max-w-6xl mx-auto px-4">
        <nav class="text-sm text-village-light/70 mb-3 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ url('/layanan') }}" class="hover:text-white transition-colors">Layanan</a>
            <span>/</span>
            <span class="text-white font-medium">Layanan Manual</span>
        </nav>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-village-accent/20 text-village-accent mb-2">
                    Standar Pelayanan Publik Kabupaten Aceh Singkil
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Layanan Administrasi Kependudukan</h1>
                <p class="text-village-light/80 text-base md:text-lg mt-2 max-w-2xl leading-relaxed">
                    Panduan resmi persyaratan dokumen, alur pengurusan, dan tata cara penerbitan dokumen kependudukan & pencatatan sipil bagi masyarakat Desa Kampung Baru, Kecamatan Singkil Utara, Kabupaten Aceh Singkil.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button onclick="window.print()" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors border border-white/20 shadow-sm">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Panduan</span>
                </button>
                <a href="#daftar-layanan" class="inline-flex items-center gap-2 bg-village-accent hover:opacity-95 text-village-dark px-4 py-2.5 rounded-xl text-sm font-bold transition-all shadow-sm">
                    <i data-lucide="arrow-down" class="w-4 h-4"></i>
                    <span>Daftar Persyaratan</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Content Body --}}
<section class="max-w-6xl mx-auto px-4 py-10 md:py-14 space-y-10">

    {{-- Maklumat Pelayanan & Bebas Biaya --}}
    <div class="bg-emerald-50 border-2 border-emerald-200 rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-sm">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-2xl flex-shrink-0 shadow-sm">
                ✓
            </div>
            <div>
                <h2 class="text-lg font-bold text-emerald-950">MAKLUMAT PELAYANAN BEBAS BIAYA (GRATIS)</h2>
                <p class="text-sm text-emerald-800 mt-1 leading-relaxed">
                    Berdasarkan <strong>Undang-Undang No. 24 Tahun 2013</strong> dan Peraturan Pemerintah Kabupaten Aceh Singkil, <strong>seluruh pengurusan dokumen administrasi kependudukan (KTP-el, KK, Akta Lahir, Akta Kematian, KIA, dan Surat Pindah) TIDAK DIPUNGUT BIAYA (RP 0 / GRATIS)</strong>. Laporkan jika ada oknum yang meminta pungutan liar.
                </p>
            </div>
        </div>
        <div class="flex-shrink-0 flex items-center gap-2 bg-white px-4 py-2.5 rounded-xl border border-emerald-300 text-emerald-800 text-xs font-bold uppercase tracking-wider">
            <span>Rp 0,- / Gratis</span>
        </div>
    </div>

    {{-- Katalog Layanan Desa dari Database --}}
    @if(isset($services) && $services->count())
    <div class="bg-white rounded-2xl border border-gray-200 p-5 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5 pb-4 border-b border-gray-100">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-gray-900">Daftar Layanan Administrasi Desa</h2>
                <p class="text-xs text-gray-500 mt-1">Klik salah satu layanan untuk melihat persyaratan lengkap atau mengajukan secara online.</p>
            </div>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
            @foreach($services as $srv)
            <a href="{{ route('services.show', $srv->slug) }}"
               class="group p-3.5 sm:p-4 rounded-xl border border-gray-200 hover:border-village-primary hover:shadow-sm transition-all flex flex-col justify-between gap-2.5 sm:gap-3">
                <div>
                    <div class="flex items-center justify-between gap-1.5 mb-2 flex-wrap">
                        <span class="text-[10px] sm:text-xs font-semibold px-2 sm:px-2.5 py-0.5 rounded-full {{ $srv->is_online ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                            {{ $srv->is_online ? 'Tersedia Online' : 'Tatap Muka' }}
                        </span>
                        <span class="text-[10px] sm:text-[11px] text-gray-500">{{ $srv->biaya ?? 'Gratis' }}</span>
                    </div>
                    <h3 class="font-bold text-xs sm:text-sm text-gray-900 group-hover:text-village-primary transition-colors leading-snug">{{ $srv->nama_layanan }}</h3>
                    @if($srv->deskripsi)
                    <p class="text-[11px] sm:text-xs text-gray-500 mt-1 line-clamp-2">{{ $srv->deskripsi }}</p>
                    @endif
                </div>
                <span class="text-[11px] sm:text-xs font-semibold text-village-primary flex items-center gap-1">
                    Lihat Persyaratan &rarr;
                </span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Info Pusat Layanan Adminduk Aceh Singkil --}}
    <div class="bg-gradient-to-r from-gray-50 to-emerald-50/40 rounded-2xl border border-gray-200 p-6 sm:p-7 shadow-sm">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-village-primary text-white uppercase tracking-wider">Pusat Layanan Resmi</span>
                    <span class="text-xs text-gray-500 font-medium">Kabupaten Aceh Singkil</span>
                </div>
                <h3 class="text-base sm:text-lg font-bold text-gray-900">Dinas Kependudukan dan Pencatatan Sipil (Disdukcapil) Kab. Aceh Singkil</h3>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed max-w-3xl">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 inline text-village-primary mr-1"></i>
                    <strong>Alamat Kantor:</strong> Jl. Syech Hamzah Fansury No. 1 / 5, Kampung Pulo Sarok, Kecamatan Singkil, Kabupaten Aceh Singkil, Aceh 23785.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row lg:flex-col gap-2 shrink-0 text-xs">
                <div class="bg-white px-3.5 py-2 rounded-xl border border-gray-200 text-gray-700">
                    <span class="font-bold text-village-primary block">Senin – Kamis:</span>
                    <span>08.00 – 16.30 WIB (Istirahat 12.30 – 13.30)</span>
                </div>
                <div class="bg-white px-3.5 py-2 rounded-xl border border-gray-200 text-gray-700">
                    <span class="font-bold text-village-primary block">Jumat:</span>
                    <span>08.00 – 16.00 WIB (Istirahat 12.00 – 14.00)</span>
                </div>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-200/80 grid grid-cols-1 md:grid-cols-3 gap-3 text-xs text-gray-600">
            <div class="flex items-center gap-2">
                <i data-lucide="building-2" class="w-4 h-4 text-village-primary shrink-0"></i>
                <span><strong>Kantor Camat Singkil Utara:</strong> Layanan Perekaman KTP-el & Verifikasi</span>
            </div>
            <div class="flex items-center gap-2">
                <i data-lucide="home" class="w-4 h-4 text-village-primary shrink-0"></i>
                <span><strong>Kantor Desa Kampung Baru:</strong> Pengantar, Domisili, SKU & Rekomendasi</span>
            </div>
            <div class="flex items-center gap-2">
                <i data-lucide="smartphone" class="w-4 h-4 text-village-primary shrink-0"></i>
                <span><strong>IKD Digital:</strong> Aktivasi KTP Digital di loket Disdukcapil / Kecamatan</span>
            </div>
        </div>
    </div>

    {{-- Pengantar Administrasi Kependudukan --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm">
        <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-lg bg-village-primary/10 text-village-primary flex items-center justify-center text-sm font-bold">A</span>
            JENIS-JENIS LAYANAN ADMINISTRASI KEPENDUDUKAN
        </h2>
        <p class="text-sm text-gray-700 leading-relaxed">
            <strong>Administrasi Kependudukan</strong> adalah rangkaian kegiatan penataan dan penertiban dalam penerbitan dokumen dan Data Kependudukan melalui Pendaftaran Penduduk, Pencatatan Sipil, pengelolaan informasi Administrasi Kependudukan serta pendayagunaan hasilnya untuk pelayanan publik dan pembangunan sektor lain di wilayah <strong>Kabupaten Aceh Singkil</strong>.
        </p>
        <p class="text-sm text-gray-700 mt-3 leading-relaxed">
            Masyarakat Desa Kampung Baru dapat mengurus dokumen secara langsung melalui <strong>Loket Pelayanan Kantor Desa Kampung Baru</strong> (untuk surat pengantar/keterangan gampong) atau langsung ke <strong>Dinas Kependudukan dan Pencatatan Sipil (Disdukcapil) Kabupaten Aceh Singkil</strong> / Kantor Camat Singkil Utara. Adapun rincian persyaratan untuk masing-masing layanan adalah sebagai berikut:
        </p>
    </div>

    {{-- Quick Jump Navigation --}}
    <div id="daftar-layanan" class="bg-gray-50 border border-gray-200 rounded-2xl p-6 print:hidden">
        <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Daftar Menu Layanan Cepat:</h3>
        <div class="flex flex-wrap gap-2 text-xs">
            <a href="#layanan-1" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:border-village-primary hover:text-village-primary font-medium transition-colors">1. Kartu Identitas Anak (KIA)</a>
            <a href="#layanan-2" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:border-village-primary hover:text-village-primary font-medium transition-colors">2. Akta Kematian</a>
            <a href="#layanan-3" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:border-village-primary hover:text-village-primary font-medium transition-colors">3. Akta Kelahiran</a>
            <a href="#layanan-4" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:border-village-primary hover:text-village-primary font-medium transition-colors">4. Pencatatan Perkawinan</a>
            <a href="#layanan-5" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:border-village-primary hover:text-village-primary font-medium transition-colors">5. Akta Perceraian</a>
            <a href="#layanan-6" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:border-village-primary hover:text-village-primary font-medium transition-colors">6. Kartu Keluarga (KK)</a>
            <a href="#layanan-7" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:border-village-primary hover:text-village-primary font-medium transition-colors">7. KTP-el</a>
            <a href="#layanan-8" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:border-village-primary hover:text-village-primary font-medium transition-colors">8. SKTT Orang Asing</a>
            <a href="#layanan-9" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:border-village-primary hover:text-village-primary font-medium transition-colors">9. Pindah WNI (SKPWNI)</a>
            <a href="#layanan-10" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:border-village-primary hover:text-village-primary font-medium transition-colors">10. Kutipan Kedua Akta</a>
            <a href="#layanan-11" class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-village-primary hover:bg-village-primary hover:text-white font-bold transition-colors">11. Surat Keterangan Desa</a>
        </div>
    </div>

    {{-- Detail 11 Layanan Manual --}}
    <div class="space-y-8">

        {{-- 1. LAYANAN KARTU IDENTITAS ANAK (KIA) --}}
        <div id="layanan-1" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-gradient-to-r from-village-primary to-village-secondary text-white p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg font-bold">1</span>
                    <h3 class="text-lg sm:text-xl font-bold">LAYANAN KARTU IDENTITAS ANAK (KIA)</h3>
                </div>
                <span class="text-xs bg-village-accent text-village-dark font-bold px-3 py-1 rounded-full uppercase">Gratis</span>
            </div>
            <div class="p-6 sm:p-8 space-y-4 text-sm text-gray-700">
                <p class="leading-relaxed">
                    <strong>Kartu Identitas Anak (KIA)</strong> adalah identitas resmi anak sebagai bukti diri bagi anak yang berusia kurang dari 17 tahun dan belum menikah yang diterbitkan oleh Dinas Kependudukan dan Pencatatan Sipil Kabupaten Aceh Singkil (berdasarkan <em>Permendagri No. 2 Tahun 2016</em>). KIA berfungsi untuk perlindungan hak konstitusional anak, pelayanan kesehatan, pendidikan, imigrasi, dan transaksi perbankan.
                </p>

                <div class="bg-gray-50 rounded-xl p-5 border border-gray-200 space-y-2">
                    <h4 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                        <i data-lucide="file-check" class="w-4 h-4 text-village-primary"></i>
                        Persyaratan Berkas:
                    </h4>
                    <ol class="list-decimal list-inside space-y-1.5 text-gray-700 ml-1">
                        <li>Kartu Keluarga (KK) orang tua (terdaftar di Kabupaten Aceh Singkil).</li>
                        <li>Fotokopi Kutipan Akta Kelahiran anak (menunjukkan dokumen asli).</li>
                        <li>Fotokopi Buku Nikah / Akta Perkawinan orang tua.</li>
                        <li>Fotokopi KTP-el kedua orang tua / wali yang masih berlaku.</li>
                        <li>Pas foto anak berwarna ukuran 2x3 atau 4x6 sebanyak 2 lembar (khusus untuk anak usia <strong>5 tahun sampai dengan 17 tahun kurang 1 hari</strong>).</li>
                        <li><span class="text-gray-500 italic">Catatan foto:</span> Bagi anak usia 0 sampai dengan di bawah 5 tahun, <strong>tidak perlu melampirkan pas foto</strong> (langsung dicetak tanpa foto).</li>
                    </ol>
                </div>

                <div class="text-xs text-gray-600 bg-village-primary/5 p-4 rounded-xl border border-village-primary/10">
                    <strong>Alur Pelayanan:</strong> Pemohon menyerahkan berkas ke loket Disdukcapil Aceh Singkil atau melalui layanan jemput bola di Kantor Desa Kampung Baru. Setelah berkas diverifikasi dan tervalidasi di database SIAK, blangko KIA langsung dicetak pada hari yang sama.
                </div>
            </div>
        </div>

        {{-- 2. LAYANAN AKTA KEMATIAN --}}
        <div id="layanan-2" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-gradient-to-r from-village-primary to-village-secondary text-white p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg font-bold">2</span>
                    <h3 class="text-lg sm:text-xl font-bold">LAYANAN AKTA KEMATIAN</h3>
                </div>
                <span class="text-xs bg-village-accent text-village-dark font-bold px-3 py-1 rounded-full uppercase">Gratis</span>
            </div>
            <div class="p-6 sm:p-8 space-y-4 text-sm text-gray-700">
                <p class="leading-relaxed">
                    Setiap peristiwa kematian wajib dilaporkan oleh pihak keluarga/ahli waris melalui Pemerintah Desa/Gampong Kampung Baru kepada instansi pelaksana Disdukcapil Kabupaten Aceh Singkil selambat-lambatnya 30 (tiga puluh) hari sejak tanggal kematian untuk diterbitkan <strong>Kutipan Akta Kematian</strong> serta pembaruan Kartu Keluarga bagi keluarga yang ditinggalkan.
                </p>

                <div class="bg-gray-50 rounded-xl p-5 border border-gray-200 space-y-2">
                    <h4 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                        <i data-lucide="file-check" class="w-4 h-4 text-village-primary"></i>
                        Persyaratan Berkas:
                    </h4>
                    <ol class="list-decimal list-inside space-y-1.5 text-gray-700 ml-1">
                        <li>Kartu Keluarga (KK) asli yang memuat data almarhum/almarhumah.</li>
                        <li>KTP-el asli almarhum/almarhumah (akan ditarik untuk dinonaktifkan).</li>
                        <li>Fotokopi KTP-el Pelapor (ahli waris/keluarga).</li>
                        <li>Fotokopi KTP-el 2 (dua) orang saksi (kerabat/tetangga).</li>
                        <li>Surat Keterangan Kematian dari Dokter / Rumah Sakit / Puskesmas Singkil Utara, ATAU Surat Keterangan Kematian resmi dari Kepala Desa Kampung Baru (jika meninggal di rumah).</li>
                        <li>Formulir Permohonan Pencatatan Kematian (F-2.01) yang telah diisi lengkap.</li>
                    </ol>
                </div>

                <div class="text-xs text-gray-600 bg-village-primary/5 p-4 rounded-xl border border-village-primary/10">
                    <strong>Tata Cara & Paket 3-in-1:</strong> Setelah berkas dinyatakan lengkap, Disdukcapil Aceh Singkil akan menerbitkan paket layanan terpadu: (1) Akta Kematian, (2) Kartu Keluarga (KK) baru bagi keluarga yang ditinggalkan, dan (3) KTP-el baru dengan perubahan status bagi suami/istri yang ditinggalkan.
                </div>
            </div>
        </div>

        {{-- 3. LAYANAN AKTA KELAHIRAN --}}
        <div id="layanan-3" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-gradient-to-r from-village-primary to-village-secondary text-white p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg font-bold">3</span>
                    <h3 class="text-lg sm:text-xl font-bold">LAYANAN AKTA KELAHIRAN</h3>
                </div>
                <span class="text-xs bg-village-accent text-village-dark font-bold px-3 py-1 rounded-full uppercase">Gratis</span>
            </div>
            <div class="p-6 sm:p-8 space-y-4 text-sm text-gray-700">
                <p class="leading-relaxed">
                    <strong>Akta Kelahiran</strong> adalah bukti otentik identitas diri dan pengakuan hukum negara terhadap kelahiran anak. Pencatatan kelahiran wajib dilaporkan paling lambat 60 (enam puluh) hari sejak tanggal kelahiran anak untuk menjamin hak identitas, pendidikan, dan kesehatan anak.
                </p>

                <div class="bg-gray-50 rounded-xl p-5 border border-gray-200 space-y-2">
                    <h4 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                        <i data-lucide="file-check" class="w-4 h-4 text-village-primary"></i>
                        Persyaratan Berkas:
                    </h4>
                    <ol class="list-decimal list-inside space-y-1.5 text-gray-700 ml-1">
                        <li>Surat Keterangan Lahir asli dari Dokter / Bidan / Puskesmas / Rumah Sakit / Penolong Kelahiran (atau SPTJM Kebenaran Data Kelahiran jika tidak memiliki surat dokter).</li>
                        <li>Fotokopi Buku Nikah / Kutipan Akta Perkawinan orang tua yang telah dilegalisir (atau SPTJM Kebenaran Suami Istri jika buku nikah hilang/rusak).</li>
                        <li>Kartu Keluarga (KK) asli orang tua (di mana anak akan dicantumkan).</li>
                        <li>Fotokopi KTP-el kedua orang tua.</li>
                        <li>Fotokopi KTP-el 2 (dua) orang saksi pencatatan kelahiran.</li>
                        <li>Formulir Permohonan Akta Kelahiran (F-2.01).</li>
                    </ol>
                </div>

                <div class="text-xs text-gray-600 bg-village-primary/5 p-4 rounded-xl border border-village-primary/10">
                    <strong>Catatan:</strong> Anak otomatis ditambahkan ke dalam Kartu Keluarga (KK) keluarga dan sekaligus diterbitkan Kartu Identitas Anak (KIA) tanpa dipungut biaya tambahan.
                </div>
            </div>
        </div>

        {{-- 4. LAYANAN PENCATATAN PERKAWINAN --}}
        <div id="layanan-4" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-gradient-to-r from-village-primary to-village-secondary text-white p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg font-bold">4</span>
                    <h3 class="text-lg sm:text-xl font-bold">LAYANAN PENCATATAN PERKAWINAN</h3>
                </div>
                <span class="text-xs bg-village-accent text-village-dark font-bold px-3 py-1 rounded-full uppercase">Gratis</span>
            </div>
            <div class="p-6 sm:p-8 space-y-4 text-sm text-gray-700">
                <p class="leading-relaxed">
                    Sesuai <em>Undang-Undang No. 1 Tahun 1974</em> jo <em>UU No. 16 Tahun 2019</em>, pencatatan perkawinan bagi warga beragama Islam dilakukan di Kantor Urusan Agama (KUA) Kecamatan Singkil Utara. Sedangkan pencatatan perkawinan bagi warga <strong>Non-Muslim (Kristen Protestan, Katolik, Hindu, Buddha, Khonghucu)</strong> dicatatkan pada Dinas Kependudukan dan Pencatatan Sipil Kabupaten Aceh Singkil.
                </p>

                <div class="bg-gray-50 rounded-xl p-5 border border-gray-200 space-y-2">
                    <h4 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                        <i data-lucide="file-check" class="w-4 h-4 text-village-primary"></i>
                        Persyaratan Berkas (Pencatatan Sipil Non-Muslim di Disdukcapil):
                    </h4>
                    <ol class="list-decimal list-inside space-y-1.5 text-gray-700 ml-1">
                        <li>Surat Keterangan Telah Terjadinya Perkawinan dari Pemuka Agama / Pendeta / Gereja / Lembaga Keagamaan resmi.</li>
                        <li>Surat Pengantar Perkawinan dari Kantor Desa Kampung Baru (Model N1-N4).</li>
                        <li>Fotokopi Kutipan Akta Kelahiran kedua mempelai.</li>
                        <li>Fotokopi KTP-el dan Kartu Keluarga kedua mempelai.</li>
                        <li>Fotokopi KTP-el 2 (dua) orang saksi pernikahan.</li>
                        <li>Pas foto berdampingan ukuran 4x6 berwarna latar belakang merah/biru sebanyak 4 lembar.</li>
                        <li>Surat Keterangan Kematian suami/istri terdahulu (bagi janda/duda cerai mati) atau Akta Perceraian (bagi cerai hidup).</li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- 5. LAYANAN AKTA PERCERAIAN --}}
        <div id="layanan-5" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-gradient-to-r from-village-primary to-village-secondary text-white p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg font-bold">5</span>
                    <h3 class="text-lg sm:text-xl font-bold">LAYANAN AKTA PERCERAIAN</h3>
                </div>
                <span class="text-xs bg-village-accent text-village-dark font-bold px-3 py-1 rounded-full uppercase">Gratis</span>
            </div>
            <div class="p-6 sm:p-8 space-y-4 text-sm text-gray-700">
                <p class="leading-relaxed">
                    <strong>Akta Perceraian</strong> adalah bukti autentik mengenai putusnya ikatan perkawinan. Bagi warga Muslim, perceraian diputus oleh <strong>Mahkamah Syar'iyah Singkil</strong> dan diterbitkan Akta Cerai dari Mahkamah Syar'iyah. Sedangkan bagi warga Non-Muslim yang perkawinannya dicatat di Disdukcapil, perceraian diputus oleh <strong>Pengadilan Negeri Singkil</strong> yang berkekuatan hukum tetap (inkracht), kemudian dicatatkan di Disdukcapil untuk diterbitkan Kutipan Akta Perceraian.
                </p>

                <div class="bg-gray-50 rounded-xl p-5 border border-gray-200 space-y-2">
                    <h4 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                        <i data-lucide="file-check" class="w-4 h-4 text-village-primary"></i>
                        Persyaratan Berkas (Disdukcapil Aceh Singkil):
                    </h4>
                    <ol class="list-decimal list-inside space-y-1.5 text-gray-700 ml-1">
                        <li>Salinan Putusan Pengadilan Negeri Singkil / Mahkamah Syar'iyah yang telah berkekuatan hukum tetap (BHT / Inkracht).</li>
                        <li>Kutipan Akta Perkawinan asli kedua pihak (ditarik).</li>
                        <li>Kartu Keluarga (KK) asli dan KTP-el kedua belah pihak.</li>
                        <li>Formulir Pelaporan Perceraian dari Disdukcapil.</li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- 6. LAYANAN KARTU KELUARGA (KK) --}}
        <div id="layanan-6" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-gradient-to-r from-village-primary to-village-secondary text-white p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg font-bold">6</span>
                    <h3 class="text-lg sm:text-xl font-bold">LAYANAN KARTU KELUARGA (KK)</h3>
                </div>
                <span class="text-xs bg-village-accent text-village-dark font-bold px-3 py-1 rounded-full uppercase">Gratis</span>
            </div>
            <div class="p-6 sm:p-8 space-y-5 text-sm text-gray-700">
                <p class="leading-relaxed">
                    <strong>Kartu Keluarga (KK)</strong> adalah kartu identitas keluarga yang memuat data susunan, hubungan, dan jumlah anggota keluarga berformat standar barcode Tanda Tangan Elektronik (TTE). KK wajib dimiliki oleh setiap kepala keluarga yang berdomisili di Desa Kampung Baru.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Sub A: Penambahan Anak --}}
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2">
                        <h4 class="font-bold text-village-primary text-sm">a. Penambahan Anggota (Anak Lahir):</h4>
                        <ul class="list-disc list-inside space-y-1 text-xs text-gray-700">
                            <li>Kartu Keluarga (KK) asli lama.</li>
                            <li>Surat Keterangan Lahir dari Bidan/RS/Puskesmas.</li>
                            <li>Fotokopi Buku Nikah / Akta Perkawinan orang tua.</li>
                            <li>KTP-el kedua orang tua.</li>
                        </ul>
                    </div>

                    {{-- Sub B: Perubahan Data --}}
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2">
                        <h4 class="font-bold text-village-primary text-sm">b. Perubahan Elemen Data (Pendidikan, Pekerjaan, Golongan Darah):</h4>
                        <ul class="list-disc list-inside space-y-1 text-xs text-gray-700">
                            <li>Kartu Keluarga (KK) asli.</li>
                            <li>Dokumen pendukung perubahan (Ijazah terakhir, SK Pekerjaan, surat ket. golongan darah).</li>
                            <li>Formulir F-1.02 Perubahan Biodata.</li>
                        </ul>
                    </div>

                    {{-- Sub C: Hilang / Rusak --}}
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2">
                        <h4 class="font-bold text-village-primary text-sm">c. Kartu Keluarga Hilang atau Rusak:</h4>
                        <ul class="list-disc list-inside space-y-1 text-xs text-gray-700">
                            <li>Surat Tanda Lapor Kehilangan dari Polsek Singkil Utara / Polres Aceh Singkil (jika hilang).</li>
                            <li>Fisik Kartu Keluarga yang rusak (jika rusak).</li>
                            <li>Fotokopi KTP-el Kepala Keluarga.</li>
                        </ul>
                    </div>

                    {{-- Sub D: Pisah KK --}}
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-2">
                        <h4 class="font-bold text-village-primary text-sm">d. Pisah KK (Menikah / Mandiri):</h4>
                        <ul class="list-disc list-inside space-y-1 text-xs text-gray-700">
                            <li>Kartu Keluarga asli kedua belah pihak.</li>
                            <li>Buku Nikah / Akta Perkawinan (bagi pasangan baru).</li>
                            <li>KTP-el pemohon dan pasangan.</li>
                            <li>Minimal berusia 17 tahun atau sudah menikah.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- 7. KTP-EL --}}
        <div id="layanan-7" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-gradient-to-r from-village-primary to-village-secondary text-white p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg font-bold">7</span>
                    <h3 class="text-lg sm:text-xl font-bold">PEREKAMAN, PENERBITAN, & PERUBAHAN ELEMEN KTP-EL</h3>
                </div>
                <span class="text-xs bg-village-accent text-village-dark font-bold px-3 py-1 rounded-full uppercase">Gratis</span>
            </div>
            <div class="p-6 sm:p-8 space-y-4 text-sm text-gray-700">
                <p class="leading-relaxed">
                    <strong>Kartu Tanda Penduduk Elektronik (KTP-el)</strong> wajib dimiliki oleh setiap Warga Negara Indonesia yang telah berusia 17 tahun atau telah/pernah menikah. KTP-el berlaku seumur hidup selama tidak ada perubahan elemen data identitas.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-1.5">
                        <h4 class="font-bold text-gray-900 text-xs uppercase tracking-wide">Perekaman Baru (Usia 17 Thn):</h4>
                        <ul class="list-disc list-inside text-xs text-gray-600 space-y-1">
                            <li>Telah berusia 17 tahun.</li>
                            <li>Fotokopi Kartu Keluarga (KK).</li>
                            <li>Hadir langsung di Kantor Camat Singkil Utara atau Disdukcapil Aceh Singkil untuk rekam biometrik (iris mata, sidik jari, foto, tanda tangan).</li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-1.5">
                        <h4 class="font-bold text-gray-900 text-xs uppercase tracking-wide">KTP-el Hilang / Rusak:</h4>
                        <ul class="list-disc list-inside text-xs text-gray-600 space-y-1">
                            <li>Surat Laporan Kehilangan dari Kepolisian (jika hilang).</li>
                            <li>Fisik KTP-el lama (jika rusak atau patah).</li>
                            <li>Fotokopi Kartu Keluarga (KK).</li>
                            <li>Tidak perlu rekam ulang (langsung cetak jika blangko tersedia).</li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 space-y-1.5">
                        <h4 class="font-bold text-gray-900 text-xs uppercase tracking-wide">Perubahan Data:</h4>
                        <ul class="list-disc list-inside text-xs text-gray-600 space-y-1">
                            <li>KTP-el lama asli.</li>
                            <li>KK baru yang telah diperbarui datanya.</li>
                            <li>Bukti pendukung (Akta Nikah, Ijazah, Penetapan Pengadilan).</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- 8. SKTT ORANG ASING --}}
        <div id="layanan-8" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-gradient-to-r from-village-primary to-village-secondary text-white p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg font-bold">8</span>
                    <h3 class="text-lg sm:text-xl font-bold">SURAT KETERANGAN TEMPAT TINGGAL (SKTT) ORANG ASING</h3>
                </div>
                <span class="text-xs bg-village-accent text-village-dark font-bold px-3 py-1 rounded-full uppercase">Gratis</span>
            </div>
            <div class="p-6 sm:p-8 space-y-4 text-sm text-gray-700">
                <p class="leading-relaxed">
                    Bagi Warga Negara Asing (WNA) pemegang Izin Tinggal Terbatas (ITAS) yang berdomisili atau bekerja di kawasan Desa Kampung Baru / Kabupaten Aceh Singkil, penjamin dan WNA yang bersangkutan wajib mengurus <strong>Surat Keterangan Tempat Tinggal (SKTT)</strong> di Disdukcapil Aceh Singkil.
                </p>

                <div class="bg-gray-50 rounded-xl p-5 border border-gray-200 space-y-2">
                    <h4 class="font-bold text-gray-900 text-sm">Persyaratan Berkas:</h4>
                    <ol class="list-decimal list-inside space-y-1.5 text-gray-700 ml-1">
                        <li>Fotokopi Paspor WNA yang masih berlaku.</li>
                        <li>Fotokopi Izin Tinggal Terbatas (ITAS) dari Kantor Imigrasi.</li>
                        <li>Surat Tanda Melapor (STM) dari Kepolisian (Polres Aceh Singkil).</li>
                        <li>Surat Keterangan Domisili dari Kantor Desa Kampung Baru.</li>
                        <li>Fotokopi KTP-el dan Kartu Keluarga penjamin/sponsor lokal di Aceh Singkil.</li>
                        <li>Pas foto WNA ukuran 2x3 dan 3x4 masing-masing 2 lembar (latar belakang merah).</li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- 9. PINDAH DATANG (SKPWNI) --}}
        <div id="layanan-9" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-gradient-to-r from-village-primary to-village-secondary text-white p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg font-bold">9</span>
                    <h3 class="text-lg sm:text-xl font-bold">SURAT KETERANGAN PINDAH WNI (SKPWNI)</h3>
                </div>
                <span class="text-xs bg-village-accent text-village-dark font-bold px-3 py-1 rounded-full uppercase">Gratis</span>
            </div>
            <div class="p-6 sm:p-8 space-y-4 text-sm text-gray-700">
                <p class="leading-relaxed">
                    Sesuai <em>Permendagri No. 108 Tahun 2019</em>, pengurusan pindah penduduk dalam satu kabupaten atau antar kabupaten/provinsi kini semakin mudah dan <strong>tidak memerlukan lagi surat pengantar RT/RW</strong> untuk penerbitan SKPWNI di Disdukcapil (cukup membawa Kartu Keluarga).
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-200 space-y-2">
                        <h4 class="font-bold text-village-primary text-sm">A. Warga Kampung Baru Pindah Keluar:</h4>
                        <ol class="list-decimal list-inside text-xs text-gray-700 space-y-1.5">
                            <li>Kartu Keluarga (KK) asli yang memuat data orang yang pindah.</li>
                            <li>KTP-el yang bersangkutan.</li>
                            <li>Mengisi Formulir Permohonan Pindah (F-1.03) dengan mencantumkan alamat tujuan lengkap.</li>
                            <li>Disdukcapil Aceh Singkil akan menerbitkan <strong>SKPWNI</strong> yang berlaku selama 100 hari.</li>
                        </ol>
                    </div>

                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-200 space-y-2">
                        <h4 class="font-bold text-emerald-700 text-sm">B. Pindah Datang ke Desa Kampung Baru:</h4>
                        <ol class="list-decimal list-inside text-xs text-gray-700 space-y-1.5">
                            <li>Surat Keterangan Pindah (SKPWNI) asli dari Disdukcapil daerah asal.</li>
                            <li>KTP-el asli daerah asal (akan ditukar dengan KTP-el Aceh Singkil).</li>
                            <li>Buku Nikah / Akta Perkawinan (jika sudah menikah).</li>
                            <li>Setelah KK dan KTP Aceh Singkil terbit, melapor ke Kantor Desa Kampung Baru dan RT/RW setempat.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        {{-- 10. PENERBITAN KUTIPAN KEDUA --}}
        <div id="layanan-10" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-gradient-to-r from-village-primary to-village-secondary text-white p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg font-bold">10</span>
                    <h3 class="text-lg sm:text-xl font-bold">PENERBITAN KUTIPAN KEDUA AKTA CATATAN SIPIL</h3>
                </div>
                <span class="text-xs bg-village-accent text-village-dark font-bold px-3 py-1 rounded-full uppercase">Gratis</span>
            </div>
            <div class="p-6 sm:p-8 space-y-4 text-sm text-gray-700">
                <p class="leading-relaxed">
                    Penerbitan Kutipan Kedua Akta Catatan Sipil (Akta Kelahiran, Akta Kematian, Akta Perkawinan) dapat diajukan jika kutipan akta pertama hilang atau rusak berat, berdasarkan arsip buku register catatan sipil yang tersimpan di Disdukcapil Kabupaten Aceh Singkil.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-200 space-y-2">
                        <h4 class="font-bold text-gray-900 text-sm">A. Karena Hilang:</h4>
                        <ul class="list-disc list-inside text-xs text-gray-700 space-y-1.5">
                            <li>Surat Tanda Laporan Kehilangan dari Kepolisian (Polsek/Polres).</li>
                            <li>Fotokopi Kartu Keluarga (KK) terbaru.</li>
                            <li>Fotokopi KTP-el pemohon.</li>
                            <li>Fotokopi kutipan akta yang hilang (jika ada).</li>
                            <li>1 lembar Materai Rp 10.000 (untuk surat pernyataan).</li>
                        </ul>
                    </div>

                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-200 space-y-2">
                        <h4 class="font-bold text-gray-900 text-sm">B. Karena Rusak:</h4>
                        <ul class="list-disc list-inside text-xs text-gray-700 space-y-1.5">
                            <li>Fisik asli kutipan akta yang rusak/sobek/terbakar.</li>
                            <li>Fotokopi Kartu Keluarga (KK) terbaru.</li>
                            <li>Fotokopi KTP-el pemohon.</li>
                            <li>1 lembar Materai Rp 10.000 (untuk surat pernyataan).</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- 11. LAYANAN SURAT PENGANTAR & KETERANGAN DESA KAMPUNG BARU --}}
        <div id="layanan-11" class="bg-white rounded-2xl border-2 border-village-accent shadow-sm overflow-hidden scroll-mt-24">
            <div class="bg-village-accent text-village-dark p-5 sm:p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-village-primary text-white flex items-center justify-center text-lg font-bold">11</span>
                    <h3 class="text-lg sm:text-xl font-bold">LAYANAN SURAT KETERANGAN KANTOR DESA KAMPUNG BARU</h3>
                </div>
                <span class="text-xs bg-village-primary text-white font-bold px-3 py-1 rounded-full uppercase">Pelayanan Desa</span>
            </div>
            <div class="p-6 sm:p-8 space-y-5 text-sm text-gray-700">
                <p class="leading-relaxed">
                    Kantor Pemerintah Desa Kampung Baru melayani penerbitan berbagai surat pengantar dan surat keterangan resmi desa untuk keperluan pengurusan izin, perbankan, beasiswa, hingga keimigrasian:
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <h4 class="font-bold text-gray-900 text-sm mb-1">Surat Keterangan Usaha (SKU)</h4>
                        <p class="text-xs text-gray-500 mb-2">Untuk syarat pinjaman KUR bank, izin usaha, atau bantuan UMKM.</p>
                        <p class="text-[11px] text-gray-700 font-medium"><strong>Syarat:</strong> KTP, KK, Surat Pengantar RT, foto tempat usaha.</p>
                    </div>

                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <h4 class="font-bold text-gray-900 text-sm mb-1">Surat Ket. Tidak Mampu (SKTM)</h4>
                        <p class="text-xs text-gray-500 mb-2">Untuk beasiswa kuliah/sekolah, keringanan biaya RS, BPJS PBI.</p>
                        <p class="text-[11px] text-gray-700 font-medium"><strong>Syarat:</strong> KTP, KK, Surat Pengantar RT/Kepala Dusun.</p>
                    </div>

                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <h4 class="font-bold text-gray-900 text-sm mb-1">Surat Keterangan Domisili</h4>
                        <p class="text-xs text-gray-500 mb-2">Untuk keperluan kerja, buka rekening, pendaftaran sekolah anak.</p>
                        <p class="text-[11px] text-gray-700 font-medium"><strong>Syarat:</strong> Fotokopi KTP, KK, Pengantar RT setempat.</p>
                    </div>

                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <h4 class="font-bold text-gray-900 text-sm mb-1">Pengantar Nikah (N1 - N4)</h4>
                        <p class="text-xs text-gray-500 mb-2">Pengantar pendaftaran nikah ke KUA Singkil Utara.</p>
                        <p class="text-[11px] text-gray-700 font-medium"><strong>Syarat:</strong> KTP, KK, Akta Lahir, Ijazah, KTP ortu, pas foto 2x3 & 3x4.</p>
                    </div>

                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <h4 class="font-bold text-gray-900 text-sm mb-1">Surat Keterangan Beda Nama</h4>
                        <p class="text-xs text-gray-500 mb-2">Penyelarasan nama pada sertifikat, ijazah, KTP, atau paspor.</p>
                        <p class="text-[11px] text-gray-700 font-medium"><strong>Syarat:</strong> KTP, KK, berkas-berkas pembanding asli.</p>
                    </div>

                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <h4 class="font-bold text-gray-900 text-sm mb-1">Surat Keterangan Ahli Waris</h4>
                        <p class="text-xs text-gray-500 mb-2">Pengurusan tabungan almarhum, klaim asuransi, tanah warisan.</p>
                        <p class="text-[11px] text-gray-700 font-medium"><strong>Syarat:</strong> Akta Kematian, KK, KTP semua ahli waris, saksi.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Call to action kontak Disdukcapil & Kantor Desa --}}
    <div class="bg-village-primary text-white rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-6">
        <div>
            <h3 class="text-lg font-bold">Memerlukan Bantuan atau Informasi Tambahan?</h3>
            <p class="text-sm text-village-light/80 mt-1">
                Kunjungi Kantor {{ $villageProfile?->nama_desa ?? 'Desa Kampung Baru' }} di {{ $villageProfile?->alamat_kantor ?? 'Ketapang Indah' }} pada jam kerja atau hubungi petugas pelayanan kami.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0 flex-wrap">
            <a href="{{ route('services.rekap') }}" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition-colors border border-white/20">
                Rekap & Lacak Tiket
            </a>
            @php
                $waNumber = preg_replace('/[^0-9]/', '', $villageProfile?->whatsapp ?? '');
                if ($waNumber && str_starts_with($waNumber, '0')) {
                    $waNumber = '62' . substr($waNumber, 1);
                }
            @endphp
            @if($waNumber)
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Admin Desa Kampung Baru, saya ingin bertanya syarat layanan.') }}"
               target="_blank" rel="noopener noreferrer"
               class="px-5 py-2.5 rounded-xl bg-village-accent hover:opacity-95 text-village-dark text-xs font-bold transition-all shadow-sm flex items-center gap-2">
                <i data-lucide="message-circle" class="w-4 h-4"></i>
                <span>Tanya via WhatsApp</span>
            </a>
            @else
            <a href="{{ route('contact.index') }}"
               class="px-5 py-2.5 rounded-xl bg-village-accent hover:opacity-95 text-village-dark text-xs font-bold transition-all shadow-sm flex items-center gap-2">
                <i data-lucide="phone" class="w-4 h-4"></i>
                <span>Hubungi Kantor Desa</span>
            </a>
            @endif
        </div>
    </div>
</section>
@endsection
