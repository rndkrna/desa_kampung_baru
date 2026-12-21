@props(['profile' => $villageProfile ?? null])

<header
    x-data="{
        isScrolled: false,
        mobileMenuOpen: false,
        lastScrollY: 0,
        openedAt: 0,
        profileDropdown: false,
        layananDropdown: false,
        informasiDropdown: false
    }"
    @scroll.window="
        isScrolled = (window.pageYOffset > 20);
        if (mobileMenuOpen && (Date.now() - openedAt > 300) && Math.abs(window.pageYOffset - lastScrollY) > 60) {
            mobileMenuOpen = false;
        }
    "
    @keydown.escape.window="profileDropdown = false; layananDropdown = false; informasiDropdown = false; mobileMenuOpen = false"
    class="sticky top-0 z-40 w-full transition-all duration-300 bg-white/95 backdrop-blur-md"
    :class="isScrolled ? 'shadow-nav border-b border-village-border' : 'border-b border-village-border/60'"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 h-[72px]">
            <!-- Logo & Brand Desa -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-village-accent rounded-xl p-1">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-white border border-village-border/70 flex items-center justify-center p-1 shadow-sm shrink-0 group-hover:scale-105 transition-transform duration-250">
                    <img src="{{ $profile?->logo_url ?? asset('images/logo-desa.png') }}" 
                         alt="Logo {{ $profile?->nama_desa ?? 'Kampung Baru' }}" 
                         onerror="this.onerror=null; this.src='{{ asset('images/logo-desa.png') }}';"
                         class="w-full h-full object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="font-heading font-extrabold text-base sm:text-lg text-village-primary tracking-tight leading-tight whitespace-nowrap group-hover:text-village-secondary transition-colors">
                        {{ $profile?->nama_desa ?? 'Kampung Baru' }}
                    </span>
                    <span class="text-[11px] font-sans text-village-muted tracking-wide whitespace-nowrap leading-tight mt-0.5">
                        {{ $profile?->kabupaten ? 'Kab. ' . $profile->kabupaten : 'Kab. Aceh Singkil' }}
                    </span>
                </div>
            </a>

            <!-- Navigasi Desktop -->
            <nav class="hidden lg:flex items-center gap-1">
                <!-- Beranda -->
                <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition-colors {{ request()->is('/') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Beranda
                </a>

                <!-- Dropdown Profil Desa -->
                <div class="relative" @click.away="profileDropdown = false">
                    <button
                        type="button"
                        @click="profileDropdown = !profileDropdown; layananDropdown = false; informasiDropdown = false"
                        class="px-3 py-2 rounded-lg text-sm font-medium whitespace-nowrap inline-flex items-center gap-1 transition-colors {{ request()->is('profil*') || request()->is('pemerintahan*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}"
                        :aria-expanded="profileDropdown"
                    >
                        <span>Profil Desa</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 shrink-0 transition-transform duration-200" :class="profileDropdown ? 'rotate-180' : ''"></i>
                    </button>

                    <div
                        x-show="profileDropdown"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute left-0 mt-2 w-60 rounded-xl bg-white shadow-card-hover border border-village-border py-2 z-50"
                        style="display: none;"
                    >
                        <a href="{{ url('/profil#sejarah') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="history" class="w-4 h-4 text-village-secondary shrink-0"></i>
                            <span>Sejarah & Visi Misi</span>
                        </a>
                        <a href="{{ url('/profil#geografis') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="map" class="w-4 h-4 text-village-secondary shrink-0"></i>
                            <span>Wilayah & Potensi</span>
                        </a>
                        <a href="{{ url('/pemerintahan') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="users" class="w-4 h-4 text-village-secondary shrink-0"></i>
                            <span>Perangkat & Lembaga Desa</span>
                        </a>
                    </div>
                </div>

                <!-- Dropdown Layanan -->
                <div class="relative" @click.away="layananDropdown = false">
                    <button
                        type="button"
                        @click="layananDropdown = !layananDropdown; profileDropdown = false; informasiDropdown = false"
                        class="px-3 py-2 rounded-lg text-sm font-medium whitespace-nowrap inline-flex items-center gap-1 transition-colors {{ request()->is('layanan*') || request()->is('aspirasi*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}"
                        :aria-expanded="layananDropdown"
                    >
                        <span>Layanan</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 shrink-0 transition-transform duration-200" :class="layananDropdown ? 'rotate-180' : ''"></i>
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
                        <a href="{{ route('services.manual') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="book-open" class="w-4 h-4 text-village-secondary shrink-0"></i>
                            <div>
                                <div class="font-medium">Layanan Manual</div>
                                <div class="text-[11px] text-village-muted">SOP & Persyaratan Tatap Muka</div>
                            </div>
                        </a>
                        <a href="{{ route('services.penduduk-tidak-tetap') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="user-check" class="w-4 h-4 text-village-secondary shrink-0"></i>
                            <div>
                                <div class="font-medium">Layanan Penduduk Tidak Tetap</div>
                                <div class="text-[11px] text-village-muted">Lapor Diri Pendatang & Domisili</div>
                            </div>
                        </a>
                        <a href="{{ route('aspirations.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="message-square-plus" class="w-4 h-4 text-village-accent shrink-0"></i>
                            <div>
                                <div class="font-medium">Aspirasi Masyarakat</div>
                                <div class="text-[11px] text-village-muted">Pengaduan & Masukan Warga</div>
                            </div>
                        </a>
                        <div class="border-t border-village-border my-1"></div>
                        <a href="{{ route('services.rekap') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="bar-chart-3" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                            <div>
                                <div class="font-medium text-emerald-700">Rekap Layanan</div>
                                <div class="text-[11px] text-village-muted">Transparansi & Cek Tiket Surat</div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Lapak Warga -->
                <a href="{{ url('/lapak') }}" class="px-3 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition-colors {{ request()->is('lapak*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Lapak Warga
                </a>

                <!-- Berita -->
                <a href="{{ url('/berita') }}" class="px-3 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition-colors {{ request()->is('berita*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Berita
                </a>

                <!-- Dropdown Informasi & Transparansi -->
                <div class="relative" @click.away="informasiDropdown = false">
                    <button
                        type="button"
                        @click="informasiDropdown = !informasiDropdown; profileDropdown = false; layananDropdown = false"
                        class="px-3 py-2 rounded-lg text-sm font-medium whitespace-nowrap inline-flex items-center gap-1 transition-colors {{ request()->is('statistik*') || request()->is('transparansi*') || request()->is('galeri*') || request()->is('kontak*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}"
                        :aria-expanded="informasiDropdown"
                    >
                        <span>Informasi</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 shrink-0 transition-transform duration-200" :class="informasiDropdown ? 'rotate-180' : ''"></i>
                    </button>

                    <div
                        x-show="informasiDropdown"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute right-0 mt-2 w-64 rounded-xl bg-white shadow-card-hover border border-village-border py-2 z-50"
                        style="display: none;"
                    >
                        <a href="{{ url('/statistik') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="bar-chart-2" class="w-4 h-4 text-village-secondary shrink-0"></i>
                            <div>
                                <div class="font-medium">Statistik Desa</div>
                                <div class="text-[11px] text-village-muted">Data & Demografi Penduduk</div>
                            </div>
                        </a>
                        <a href="{{ url('/transparansi') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="landmark" class="w-4 h-4 text-village-secondary shrink-0"></i>
                            <div>
                                <div class="font-medium">Transparansi APBDes</div>
                                <div class="text-[11px] text-village-muted">Anggaran & Realisasi Desa</div>
                            </div>
                        </a>
                        <a href="{{ url('/galeri') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="images" class="w-4 h-4 text-village-secondary shrink-0"></i>
                            <div>
                                <div class="font-medium">Album & Galeri</div>
                                <div class="text-[11px] text-village-muted">Dokumentasi Kegiatan Desa</div>
                            </div>
                        </a>
                        <div class="border-t border-village-border my-1"></div>
                        <a href="{{ url('/kontak') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="phone" class="w-4 h-4 text-village-accent shrink-0"></i>
                            <div>
                                <div class="font-medium">Kontak Kantor Desa</div>
                                <div class="text-[11px] text-village-muted">Alamat & Jam Pelayanan</div>
                            </div>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- CTA Tombol Layanan & Tombol Hamburger -->
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('services.manual') }}" class="hidden sm:inline-flex items-center gap-2 bg-village-accent text-village-dark hover:brightness-105 active:scale-[0.98] shadow-sm font-heading font-semibold text-sm px-4 py-2 rounded-xl transition-all whitespace-nowrap shrink-0">
                    <i data-lucide="file-text" class="w-4 h-4 shrink-0"></i>
                    <span>Layanan Manual</span>
                </a>

                <!-- Mobile Hamburger Button -->
                <button
                    @click="mobileMenuOpen = !mobileMenuOpen; if (mobileMenuOpen) { lastScrollY = window.pageYOffset; openedAt = Date.now(); }"
                    type="button"
                    :aria-expanded="mobileMenuOpen"
                    class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl text-village-primary hover:bg-village-primary/10 focus:outline-none focus:ring-2 focus:ring-village-accent"
                    aria-label="Buka Menu Navigasi"
                >
                    <i x-show="!mobileMenuOpen" data-lucide="menu" class="w-6 h-6"></i>
                    <i x-show="mobileMenuOpen" data-lucide="x" class="w-6 h-6" style="display: none;"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Navigasi Mobile Menu (Slide-Down dengan Alpine.js Sesuai Referensi Desa Digital) -->
    <div
        x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="lg:hidden border-b border-village-border bg-white px-5 pt-3 pb-8 space-y-3 shadow-xl"
        style="display: none;"
    >
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-base font-medium text-village-dark hover:bg-village-primary/10 hover:text-village-primary">
            <i data-lucide="home" class="w-5 h-5 text-village-primary"></i>
            <span>Beranda</span>
        </a>

        {{-- PROFIL DESA --}}
        <div class="pt-2 border-t border-gray-100" x-data="{ mobileProfileOpen: false }">
            <button
                type="button"
                @click="mobileProfileOpen = !mobileProfileOpen"
                :aria-expanded="mobileProfileOpen"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-bold uppercase tracking-wider text-gray-800 hover:bg-gray-50"
            >
                <span>PROFIL DESA</span>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200 text-gray-400" :class="mobileProfileOpen ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="mobileProfileOpen" class="mt-1 space-y-1 pl-4" style="display: none;">
                <a href="{{ url('/profil#sejarah') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-village-primary/5 hover:text-village-primary">Sejarah & Visi Misi</a>
                <a href="{{ url('/profil#geografis') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-village-primary/5 hover:text-village-primary">Wilayah & Potensi</a>
                <a href="{{ url('/pemerintahan') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-village-primary/5 hover:text-village-primary">Aparatur & Pejabat Desa</a>
            </div>
        </div>

        {{-- LAYANAN (Hanya 4 Item Sesuai Permintaan) --}}
        <div class="pt-2 border-t border-gray-100" x-data="{ mobileLayananOpen: true }">
            <button
                type="button"
                @click="mobileLayananOpen = !mobileLayananOpen"
                :aria-expanded="mobileLayananOpen"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-bold uppercase tracking-wider text-village-primary hover:bg-village-primary/5"
            >
                <span>LAYANAN</span>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="mobileLayananOpen ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="mobileLayananOpen" class="mt-1 space-y-1 pl-4">
                <a href="{{ route('services.manual') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-village-primary/10 hover:text-village-primary">
                    <span class="w-1.5 h-1.5 rounded-full bg-village-primary"></span>
                    <span>Layanan Manual</span>
                </a>
                <a href="{{ route('services.penduduk-tidak-tetap') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-village-primary/10 hover:text-village-primary">
                    <span class="w-1.5 h-1.5 rounded-full bg-village-secondary"></span>
                    <span>Layanan Penduduk Tidak Tetap</span>
                </a>
                <a href="{{ route('aspirations.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-village-primary/10 hover:text-village-primary">
                    <span class="w-1.5 h-1.5 rounded-full bg-village-accent"></span>
                    <span>Aspirasi Masyarakat</span>
                </a>
                <a href="{{ route('services.rekap') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-emerald-700 hover:bg-emerald-50">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    <span>Rekap Layanan</span>
                </a>
            </div>
        </div>

        {{-- LAPAK DAN JASA WARGA --}}
        <div class="pt-2 border-t border-gray-100">
            <a href="{{ url('/lapak') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold uppercase tracking-wider text-gray-800 hover:bg-gray-50 hover:text-village-primary">
                LAPAK DAN JASA WARGA
            </a>
        </div>

        {{-- ALBUM (GALERI) --}}
        <div>
            <a href="{{ url('/galeri') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold uppercase tracking-wider text-gray-800 hover:bg-gray-50 hover:text-village-primary">
                ALBUM
            </a>
        </div>

        {{-- BERITA --}}
        <div>
            <a href="{{ url('/berita') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold uppercase tracking-wider text-gray-800 hover:bg-gray-50 hover:text-village-primary">
                BERITA
            </a>
        </div>

        {{-- INFORMASI LAINNYA --}}
        <div class="pt-2 border-t border-gray-100 flex items-center justify-between px-3 text-xs text-gray-500">
            <a href="{{ url('/statistik') }}" class="hover:text-village-primary">Statistik Desa</a>
            <span>&bull;</span>
            <a href="{{ url('/transparansi') }}" class="hover:text-village-primary">APBDes</a>
            <span>&bull;</span>
            <a href="{{ url('/kontak') }}" class="hover:text-village-primary">Kontak</a>
        </div>

        <div class="pt-3">
            <a href="{{ route('services.manual') }}" class="w-full flex items-center justify-center gap-2 btn bg-village-accent text-village-dark font-semibold py-3 rounded-xl shadow-sm">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Lihat Layanan Manual</span>
            </a>
        </div>
    </div>
</header>
