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
                <div class="w-12 h-12 rounded-xl bg-white border border-village-border/60 flex items-center justify-center p-1 shadow-sm group-hover:scale-105 transition-transform duration-250">
                    <img src="{{ $profile?->logo_url ?? asset('images/logo-desa.png') }}" 
                         alt="Logo {{ $profile?->nama_desa ?? 'Kampung Baru' }}" 
                         onerror="this.onerror=null; this.src='{{ asset('images/logo-desa.png') }}';"
                         class="w-full h-full object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="font-heading font-extrabold text-lg sm:text-xl text-village-primary tracking-tight leading-tight group-hover:text-village-secondary transition-colors">
                        {{ $profile?->nama_desa ?? 'Kampung Baru' }}
                    </span>
                    <span class="text-xs font-sans text-village-muted tracking-wide">
                        {{ $profile?->kabupaten ? 'Kab. ' . $profile->kabupaten : 'Kab. Aceh Singkil' }}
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

                <!-- Dropdown Layanan (Sesuai Referensi Desa Digital) -->
                <div class="relative" @click.away="layananDropdown = false">
                    <button
                        @click="layananDropdown = !layananDropdown; profileDropdown = false; informasiDropdown = false"
                        class="px-3 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-1 transition-colors {{ request()->is('layanan*') || request()->is('aspirasi*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}"
                        :aria-expanded="layananDropdown"
                    >
                        <span>Layanan</span>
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
                        <a href="{{ route('services.manual') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="book-open" class="w-4 h-4 text-village-secondary"></i>
                            <div>
                                <div class="font-medium">Layanan Manual</div>
                                <div class="text-[11px] text-village-muted">SOP & Persyaratan Tatap Muka</div>
                            </div>
                        </a>
                        <a href="{{ route('services.penduduk-tidak-tetap') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="user-check" class="w-4 h-4 text-village-secondary"></i>
                            <div>
                                <div class="font-medium">Layanan Penduduk Tidak Tetap</div>
                                <div class="text-[11px] text-village-muted">Lapor Diri Pendatang & Domisili</div>
                            </div>
                        </a>
                        <a href="{{ route('aspirations.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="message-square-plus" class="w-4 h-4 text-village-accent"></i>
                            <div>
                                <div class="font-medium">Aspirasi Masyarakat</div>
                                <div class="text-[11px] text-village-muted">Pengaduan & Masukan Warga</div>
                            </div>
                        </a>
                        <div class="border-t border-village-border my-1"></div>
                        <a href="{{ route('services.rekap') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-village-dark hover:bg-village-primary/5 hover:text-village-primary transition-colors">
                            <i data-lucide="bar-chart-3" class="w-4 h-4 text-emerald-600"></i>
                            <div>
                                <div class="font-medium text-emerald-700">Rekap Layanan</div>
                                <div class="text-[11px] text-village-muted">Transparansi & Cek Tiket Surat</div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Lapak, Berita & Album -->
                <a href="{{ url('/lapak') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('lapak*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Lapak & Jasa Warga
                </a>
                <a href="{{ url('/galeri') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('galeri*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Album
                </a>
                <a href="{{ url('/berita') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('berita*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Berita
                </a>
                <a href="{{ url('/statistik') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('statistik*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Statistik
                </a>
                <a href="{{ url('/transparansi') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('transparansi*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    APBDes
                </a>
                <a href="{{ url('/kontak') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('kontak*') ? 'text-village-primary font-semibold bg-village-primary/10' : 'text-village-dark hover:text-village-primary hover:bg-gray-50' }}">
                    Kontak
                </a>
            </nav>

            <!-- CTA Tombol Ajukan Surat & Tombol Hamburger -->
            <div class="flex items-center gap-3">
                <a href="{{ route('services.manual') }}" class="hidden sm:inline-flex items-center gap-2 btn bg-village-accent text-village-dark hover:brightness-105 shadow-sm font-heading font-semibold text-sm px-4 py-2.5 rounded-xl transition-all">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    <span>Layanan Manual</span>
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
                @click="mobileProfileOpen = !mobileProfileOpen"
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
                @click="mobileLayananOpen = !mobileLayananOpen"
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
