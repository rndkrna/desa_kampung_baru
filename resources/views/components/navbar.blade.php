@props(['profile' => $villageProfile ?? null])

<header
    x-data="{
        isScrolled: false,
        mobileMenuOpen: false,
        profileDropdown: false,
        layananDropdown: false,
        informasiDropdown: false
    }"
    @scroll.window="isScrolled = (window.pageYOffset > 20)"
    class="sticky top-0 z-40 w-full transition-all duration-300 bg-white/95 backdrop-blur-md"
    :class="isScrolled ? 'shadow-nav border-b border-village-border' : 'border-b border-village-border/60'"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo & Brand Desa -->
            <a href="{{ url('/') }}" class="flex items-center gap-3.5 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-village-accent rounded-xl p-1">
                <div class="w-12 h-12 rounded-xl bg-village-primary text-village-accent flex items-center justify-center font-heading font-black text-xl shadow-md group-hover:scale-105 transition-transform duration-250">
                    <i data-lucide="landmark" class="w-6 h-6"></i>
                </div>
                <div class="flex flex-col">
                    <span class="font-heading font-extrabold text-lg sm:text-xl text-village-primary tracking-tight leading-tight group-hover:text-village-secondary transition-colors">
                        {{ $profile?->nama_desa ?? 'Desa Kampung Baru' }}
                    </span>
                    <span class="text-xs font-sans text-village-muted tracking-wide">
                        {{ $profile?->kabupaten ? 'Kabupaten ' . $profile->kabupaten : 'Portal Resmi Pemerintah Desa' }}
                    </span>
                </div>
            </a>

            <!-- Navigasi Desktop -->
            <nav class="hidden lg:flex items-center gap-1 xl:gap-2">
                <!-- Beranda -->
                <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('/') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Beranda
                </a>

                <!-- Dropdown Profil Desa -->
                <div class="relative" @click.away="profileDropdown = false">
                    <button
                        @click="profileDropdown = !profileDropdown; layananDropdown = false; informasiDropdown = false"
                        class="px-3 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-1 transition-colors {{ request()->is('profil*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}"
                        :aria-expanded="profileDropdown"
                    >
                        <span>Profil Desa</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="profileDropdown ? 'rotate-180' : ''"></i>
                    </button>

                    <div
                        x-show="profileDropdown"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute left-0 mt-2 w-56 rounded-xl bg-white shadow-card-hover border border-village-border py-2 z-50"
                        style="display: none;"
                    >
                        <a href="{{ url('/profil#sejarah') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="history" class="w-4 h-4 text-village-secondary"></i>
                            <span>Sejarah & Visi Misi</span>
                        </a>
                        <a href="{{ url('/profil#geografis') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="map" class="w-4 h-4 text-village-secondary"></i>
                            <span>Wilayah & Potensi</span>
                        </a>
                        <a href="{{ url('/pemerintahan') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="users" class="w-4 h-4 text-village-secondary"></i>
                            <span>Perangkat & Lembaga Desa</span>
                        </a>
                    </div>
                </div>

                <!-- Dropdown Layanan Masyarakat -->
                <div class="relative" @click.away="layananDropdown = false">
                    <button
                        @click="layananDropdown = !layananDropdown; profileDropdown = false; informasiDropdown = false"
                        class="px-3 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-1 transition-colors {{ request()->is('layanan*') || request()->is('aspirasi*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}"
                        :aria-expanded="layananDropdown"
                    >
                        <span>Layanan Warga</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="layananDropdown ? 'rotate-180' : ''"></i>
                    </button>

                    <div
                        x-show="layananDropdown"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute left-0 mt-2 w-64 rounded-xl bg-white shadow-card-hover border border-village-border py-2 z-50"
                        style="display: none;"
                    >
                        <a href="{{ url('/layanan') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="file-text" class="w-4 h-4 text-village-secondary"></i>
                            <div>
                                <div class="font-medium">Katalog Layanan Surat</div>
                                <div class="text-xs text-village-muted">Syarat & Prosedur Layanan</div>
                            </div>
                        </a>
                        <a href="{{ url('/layanan/cek-status') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="search" class="w-4 h-4 text-village-secondary"></i>
                            <div>
                                <div class="font-medium">Cek Status Pengajuan</div>
                                <div class="text-xs text-village-muted">Pantau Progres Tiket Surat</div>
                            </div>
                        </a>
                        <div class="border-t border-village-border my-1"></div>
                        <a href="{{ url('/aspirasi') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="message-square-plus" class="w-4 h-4 text-village-accent"></i>
                            <div>
                                <div class="font-medium text-village-primary">Aspirasi & Pengaduan</div>
                                <div class="text-xs text-village-muted">Kirim Saran & Aduan Terbuka</div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Statistik & Transparansi -->
                <a href="{{ url('/statistik') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('statistik*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Statistik
                </a>
                <a href="{{ url('/transparansi') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('transparansi*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    APBDes
                </a>

                <!-- Berita & Galeri -->
                <a href="{{ url('/berita') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('berita*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Berita
                </a>
                <a href="{{ url('/galeri') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('galeri*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Galeri
                </a>
                <a href="{{ url('/lapak') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('lapak*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    UMKM Warga
                </a>
                <a href="{{ url('/kontak') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('kontak*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Kontak
                </a>
            </nav>

            <!-- CTA Tombol Ajukan Surat & Tombol Hamburger -->
            <div class="flex items-center gap-3">
                <a href="{{ url('/layanan') }}" class="hidden sm:inline-flex items-center gap-2 btn bg-village-accent text-village-dark hover:brightness-105 shadow-sm font-heading font-semibold text-sm px-4 py-2.5 rounded-xl transition-all">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Ajukan Layanan</span>
                </a>

                <!-- Mobile Hamburger Button -->
                <button
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    type="button"
                    class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl text-village-primary hover:bg-village-primary/10 focus:outline-none focus:ring-2 focus:ring-village-accent"
                    aria-label="Buka Menu Navigasi"
                >
                    <i x-show="!mobileMenuOpen" data-lucide="menu" class="w-6 h-6"></i>
                    <i x-show="mobileMenuOpen" data-lucide="x" class="w-6 h-6" style="display: none;"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Navigasi Mobile Menu (Slide-Down dengan Alpine.js) -->
    <div
        x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="lg:hidden border-b border-village-border bg-white px-4 pt-2 pb-6 space-y-2 shadow-xl"
        style="display: none;"
    >
        <a href="{{ url('/') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium text-village-dark hover:bg-village-primary/10 hover:text-village-primary">
            Beranda
        </a>

        <div class="pt-2 border-t border-gray-100">
            <span class="px-3 text-xs font-semibold text-village-muted uppercase tracking-wider">Profil & Pemerintahan</span>
            <div class="mt-1 space-y-1">
                <a href="{{ url('/profil#sejarah') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10">Sejarah & Visi Misi</a>
                <a href="{{ url('/profil#geografis') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10">Wilayah & Potensi</a>
                <a href="{{ url('/pemerintahan') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10">Perangkat & Lembaga Desa</a>
            </div>
        </div>

        <div class="pt-2 border-t border-gray-100">
            <span class="px-3 text-xs font-semibold text-village-muted uppercase tracking-wider">Pelayanan & Partisipasi</span>
            <div class="mt-1 space-y-1">
                <a href="{{ url('/layanan') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10 font-medium">Katalog Layanan Surat</a>
                <a href="{{ url('/layanan/cek-status') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10">Cek Status Pengajuan</a>
                <a href="{{ url('/aspirasi') }}" class="block px-3 py-2 rounded-lg text-sm text-village-primary hover:bg-village-primary/10 font-semibold">Kirim Aspirasi & Pengaduan</a>
            </div>
        </div>

        <div class="pt-2 border-t border-gray-100">
            <span class="px-3 text-xs font-semibold text-village-muted uppercase tracking-wider">Informasi Publik</span>
            <div class="mt-1 space-y-1">
                <a href="{{ url('/statistik') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10">Data & Statistik Desa</a>
                <a href="{{ url('/transparansi') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10">Transparansi APBDes</a>
                <a href="{{ url('/berita') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10">Berita Terkini</a>
                <a href="{{ url('/galeri') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10">Galeri Foto</a>
                <a href="{{ url('/lapak') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10">Lapak UMKM Warga</a>
                <a href="{{ url('/kontak') }}" class="block px-3 py-2 rounded-lg text-sm text-village-dark hover:bg-village-primary/10">Kontak Kantor Desa</a>
            </div>
        </div>

        <div class="pt-3">
            <a href="{{ url('/layanan') }}" class="w-full flex items-center justify-center gap-2 btn bg-village-accent text-village-dark font-semibold py-3 rounded-xl shadow-sm">
                <i data-lucide="send" class="w-4 h-4"></i>
                <span>Ajukan Layanan Online</span>
            </a>
        </div>
    </div>
</header>
