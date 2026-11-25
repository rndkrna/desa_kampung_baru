# 📋 CHECKLIST LAUNCH — Portal Website Desa Kampung Baru

Dokumen daftar periksa wajib sebelum website Pemerintah Desa Kampung Baru di-deploy dan dibuka untuk publik (Production Environment).

---

## 1. Keamanan & Konfigurasi Lingkungan (`.env`)
- [x] **APP_ENV**: Diatur ke `production` (bukan `local`).
- [x] **APP_DEBUG**: Diatur ke `false` (mencegah kebocoran stack trace dan kredensial sensitif saat terjadi exception).
- [x] **APP_KEY**: Kunci aplikasi ter-generate acak (`php artisan key:generate`).
- [x] **APP_URL**: Diisi domain resmi HTTPS desa (contoh: `https://desakampungbaru.id` atau `https://kampungbaru.desa.id`).
- [x] **File `.env`**: Terdaftar di `.gitignore` dan **TIDAK PERNAH** ter-commit ke repositori Git publik maupun privat.
- [x] **Database Credentials**: Akun database MySQL memiliki password kuat dan hak akses terisolasi hanya pada skema `desa_kampung_baru`.
- [x] **File Upload Security**:
  - `FileUploadValidator` memeriksa tipe MIME riil menggunakan `finfo` PHP.
  - Whitelist: `image/jpeg`, `image/png`, `image/webp`, `application/pdf`.
  - Berkas privat warga disimpan pada disk `private` (`storage/app/private/`), rute privat dilindungi autentikasi dan audit log.
- [x] **Security Headers**:
  - `X-Frame-Options: SAMEORIGIN` aktif melawan Clickjacking.
  - `X-Content-Type-Options: nosniff` aktif melawan MIME-sniffing.
  - `Referrer-Policy: strict-origin-when-cross-origin` aktif.
  - `Content-Security-Policy (CSP)` aktif.
- [x] **Rate Limiting**:
  - Endpoint publik POST Aspirasi dibatasi `5,60` (5 kiriman per jam).
  - Proteksi anti-spam dan form botting.

---

## 2. Integritas Data & CMS
- [x] **Data Profil Desa**:
  - Nama desa, alamat kantor, kontak telepon, email, jam operasional sudah sesuai dokumen resmi.
  - Visi, misi, sejarah, potensi desa terisi data riil (bukan teks lorem ipsum dummy).
  - Koordinat Balai Desa (Latitude, Longitude) akurat untuk Leaflet & Google Maps.
- [x] **Data Pejabat & Aparatur**:
  - Foto dan nama Kepala Desa beserta jajaran perangkat desa aktif sudah valid.
- [x] **Transparansi Keuangan (APBDes)**:
  - Anggaran pendapatan, belanja, pembiayaan, dan realisasi persentase tahun berjalan sudah diverifikasi bendahara desa.
  - Berkas PDF laporan APBDes dapat diunduh dan terbaca jelas oleh masyarakat.
- [x] **Statistik Kependudukan**:
  - Angka total penduduk, jumlah KK, pembagian laki-laki/perempuan, data usia, pendidikan, dan pekerjaan valid.
- [x] **Layanan Administrasi**:
  - Persyaratan permohonan surat keterangan domisili, usaha, dan administrasi lainnya sudah sesuai SOP desa.

---

## 3. Server & Storage
- [x] **Storage Link Symlink**:
  - Menjalankan `php artisan storage:link` sehingga direktori `storage/app/public` terhubung ke `public/storage`.
- [x] **Izin Berkas (File Permissions)**:
  - Direktori `storage/` dan `bootstrap/cache/` memiliki izin tulis untuk user web server (misal: `www-data` atau `nginx`):
    ```bash
    chown -R www-data:www-data storage bootstrap/cache
    chmod -R 775 storage bootstrap/cache
    ```
- [x] **Optimasi Cache Produksi**:
  - `php artisan config:cache`
  - `php artisan route:cache`
  - `php artisan view:cache`
  - `php artisan event:cache`
- [x] **Asset Bundling**:
  - Menjalankan `npm run build` untuk menghasilkan bundle minified CSS dan JS di direktori `public/build/`.

---

## 4. Aksesibilitas & Tampilan Responsif (WCAG 2.1 AA)
- [x] **Mobile First**: Responsif diuji pada viewport Smartphone (360px - 414px), Tablet (768px - 1024px), dan Desktop (1280px+).
- [x] **Kontras Warna**: Teks warna `#174B3A` (village-primary), `#2E7658` (secondary), dan `#D6A84B` (accent) memenuhi rasio kontras teks minimal 4.5:1 terhadap latar putih/abu-abu terang.
- [x] **Prefers Reduced Motion**: Animasi transisi menghormati pengaturan OS pengguna (`motion-reduce`).
- [x] **Alt Text**: Semua elemen `<img>` memiliki atribut `alt` deskriptif untuk pembaca layar (screen reader).
- [x] **Peta & Diagram**: Peta Leaflet dan grafik Chart.js merender dengan sempurna tanpa error konsol JavaScript.

---

## 5. Backup & Pemulihan (Disaster Recovery)
- [ ] Jadwalkan cron backup database MySQL harian via `mysqldump` ke lokasi penyimpanan terpisah/cloud object storage.
- [ ] Cadangkan berkas lampiran warga (`storage/app/private/` dan `storage/app/public/`) secara berkala.
