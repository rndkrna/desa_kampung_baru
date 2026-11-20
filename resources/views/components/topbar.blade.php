@props(['profile' => $villageProfile ?? null])

<div class="bg-village-primary text-white text-xs border-b border-village-secondary/40 py-2 px-4 transition-colors">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-2">
        <!-- Informasi Alamat & Lokasi -->
        <div class="flex items-center gap-4 flex-wrap justify-center md:justify-start">
            <span class="inline-flex items-center gap-1.5 text-white/90">
                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-village-accent"></i>
                <span>
                    {{ $profile?->nama_desa ?? 'Desa Kampung Baru' }},
                    {{ $profile?->kecamatan ?? 'Kecamatan Makmur' }},
                    {{ $profile?->kabupaten ?? 'Kabupaten Sejahtera' }}
                </span>
            </span>
            <span class="hidden sm:inline-block text-white/40">|</span>
            <span class="hidden sm:inline-flex items-center gap-1.5 text-white/90">
                <i data-lucide="clock" class="w-3.5 h-3.5 text-village-accent"></i>
                <span>{{ $profile?->jam_pelayanan ?? 'Senin – Jumat: 08.00 – 15.00 WIB' }}</span>
            </span>
        </div>

        <!-- Kontak Cepat & Link Admin -->
        <div class="flex items-center gap-3">
            @if($profile?->telepon)
                <a href="tel:{{ $profile->telepon }}" class="inline-flex items-center gap-1 hover:text-village-accent transition-colors">
                    <i data-lucide="phone" class="w-3.5 h-3.5 text-village-accent"></i>
                    <span>{{ $profile->telepon }}</span>
                </a>
                <span class="text-white/40">•</span>
            @endif

            @if($profile?->whatsapp)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $profile->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-emerald-300 hover:text-white transition-colors">
                    <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                    <span>WhatsApp Resmi</span>
                </a>
                <span class="text-white/40">•</span>
            @endif

            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 text-village-accent hover:underline font-semibold">
                    <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                    <span>Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-white/80 hover:text-village-accent transition-colors">
                    <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                    <span>Masuk Staf</span>
                </a>
            @endauth
        </div>
    </div>
</div>
