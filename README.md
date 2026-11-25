# Website Resmi & Portal Pelayanan Desa Kampung Baru
**Kecamatan Singkil Utara, Kabupaten Aceh Singkil, Provinsi Aceh (24787)**

Portal digital modern terintegrasi untuk Pemerintah Desa Kampung Baru dengan moto *"Sekata Sepekat"*. Menghadirkan keterbukaan informasi publik, transparansi APBDes, statistik kependudukan, lapak UMKM warga, dan pelayanan administrasi kependudukan terpadu.

---

## 🔐 Kredensial Login Administrator

| Peran (Role) | Email | Password | Akses & Kewenangan |
|---|---|---|---|
| **Super Admin** | `admin@desakampungbaru.id` | `password` | Akses penuh seluruh modul (Profil, Berita, APBDes, Aparatur, Pengguna, Audit Log) |
| **Operator Layanan** | `operator@desakampungbaru.id` | `password` | Penanganan aspirasi warga, permohonan surat, dan rekap layanan |

> **Catatan:** Pada halaman login (`/login`), terdapat tombol **"Isi Otomatis"** untuk langsung mengisi kredensial Administrator dengan satu klik.

---

## 🚀 Panduan Menjalankan Sistem Lokal

### 1. Prasyarat
- PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `gd`/`imagick`, `intl`)
- Composer >= 2.5
- Node.js >= 18 & NPM
- MySQL / MariaDB

### 2. Langkah Instalasi
```bash
# Masuk ke direktori proyek
cd desa-kampung-baru

# Salin berkas lingkungan
cp .env.example .env

# Instal dependensi PHP & JS
composer install
npm install

# Buat database MySQL 'desa_kampung_baru', lalu migrasi & seeding
php artisan migrate --seed

# Buat simlink storage aset publik
php artisan storage:link

# Bangun aset frontend
npm run build

# Jalankan server pengembangan
php artisan serve
```

---

## 🗺️ Fitur Utama Portal

1. **Beranda & Profil Desa:**
   - Sambutan Kepala Desa, Sejarah, Visi & Misi, Struktur Organisasi Aparatur Desa.
   - Peta Interaktif Kantor Desa Kampung Baru di Ketapang Indah (`2.28051, 97.963135`).
2. **Layanan Publik:**
   - **Layanan Manual:** Panduan resmi 11 layanan kependudukan Disdukcapil Kab. Aceh Singkil & Desa Kampung Baru (KIA, Akta Lahir/Mati/Nikah/Cerai, KK, KTP-el, SKTT WNA, SKPWNI, Kutipan Kedua Akta, SKU, SKTM).
   - **Layanan Penduduk Tidak Tetap:** Formulir lapor diri penduduk pendatang dengan tiket `PTT-YYYYMM-XXXX`.
   - **Aspirasi Masyarakat:** Pengaduan & saran warga dengan pelacakan tiket `ASP-YYYYMM-XXXX`.
   - **Rekap Pelayanan:** Statistik transparansi permohonan layanan & form pencarian tiket publik.
3. **Lapak & Jasa Warga (UMKM):** Promosi produk hasil laut, kelapa sawit, kuliner khas Aceh Singkil dengan tombol WhatsApp langsung ke pedagang.
4. **Album Dokumentasi & Berita:** Galeri kegiatan desa beresolusi tinggi dengan Lightbox serta warta resmi gampong.
5. **Transparansi & Akuntabilitas:** Publikasi APBDes terperinci dan statistik kependudukan.
6. **Panel Admin & Keamanan:** Role & Permission (Spatie), Audit Trail, validasi MIME finfo, pembatasan upload dokumen pribadi.

---

## 📜 Lisensi
Dikembangkan untuk Pemerintah Desa Kampung Baru, Kecamatan Singkil Utara, Kabupaten Aceh Singkil.
