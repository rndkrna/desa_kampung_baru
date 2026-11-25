@props(['profile' => $villageProfile ?? null])

<footer class="bg-village-primary text-white border-t-4 border-village-accent mt-20">
    <!-- Konten Utama Footer -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Kolom 1: Profil & Identitas -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center p-1 shadow-sm">
                        <img src="{{ $profile?->logo_url ?? asset('images/logo-desa.png') }}" 
                             alt="Logo {{ $profile?->nama_desa ?? 'Kampung Baru' }}" 
                             onerror="this.onerror=null; this.src='{{ asset('images/logo-desa.png') }}';"
                             class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-lg text-white leading-tight">
                            {{ $profile?->nama_desa ?? 'Kampung Baru' }}
                        </h3>
                        <p class="text-xs text-white/70">
                            {{ $profile?->kecamatan ?? 'Singkil Utara' }}, {{ $profile?->kabupaten ?? 'Aceh Singkil' }}
                        </p>
                    </div>
                </div>
                <p class="text-sm text-white/80 leading-relaxed">
                    Portal resmi pelayanan masyarakat dan keterbukaan informasi publik Pemerintah Desa Kampung Baru. Menuju desa mandiri, transparan, dan berdaya saing berbasis digital.
                </p>
                <div class="pt-2">
                    <span class="inline-flex items-center gap-2 text-xs bg-village-secondary/60 text-white px-3 py-1.5 rounded-lg">
                        <i data-lucide="shield-check" class="w-4 h-4 text-village-accent"></i>
                        <span>Domain & Layanan Resmi Pemerintah Desa</span>
                    </span>
                </div>
            </div>

            <!-- Kolom 2: Navigasi & Tautan Cepat -->
            <div class="space-y-3">
                <h4 class="font-heading font-semibold text-village-accent text-base tracking-wide uppercase">
                    Tautan Cepat
                </h4>
                <ul class="space-y-2 text-sm text-white/80">
                    <li><a href="{{ url('/') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5 text-village-accent"></i> Beranda Utama</a></li>
                    <li><a href="{{ url('/profil') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5 text-village-accent"></i> Profil & Visi Misi</a></li>
                    <li><a href="{{ url('/pemerintahan') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5 text-village-accent"></i> Struktur Pemerintahan</a></li>
                    <li><a href="{{ url('/statistik') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5 text-village-accent"></i> Data Kependudukan</a></li>
                    <li><a href="{{ url('/transparansi') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5 text-village-accent"></i> Transparansi APBDes</a></li>
                    <li><a href="{{ url('/berita') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5 text-village-accent"></i> Berita & Kegiatan</a></li>
                    <li><a href="{{ url('/lapak') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5 text-village-accent"></i> UMKM & Lapak Warga</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Layanan & Pengaduan -->
            <div class="space-y-3">
                <h4 class="font-heading font-semibold text-village-accent text-base tracking-wide uppercase">
                    Pelayanan Warga
                </h4>
                <ul class="space-y-2 text-sm text-white/80">
                    <li><a href="{{ url('/layanan') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="file-check" class="w-3.5 h-3.5 text-village-accent"></i> Persyaratan Dokumen</a></li>
                    <li><a href="{{ url('/layanan') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="send" class="w-3.5 h-3.5 text-village-accent"></i> Pengajuan Surat Online</a></li>
                    <li><a href="{{ url('/layanan/cek-status') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="search" class="w-3.5 h-3.5 text-village-accent"></i> Cek Progres Surat</a></li>
                    <li><a href="{{ url('/aspirasi') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="message-square" class="w-3.5 h-3.5 text-village-accent"></i> Kirim Aspirasi / Saran</a></li>
                    <li><a href="{{ url('/aspirasi/cek') }}" class="hover:text-village-accent transition-colors flex items-center gap-2"><i data-lucide="inbox" class="w-3.5 h-3.5 text-village-accent"></i> Cek Status Pengaduan</a></li>
                </ul>
                <div class="pt-2 text-xs text-white/60">
                    Petugas desa siap melayani pengajuan Anda sesuai SOP yang berlaku.
                </div>
            </div>

            <!-- Kolom 4: Kontak Kantor & Jam Kerja -->
            <div class="space-y-3">
                <h4 class="font-heading font-semibold text-village-accent text-base tracking-wide uppercase">
                    Kontak & Jam Kerja
                </h4>
                <div class="space-y-2.5 text-sm text-white/80">
                    <p class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-village-accent shrink-0 mt-0.5"></i>
                        <span>{{ $profile?->alamat_kantor ?? 'Jl. Raya Desa No. 01, Kantor Desa Kampung Baru' }}</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i data-lucide="phone" class="w-4 h-4 text-village-accent shrink-0"></i>
                        <span>{{ $profile?->telepon ?? '(021) 8765-4321' }}</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i data-lucide="mail" class="w-4 h-4 text-village-accent shrink-0"></i>
                        <span>{{ $profile?->email ?? 'pelayanan@desakampungbaru.id' }}</span>
                    </p>
                    <p class="flex items-start gap-2.5">
                        <i data-lucide="clock" class="w-4 h-4 text-village-accent shrink-0 mt-0.5"></i>
                        <span>{{ $profile?->jam_pelayanan ?? 'Senin – Jumat: 08.00 – 15.00 WIB' }}</span>
                    </p>
                </div>

                <!-- Media Sosial -->
                <div class="pt-3">
                    <span class="text-xs text-white/60 block mb-2">Media Sosial Resmi:</span>
                    <div class="flex items-center gap-3">
                        <a href="#" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-village-accent hover:text-village-dark flex items-center justify-center transition-colors" aria-label="Facebook">
                            <i data-lucide="facebook" class="w-4 h-4"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-village-accent hover:text-village-dark flex items-center justify-center transition-colors" aria-label="Instagram">
                            <i data-lucide="instagram" class="w-4 h-4"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-village-accent hover:text-village-dark flex items-center justify-center transition-colors" aria-label="YouTube">
                            <i data-lucide="youtube" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sub-footer / Hak Cipta -->
    <div class="border-t border-white/10 bg-black/20 text-white/60 text-xs py-5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
            <p>
                &copy; {{ date('Y') }} Pemerintah Desa Kampung Baru. Seluruh hak cipta dilindungi undang-undang.
            </p>
            <div class="flex items-center gap-4 text-xs">
                <a href="{{ url('/profil') }}" class="hover:text-village-accent transition-colors">Tentang Desa</a>
                <span>•</span>
                <a href="{{ url('/layanan') }}" class="hover:text-village-accent transition-colors">Ketentuan Layanan</a>
                <span>•</span>
                <a href="{{ route('login') }}" class="hover:text-village-accent transition-colors">Akses Pegawai</a>
            </div>
        </div>
    </div>
</footer>
