<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Admin') — Panel Kelola Desa Kampung Baru</title>

    <!-- Google Fonts: Poppins & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet & Chart.js -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Lucide Icons via CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @stack('styles')
</head>
<body class="h-full font-sans antialiased text-village-dark" x-data="{ sidebarOpen: false }">

    <div class="min-h-full flex">

        <!-- =========================================================
             1. SIDEBAR DESKTOP & MOBILE (Alpine.js)
             ========================================================= -->
        <!-- Overlay Mobile -->
        <div
            x-show="sidebarOpen"
            @click="sidebarOpen = false"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/50 z-40 lg:hidden"
            style="display: none;"
        ></div>

        <!-- Sidebar Container -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-village-primary text-white flex flex-col transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-none"
        >
            <!-- Logo Brand Panel Admin -->
            <div class="h-20 flex items-center justify-between px-6 border-b border-white/10 bg-black/15">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-village-secondary text-village-accent flex items-center justify-center font-heading font-black text-lg shadow">
                        <i data-lucide="landmark" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="font-heading font-extrabold text-sm text-white block leading-tight tracking-tight">
                            Desa Kampung Baru
                        </span>
                        <span class="text-[11px] text-village-accent font-medium uppercase tracking-wider block">
                            Panel Dashboard
                        </span>
                    </div>
                </a>

                <button @click="sidebarOpen = false" class="lg:hidden text-white/70 hover:text-white p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Daftar Menu Navigasi Sidebar (Scrollable) -->
            <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6 text-xs sm:text-sm no-scrollbar">

                <!-- Grup 1: Ringkasan Utama -->
                <div>
                    <span class="px-3 text-[10px] font-bold text-white/40 uppercase tracking-widest block mb-2">Utama</span>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-village-accent text-village-dark font-semibold shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Dashboard</span>
                    </a>
                </div>

                <!-- Grup 2: Kelola Informasi Desa -->
                <div>
                    <span class="px-3 text-[10px] font-bold text-white/40 uppercase tracking-widest block mb-2">Konten & Informasi</span>
                    <div class="space-y-1">
                        <a href="{{ url('/admin/profil') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="building-2" class="w-4 h-4 text-emerald-300"></i>
                            <span>Profil Desa</span>
                        </a>
                        <a href="{{ url('/admin/pejabat') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="users" class="w-4 h-4 text-emerald-300"></i>
                            <span>Pemerintahan</span>
                        </a>
                        <a href="{{ url('/admin/berita') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="newspaper" class="w-4 h-4 text-emerald-300"></i>
                            <span>Berita & Artikel</span>
                        </a>
                        <a href="{{ url('/admin/kategori-berita') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="tag" class="w-4 h-4 text-emerald-300"></i>
                            <span>Kategori Berita</span>
                        </a>
                        <a href="{{ url('/admin/agenda') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="calendar" class="w-4 h-4 text-emerald-300"></i>
                            <span>Agenda Kegiatan</span>
                        </a>
                        <a href="{{ url('/admin/galeri') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="image" class="w-4 h-4 text-emerald-300"></i>
                            <span>Galeri Foto</span>
                        </a>
                    </div>
                </div>

                <!-- Grup 3: Transparansi & Data -->
                <div>
                    <span class="px-3 text-[10px] font-bold text-white/40 uppercase tracking-widest block mb-2">Transparansi Data</span>
                    <div class="space-y-1">
                        <a href="{{ url('/admin/statistik') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="bar-chart-3" class="w-4 h-4 text-village-accent"></i>
                            <span>Data Statistik</span>
                        </a>
                        <a href="{{ route('admin.budget.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="landmark" class="w-4 h-4 text-village-accent"></i>
                            <span>Laporan APBDes</span>
                        </a>
                        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="map-pin" class="w-4 h-4 text-village-accent"></i>
                            <span>Peta & Fasilitas</span>
                        </a>
                        <a href="{{ route('admin.market-listings.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="store" class="w-4 h-4 text-village-accent"></i>
                            <span>Lapak Warga</span>
                        </a>
                    </div>
                </div>

                <!-- Grup 4: Layanan & Warga (Dengan Badge Counter) -->
                <div>
                    <span class="px-3 text-[10px] font-bold text-white/40 uppercase tracking-widest block mb-2">Pelayanan Publik</span>
                    <div class="space-y-1">
                        <a href="{{ route('admin.admin-services.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="clipboard-list" class="w-4 h-4 text-blue-300"></i>
                            <span>Katalog Layanan</span>
                        </a>

                        @php
                            $pendingReqCount = \App\Models\ServiceRequest::where('status', 'diajukan')->count();
                            $newAspCount = \App\Models\Aspiration::where('status', 'baru')->count();
                        @endphp

                        <a href="{{ route('admin.service-requests.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <span class="flex items-center gap-3">
                                <i data-lucide="inbox" class="w-4 h-4 text-blue-300"></i>
                                <span>Pengajuan Surat</span>
                            </span>
                            @if($pendingReqCount > 0)
                                <span class="bg-amber-500 text-white font-bold text-[10px] px-2 py-0.5 rounded-full">
                                    {{ $pendingReqCount }}
                                </span>
                            @endif
                        </a>

                        <a href="{{ route('admin.aspirations.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <span class="flex items-center gap-3">
                                <i data-lucide="message-square" class="w-4 h-4 text-rose-300"></i>
                                <span>Aspirasi Warga</span>
                            </span>
                            @if($newAspCount > 0)
                                <span class="bg-rose-500 text-white font-bold text-[10px] px-2 py-0.5 rounded-full">
                                    {{ $newAspCount }}
                                </span>
                            @endif
                        </a>
                    </div>
                </div>

                <!-- Grup 5: Sistem & Konfigurasi -->
                <div>
                    <span class="px-3 text-[10px] font-bold text-white/40 uppercase tracking-widest block mb-2">Sistem</span>
                    <div class="space-y-1">
                        @if(auth()->user()?->hasRole('super_admin'))
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                                <i data-lucide="shield-check" class="w-4 h-4 text-purple-300"></i>
                                <span>Pengguna & Role</span>
                            </a>
                        @endif
                        <a href="{{ route('admin.audit-logs.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="activity" class="w-4 h-4 text-gray-300"></i>
                            <span>Log Aktivitas</span>
                        </a>
                        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition-colors">
                            <i data-lucide="settings" class="w-4 h-4 text-gray-300"></i>
                            <span>Pengaturan Desa</span>
                        </a>
                    </div>
                </div>

            </nav>

            <!-- Footer Sidebar: Profil User Singkat -->
            <div class="p-4 border-t border-white/10 bg-black/20 flex items-center justify-between">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-village-accent text-village-dark font-heading font-bold flex items-center justify-center shrink-0 text-sm">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <span class="font-heading font-semibold text-xs text-white block truncate">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </span>
                        <span class="text-[10px] text-white/60 block truncate">
                            {{ auth()->user()->getRoleNames()->first() ?? 'Staff' }}
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-white/60 hover:text-rose-400 p-1.5 rounded-lg transition-colors" title="Keluar">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </aside>

        <!-- =========================================================
             2. AREA KONTEN UTAMA (Dengan Topbar Admin)
             ========================================================= -->
        <div class="flex-1 lg:pl-64 flex flex-col min-h-screen">

            <!-- Topbar Panel Admin -->
            <header class="h-20 bg-white border-b border-village-border sticky top-0 z-30 flex items-center justify-between px-4 sm:px-6 lg:px-8 shadow-sm">
                <!-- Kiri: Hamburger Toggle & Breadcrumb -->
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 text-village-dark hover:bg-gray-100 rounded-lg">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>

                    <div>
                        <h1 class="font-heading font-extrabold text-lg sm:text-xl text-village-primary leading-tight">
                            @yield('page_title', 'Dashboard Ringkasan')
                        </h1>
                        <nav class="flex items-center gap-1.5 text-xs text-village-muted mt-0.5">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-village-primary">Admin</a>
                            <span>/</span>
                            <span class="text-village-dark font-medium">@yield('page_title', 'Dashboard')</span>
                        </nav>
                    </div>
                </div>

                <!-- Kanan: Shortcut Website Publik & Notifikasi -->
                <div class="flex items-center gap-3">
                    <a
                        href="{{ url('/') }}"
                        target="_blank"
                        class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-village-primary bg-village-primary/10 hover:bg-village-primary hover:text-white px-3.5 py-2 rounded-xl transition-all"
                    >
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                        <span>Buka Website Publik</span>
                    </a>

                    <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>

                    <!-- Indikator User Login -->
                    <div class="flex items-center gap-2.5">
                        <div class="text-right hidden sm:block">
                            <span class="text-xs font-semibold text-village-dark block leading-none">
                                {{ auth()->user()->name ?? 'Administrator' }}
                            </span>
                            <span class="text-[10px] text-emerald-700 font-medium uppercase mt-0.5 inline-block">
                                ● Online
                            </span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Message Banner -->
            @if(session('success'))
                <div class="px-4 sm:px-6 lg:px-8 mt-6">
                    <div class="alert-success flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-2 text-sm font-medium">
                            <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">&times;</button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="px-4 sm:px-6 lg:px-8 mt-6">
                    <div class="alert-error flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-2 text-sm font-medium">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">&times;</button>
                    </div>
                </div>
            @endif

            <!-- Body Konten Halaman -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

            <!-- Sub-footer Admin -->
            <footer class="py-4 px-6 border-t border-village-border text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-village-muted bg-white">
                <span>Panel Pengelolaan Website Resmi Pemerintah Desa Kampung Baru</span>
                <span>Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})</span>
            </footer>
        </div>

    </div>

    <!-- Script Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
