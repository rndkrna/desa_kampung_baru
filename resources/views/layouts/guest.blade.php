<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Desa Kampung Baru') }} — Portal Masuk</title>

        <!-- Google Fonts: Poppins & Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-village-dark antialiased bg-gradient-to-br from-village-bg via-gray-50 to-emerald-50/40 min-h-screen selection:bg-village-accent selection:text-village-dark">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 sm:py-12">
            <div class="mb-4">
                <a href="{{ url('/') }}" class="inline-block transition-transform hover:scale-105 duration-200">
                    <x-application-logo class="w-20 h-20 object-contain drop-shadow-sm" />
                </a>
            </div>

            <div class="w-full sm:max-w-md bg-white border border-village-border/60 shadow-xl rounded-2xl p-6 sm:p-8 overflow-hidden">
                {{ $slot }}
            </div>

            <p class="text-xs text-gray-500 mt-6 text-center">
                &copy; {{ date('Y') }} Pemerintah Desa Kampung Baru, Singkil Utara, Aceh Singkil.
            </p>
        </div>
    </body>
</html>
