@extends('layouts.admin')

@section('title', 'Kelola Profil & Identitas Desa')
@section('page_title', 'Profil & Identitas Desa')

@section('content')
<div class="space-y-6" x-data="{
    activeTab: 'identitas',
    logoPreview: '{{ $profile->logo_url }}',
    kantorPreview: '{{ $profile->foto_kantor_url }}',
    kadesPreview: '{{ $profile->foto_kades_url }}',
    lat: '{{ $profile->latitude ?? -6.8286 }}',
    lng: '{{ $profile->longitude ?? 108.3126 }}',
    zoom: '{{ $profile->zoom_level ?? 15 }}',
    mapInitialized: false,
    initMap() {
        if (this.mapInitialized) return;
        this.$nextTick(() => {
            const mapContainer = document.getElementById('leaflet-profile-map');
            if (!mapContainer) return;

            const map = L.map('leaflet-profile-map').setView([parseFloat(this.lat), parseFloat(this.lng)], parseInt(this.zoom));
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const marker = L.marker([parseFloat(this.lat), parseFloat(this.lng)], {
                draggable: true
            }).addTo(map);

            marker.on('dragend', (e) => {
                const pos = marker.getLatLng();
                this.lat = pos.lat.toFixed(7);
                this.lng = pos.lng.toFixed(7);
            });

            map.on('click', (e) => {
                marker.setLatLng(e.latlng);
                this.lat = e.latlng.lat.toFixed(7);
                this.lng = e.latlng.lng.toFixed(7);
            });

            this.mapInitialized = true;
            setTimeout(() => map.invalidateSize(), 300);
        });
    }
}">
    <!-- Header Aksi & Keterangan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading font-extrabold text-xl text-village-primary">
                Identitas Resmi & Master Data Desa
            </h2>
            <p class="text-xs text-village-muted mt-0.5">
                Konfigurasi profil desa, visi misi, kontak kantor, sambutan kepala desa, serta titik koordinat GPS.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('profile.index') }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white border border-village-border text-village-dark hover:bg-village-bg text-xs font-semibold rounded-xl transition-colors">
                <i data-lucide="external-link" class="w-3.5 h-3.5 text-blue-600"></i>
                <span>Lihat Profil di Portal</span>
            </a>
        </div>
    </div>

    <!-- Alert Sukses / Error -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
            <div class="flex items-center gap-2 mb-2 font-bold">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                <span>Terdapat kesalahan validasi formulir:</span>
            </div>
            <ul class="list-disc list-inside space-y-1 text-red-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulir Profil Master (Satu Tombol Simpan untuk Semua Field) -->
    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Tab Navigasi Alpine.js -->
        <div class="bg-white rounded-2xl border border-village-border p-2 shadow-xs mb-6 overflow-x-auto">
            <nav class="flex items-center gap-1 min-w-max">
                <button type="button" 
                        @click="activeTab = 'identitas'"
                        :class="activeTab === 'identitas' ? 'bg-village-primary text-white font-bold' : 'text-village-muted hover:text-village-dark hover:bg-village-bg'"
                        class="px-4 py-2 rounded-xl text-xs transition-colors flex items-center gap-2">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    <span>Identitas Desa</span>
                </button>

                <button type="button" 
                        @click="activeTab = 'visi_misi'"
                        :class="activeTab === 'visi_misi' ? 'bg-village-primary text-white font-bold' : 'text-village-muted hover:text-village-dark hover:bg-village-bg'"
                        class="px-4 py-2 rounded-xl text-xs transition-colors flex items-center gap-2">
                    <i data-lucide="target" class="w-3.5 h-3.5"></i>
                    <span>Visi & Misi</span>
                </button>

                <button type="button" 
                        @click="activeTab = 'sejarah'"
                        :class="activeTab === 'sejarah' ? 'bg-village-primary text-white font-bold' : 'text-village-muted hover:text-village-dark hover:bg-village-bg'"
                        class="px-4 py-2 rounded-xl text-xs transition-colors flex items-center gap-2">
                    <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
                    <span>Sejarah & Geografis</span>
                </button>

                <button type="button" 
                        @click="activeTab = 'potensi'"
                        :class="activeTab === 'potensi' ? 'bg-village-primary text-white font-bold' : 'text-village-muted hover:text-village-dark hover:bg-village-bg'"
                        class="px-4 py-2 rounded-xl text-xs transition-colors flex items-center gap-2">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                    <span>Potensi & Program</span>
                </button>

                <button type="button" 
                        @click="activeTab = 'kades'"
                        :class="activeTab === 'kades' ? 'bg-village-primary text-white font-bold' : 'text-village-muted hover:text-village-dark hover:bg-village-bg'"
                        class="px-4 py-2 rounded-xl text-xs transition-colors flex items-center gap-2">
                    <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                    <span>Kepala Desa & Sambutan</span>
                </button>

                <button type="button" 
                        @click="activeTab = 'kontak'"
                        :class="activeTab === 'kontak' ? 'bg-village-primary text-white font-bold' : 'text-village-muted hover:text-village-dark hover:bg-village-bg'"
                        class="px-4 py-2 rounded-xl text-xs transition-colors flex items-center gap-2">
                    <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                    <span>Kontak & Jam Layanan</span>
                </button>

                <button type="button" 
                        @click="activeTab = 'peta'; initMap();"
                        :class="activeTab === 'peta' ? 'bg-village-primary text-white font-bold' : 'text-village-muted hover:text-village-dark hover:bg-village-bg'"
                        class="px-4 py-2 rounded-xl text-xs transition-colors flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                    <span>Peta Lokasi Kantor</span>
                </button>

                <button type="button" 
                        @click="activeTab = 'berkas'"
                        :class="activeTab === 'berkas' ? 'bg-village-primary text-white font-bold' : 'text-village-muted hover:text-village-dark hover:bg-village-bg'"
                        class="px-4 py-2 rounded-xl text-xs transition-colors flex items-center gap-2">
                    <i data-lucide="image" class="w-3.5 h-3.5"></i>
                    <span>Logo & Foto Kantor</span>
                </button>
            </nav>
        </div>

        <!-- Konten Setiap Tab -->
        <div class="bg-white rounded-2xl border border-village-border p-6 shadow-xs space-y-6">
            
            <!-- TAB 1: IDENTITAS DESA -->
            <div x-show="activeTab === 'identitas'" class="space-y-4">
                <h3 class="font-heading font-bold text-sm text-village-primary pb-2 border-b border-village-border flex items-center gap-2">
                    <i data-lucide="building-2" class="w-4 h-4 text-village-secondary"></i>
                    <span>Data Wilayah Administrasi Pemerintahan</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">Nama Desa <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_desa" value="{{ old('nama_desa', $profile->nama_desa) }}" required class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">Kecamatan <span class="text-red-500">*</span></label>
                        <input type="text" name="kecamatan" value="{{ old('kecamatan', $profile->kecamatan) }}" required class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">Kabupaten <span class="text-red-500">*</span></label>
                        <input type="text" name="kabupaten" value="{{ old('kabupaten', $profile->kabupaten) }}" required class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">Provinsi <span class="text-red-500">*</span></label>
                        <input type="text" name="provinsi" value="{{ old('provinsi', $profile->provinsi) }}" required class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">Kode Pos <span class="text-red-500">*</span></label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos', $profile->kode_pos) }}" required class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">Alamat Kantor Desa <span class="text-red-500">*</span></label>
                        <input type="text" name="alamat_kantor" value="{{ old('alamat_kantor', $profile->alamat_kantor) }}" required class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>
                </div>
            </div>

            <!-- TAB 2: VISI & MISI -->
            <div x-show="activeTab === 'visi_misi'" class="space-y-4" style="display: none;">
                <h3 class="font-heading font-bold text-sm text-village-primary pb-2 border-b border-village-border flex items-center gap-2">
                    <i data-lucide="target" class="w-4 h-4 text-village-secondary"></i>
                    <span>Visi & Misi Pembangunan Desa</span>
                </h3>

                <div>
                    <label class="block text-xs font-bold text-village-dark mb-1">Visi Desa</label>
                    <textarea name="visi" rows="3" placeholder="Contoh: Terwujudnya Desa Kampung Baru yang Maju, Mandiri, Berakhlak, dan Sejahtera..." class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent leading-relaxed">{{ old('visi', \App\Helpers\HtmlSanitizer::toPlainText($profile->visi)) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-village-dark mb-1">Misi Desa (Satu poin per baris, awali dengan tanda - atau nomor 1.)</label>
                    <textarea name="misi" rows="6" placeholder="1. Meningkatkan kualitas tata kelola pemerintahan desa yang transparan...&#10;2. Mengoptimalkan potensi pertanian dan UMKM warga..." class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent leading-relaxed">{{ old('misi', \App\Helpers\HtmlSanitizer::toPlainText($profile->misi)) }}</textarea>
                </div>
            </div>

            <!-- TAB 3: SEJARAH & GEOGRAFIS -->
            <div x-show="activeTab === 'sejarah'" class="space-y-4" style="display: none;">
                <h3 class="font-heading font-bold text-sm text-village-primary pb-2 border-b border-village-border flex items-center gap-2">
                    <i data-lucide="book-open" class="w-4 h-4 text-village-secondary"></i>
                    <span>Sejarah & Kondisi Geografis Desa</span>
                </h3>

                <div>
                    <label class="block text-xs font-bold text-village-dark mb-1">Sejarah Singkat Berdirinya Desa</label>
                    <textarea name="sejarah" rows="6" placeholder="Tuliskan asal-usul nama desa, para sesepuh perintis, dan momentum bersejarah desa..." class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent leading-relaxed">{{ old('sejarah', \App\Helpers\HtmlSanitizer::toPlainText($profile->sejarah)) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-village-dark mb-1">Kondisi Geografis & Batas Wilayah</label>
                    <textarea name="kondisi_geografis" rows="5" placeholder="Batas Utara, Selatan, Timur, Barat, luas wilayah pertanian, pemukiman, dan sungai..." class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent leading-relaxed">{{ old('kondisi_geografis', \App\Helpers\HtmlSanitizer::toPlainText($profile->kondisi_geografis)) }}</textarea>
                </div>
            </div>

            <!-- TAB 4: POTENSI & PROGRAM -->
            <div x-show="activeTab === 'potensi'" class="space-y-4" style="display: none;">
                <h3 class="font-heading font-bold text-sm text-village-primary pb-2 border-b border-village-border flex items-center gap-2">
                    <i data-lucide="trending-up" class="w-4 h-4 text-village-secondary"></i>
                    <span>Potensi Unggulan & Program Kerja</span>
                </h3>

                <div>
                    <label class="block text-xs font-bold text-village-dark mb-1">Potensi Desa (Pertanian, Wisata, Kerajinan)</label>
                    <textarea name="potensi_desa" rows="5" placeholder="Jelaskan keunggulan komoditas lokal, lahan persawahan irigasi teknis, sentra UMKM..." class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent leading-relaxed">{{ old('potensi_desa', \App\Helpers\HtmlSanitizer::toPlainText($profile->potensi_desa)) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-village-dark mb-1">Program Kerja Prioritas</label>
                    <textarea name="program_kerja" rows="5" placeholder="Program unggulan desa dalam 5 tahun masa jabatan..." class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent leading-relaxed">{{ old('program_kerja', \App\Helpers\HtmlSanitizer::toPlainText($profile->program_kerja)) }}</textarea>
                </div>
            </div>

            <!-- TAB 5: KEPALA DESA & SAMBUTAN -->
            <div x-show="activeTab === 'kades'" class="space-y-4" style="display: none;">
                <h3 class="font-heading font-bold text-sm text-village-primary pb-2 border-b border-village-border flex items-center gap-2">
                    <i data-lucide="user-check" class="w-4 h-4 text-village-secondary"></i>
                    <span>Data Kepala Desa & Sambutan Resmi</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-start">
                    <div class="sm:col-span-2 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-village-dark mb-1">Nama Lengkap Kepala Desa</label>
                            <input type="text" name="nama_kades" value="{{ old('nama_kades', $profile->nama_kades) }}" placeholder="Contoh: H. Agus Supriyadi, S.Sos." class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-village-dark mb-1">Teks Sambutan Kepala Desa</label>
                            <textarea name="sambutan_kades" rows="7" placeholder="Kata sambutan kepada seluruh warga dan pengunjung portal resmi Desa Kampung Baru..." class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent leading-relaxed">{{ old('sambutan_kades', \App\Helpers\HtmlSanitizer::toPlainText($profile->sambutan_kades)) }}</textarea>
                        </div>
                    </div>

                    <div class="p-4 bg-village-bg/60 rounded-xl border border-village-border text-center space-y-3">
                        <label class="block text-xs font-bold text-village-dark">Foto Kepala Desa</label>
                        <div class="w-32 h-40 mx-auto rounded-xl bg-gray-200 overflow-hidden border border-village-border shadow-xs">
                            <template x-if="kadesPreview">
                                <img :src="kadesPreview" alt="Kades" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!kadesPreview">
                                <div class="w-full h-full flex items-center justify-center text-village-muted">
                                    <i data-lucide="user" class="w-10 h-10"></i>
                                </div>
                            </template>
                        </div>
                        <input type="file" 
                               name="foto_kades" 
                               accept="image/jpeg,image/png,image/webp"
                               @change="const f = $el.files[0]; if(f) kadesPreview = URL.createObjectURL(f)"
                               class="text-[10px] text-village-muted file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:bg-village-primary file:text-white cursor-pointer w-full">
                    </div>
                </div>
            </div>

            <!-- TAB 6: KONTAK & JAM LAYANAN -->
            <div x-show="activeTab === 'kontak'" class="space-y-4" style="display: none;">
                <h3 class="font-heading font-bold text-sm text-village-primary pb-2 border-b border-village-border flex items-center gap-2">
                    <i data-lucide="phone-call" class="w-4 h-4 text-village-secondary"></i>
                    <span>Kontak Pelayanan & Jam Kerja Kantor</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">Nomor Telepon Kantor</label>
                        <input type="text" name="telepon" value="{{ old('telepon', $profile->telepon) }}" placeholder="0821-xxxx-xxxx" class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">Nomor WhatsApp Pengaduan/Pelayanan</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp) }}" placeholder="0821-xxxx-xxxx" class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">Email Resmi Desa</label>
                        <input type="email" name="email" value="{{ old('email', $profile->email) }}" placeholder="pemdes@desakampungbaru.com" class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-village-dark mb-1">Jam Operasional Pelayanan</label>
                        <input type="text" name="jam_pelayanan" value="{{ old('jam_pelayanan', $profile->jam_pelayanan) }}" placeholder="Senin - Jumat: 08:00 - 15:00 WIB" class="w-full text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    </div>
                </div>
            </div>

            <!-- TAB 7: PETA LOKASI KANTOR -->
            <div x-show="activeTab === 'peta'" class="space-y-4" style="display: none;">
                <h3 class="font-heading font-bold text-sm text-village-primary pb-2 border-b border-village-border flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-4 h-4 text-village-secondary"></i>
                    <span>Titik Koordinat GPS Kantor Desa</span>
                </h3>

                <p class="text-xs text-village-muted">
                    Klik pada peta atau geser penanda (marker) untuk menentukan lokasi tepat Balai Desa.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-village-dark mb-1">Latitude</label>
                        <input type="text" name="latitude" x-model="lat" class="w-full text-xs rounded-xl border-village-border font-mono">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-village-dark mb-1">Longitude</label>
                        <input type="text" name="longitude" x-model="lng" class="w-full text-xs rounded-xl border-village-border font-mono">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-village-dark mb-1">Tingkat Zoom Peta</label>
                        <input type="number" name="zoom_level" x-model="zoom" min="10" max="18" class="w-full text-xs rounded-xl border-village-border">
                    </div>
                </div>

                <div id="leaflet-profile-map" class="w-full h-80 rounded-2xl border border-village-border overflow-hidden z-10"></div>
            </div>

            <!-- TAB 8: LOGO & FOTO KANTOR -->
            <div x-show="activeTab === 'berkas'" class="space-y-6" style="display: none;">
                <h3 class="font-heading font-bold text-sm text-village-primary pb-2 border-b border-village-border flex items-center gap-2">
                    <i data-lucide="image" class="w-4 h-4 text-village-secondary"></i>
                    <span>Logo Resmi & Foto Balai Desa</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Logo Desa -->
                    <div class="p-4 bg-village-bg/60 rounded-2xl border border-village-border space-y-3">
                        <label class="block text-xs font-bold text-village-dark">Logo Resmi Desa</label>
                        <div class="w-24 h-24 rounded-2xl bg-white border border-village-border p-2 flex items-center justify-center overflow-hidden">
                            <img :src="logoPreview" alt="Logo" class="max-w-full max-h-full object-contain">
                        </div>
                        <input type="file" 
                               name="logo" 
                               accept="image/jpeg,image/png,image/webp"
                               @change="const f = $el.files[0]; if(f) logoPreview = URL.createObjectURL(f)"
                               class="text-xs text-village-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:bg-village-primary file:text-white cursor-pointer w-full">
                    </div>

                    <!-- Foto Kantor Desa -->
                    <div class="p-4 bg-village-bg/60 rounded-2xl border border-village-border space-y-3">
                        <label class="block text-xs font-bold text-village-dark">Foto Tampak Depan Kantor Desa</label>
                        <div class="w-full h-28 rounded-2xl bg-white border border-village-border overflow-hidden">
                            <template x-if="kantorPreview">
                                <img :src="kantorPreview" alt="Kantor" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!kantorPreview">
                                <div class="w-full h-full flex items-center justify-center text-village-muted text-xs">Belum ada foto kantor</div>
                            </template>
                        </div>
                        <input type="file" 
                               name="foto_kantor" 
                               accept="image/jpeg,image/png,image/webp"
                               @change="const f = $el.files[0]; if(f) kantorPreview = URL.createObjectURL(f)"
                               class="text-xs text-village-muted file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:bg-village-primary file:text-white cursor-pointer w-full">
                    </div>
                </div>
            </div>

        </div>

        <!-- Tombol Simpan Sticky di Bawah -->
        <div class="sticky bottom-4 z-20 mt-6 bg-white/95 backdrop-blur-md p-4 rounded-2xl border border-village-border shadow-lg flex items-center justify-between">
            <span class="text-xs text-village-muted">
                Perubahan pada seluruh tab akan disimpan secara bersamaan.
            </span>
            <button type="submit" 
                    class="px-6 py-2.5 bg-village-primary hover:bg-village-secondary text-white text-xs font-bold rounded-xl shadow-sm transition-colors flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Simpan Semua Perubahan</span>
            </button>
        </div>
    </form>
</div>
@endsection
