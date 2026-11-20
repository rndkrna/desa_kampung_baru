<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', ($villageProfile?->nama_desa ?? 'Desa Kampung Baru') . ' — Website Resmi Pemerintah Desa')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Pemerintah Desa Kampung Baru. Pusat informasi, transparansi APBDes, statistik kependudukan, dan pelayanan administrasi masyarakat.')">
    <meta name="author" content="Pemerintah Desa Kampung Baru">

    <!-- Open Graph Meta -->
    <meta property="og:title" content="@yield('title', 'Website Resmi Desa Kampung Baru')">
    <meta property="og:description" content="@yield('meta_description', 'Portal resmi pelayanan dan informasi publik Pemerintah Desa Kampung Baru.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Google Fonts: Poppins (Heading) & Inter (Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet & Swiper CSS via CDN untuk fleksibilitas -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Lucide Icons via CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @stack('styles')
</head>
<body class="font-sans antialiased bg-village-bg text-village-dark flex flex-col min-h-screen selection:bg-village-accent selection:text-village-dark">

    <!-- Aksesibilitas: Skip Link untuk Pengguna Keyboard & Pembaca Layar -->
    <a href="#main-content" class="skip-to-content">
        Lewati ke konten utama
    </a>

    <!-- Topbar Informasi Resmi -->
    <x-topbar />

    <!-- Navigasi Utama -->
    <x-navbar />

    <!-- Flash Message Notifikasi -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="alert-success flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">&times;</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="alert-error flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">&times;</button>
            </div>
        </div>
    @endif

    <!-- Area Konten Utama Halaman -->
    <main id="main-content" class="flex-grow">
        @if(isset($slot))
            {{ $slot }}
        @else
            @yield('content')
        @endif
    </main>

    <!-- Footer Lengkap -->
    <x-footer />

    <!-- Floating WhatsApp CTA (Akses Cepat Warga) -->
    @if($villageProfile?->whatsapp)
        <a
            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $villageProfile->whatsapp) }}?text={{ urlencode('Halo Pemerintah Desa Kampung Baru, saya ingin menanyakan informasi pelayanan.') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="fixed bottom-6 right-6 z-30 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full p-3.5 shadow-card-hover flex items-center justify-center transition-transform hover:scale-110 active:scale-95 group focus:outline-none focus:ring-4 focus:ring-emerald-300"
            aria-label="Hubungi WhatsApp Desa"
        >
            <i data-lucide="message-circle" class="w-7 h-7"></i>
            <span class="sr-only">Hubungi via WhatsApp</span>
        </a>
    @endif

    <!-- Inisialisasi Ikon Lucide -->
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
