# 🧪 TESTING CHECKLIST — Pengujian Manual Browser & Antarmuka

Daftar skenario uji antarmuka (UI/UX) dan fungsionalitas browser untuk portal **Website Desa Kampung Baru**.

---

## 1. Pengujian Halaman Publik (Desktop & Mobile)

### A. Beranda (`/`)
- [ ] **Hero Carousel**: Banner bergerak otomatis (autoplay) setiap 5 detik dan berhenti sementara saat mouse diarahkan (hover).
- [ ] **Sticky Navbar**: Header tetap menempel di atas layar saat menggulir ke bawah (scroll), dengan bayangan tipis (`shadow-sm`).
- [ ] **Menu Dropdown Desktop**: Menu kategori profil atau layanan muncul dengan halus saat hover dan menghilang ketika cursor berpindah.
- [ ] **Drawer Menu Mobile**: Mengklik tombol hamburger di smartphone membuka navigasi samping dengan animasi transisi mulus dan tombol tutup yang jelas.
- [ ] **Animasi Angka Statistik**: Angka penduduk, kepala keluarga, dan wilayah menghitung naik (count-up animation) begitu section masuk viewport.
- [ ] **Widget APBDes Mini**: Progress bar persentase realisasi anggaran terisi proporsional dengan warna khas desa.
- [ ] **Peta Mini Balai Desa**: Leaflet map memuat tile OpenStreetMap, pin marker dapat diklik untuk membuka pop-up informasi kantor desa.

### B. Berita & Warta (`/berita` & `/berita/{slug}`)
- [ ] **Penyaringan Kategori**: Mengklik filter kategori (misal: "Pembangunan") hanya menampilkan berita sesuai kategori tersebut.
- [ ] **Pencarian Berita**: Mengetik kata kunci menampilkan berita yang cocok pada judul, ringkasan, atau isi.
- [ ] **Counter Pembaca (Views)**: Membuka halaman detail artikel menambah angka "dibaca" sebanyak 1 kali.
- [ ] **Sanitasi HTML**: Konten berita tidak merender tag skrip berbahaya (`<script>`), format teks tebal, miring, dan paragraf tampil rapi.
- [ ] **Berita Terkait**: Menampilkan 2–3 artikel lain dalam kategori yang relevan di bagian bawah.

### C. Galeri Dokumentasi (`/galeri` & `/galeri/{slug}`)
- [ ] **Grid Album**: Foto sampul setiap album dimuat dengan aspek rasio seragam dan penunjuk jumlah foto.
- [ ] **GLightbox / Lightbox**: Mengklik foto di dalam album membuka modal penampil gambar layar penuh dengan tombol navigasi Prev/Next dan tombol Escape untuk keluar.

### D. Aspirasi Warga (`/aspirasi` & `/aspirasi/cek`)
- [ ] **Pengiriman Form**: Mengisi form aspirasi menghasilkan nomor tiket referensi unik (format: `ASP-YYYYMM-XXXX`).
- [ ] **Pengecekan Status**: Memasukkan nomor referensi menampilkan status terkini (`Baru`, `Ditinjau`, `Diproses`, atau `Selesai`) beserta balasan resmi perangkat desa.
- [ ] **Rate Limiting**: Melakukan submit form lebih dari 5 kali berturut-turut dari IP yang sama diblokir dengan pesan throttling.

### E. Layanan Administrasi (`/layanan` & `/layanan/{slug}`)
- [ ] **Katalog Surat**: Daftar layanan surat keterangan tampil dengan ikon dan persyaratan jelas.
- [ ] **Form Permohonan Online**: Upload berkas (KTP/KK) dibatasi hanya format PDF atau gambar (JPG/PNG).
- [ ] **Privasi Data**: Nomor NIK warga tidak bocor ke publik dan tidak disimpan dalam URL query string.

### F. Kontak & Peta Kantor (`/kontak`)
- [ ] Peta Leaflet memuat koordinat kantor desa secara akurat.
- [ ] Tombol "Chat WhatsApp Resmi" membuka tautan `https://wa.me/...` dengan teks pembuka otomatis.

---

## 2. Pengujian Panel Admin (`/admin`)

### Kredensial Login Bawaan (Default):
* **Super Admin:**
  * **Email:** `admin@desakampungbaru.id`
  * **Password:** `password`
  * **Peran:** Akses penuh ke seluruh menu admin, profil desa, manajemen pengguna & audit log.
* **Operator Layanan:**
  * **Email:** `operator@desakampungbaru.id`
  * **Password:** `password`
  * **Peran:** Verifikasi dan penanganan layanan surat & aspirasi warga.

---

- [ ] **Autentikasi & Proteksi**: Rute `/admin/*` tidak dapat diakses tanpa login (otomatis diarahkan ke halaman `/login`).
- [ ] **Dashboard Overview**: Menampilkan kartu statistik ringkasan permohonan layanan, aspirasi warga, total berita, dan grafik tren.
- [ ] **Manajemen Berita**: CRUD berita, penggantian status Draft/Publish, upload foto utama, dan penghapusan soft-delete.
- [ ] **Manajemen Agenda**: CRUD agenda kegiatan desa dengan tanggal dan lokasi.
- [ ] **Manajemen Galeri**: Pembuatan album dan upload multi-foto.
- [ ] **Manajemen Aparatur**: Pengaturan foto, nama, jabatan, dan urutan tampil pejabat desa.
- [ ] **Log Aktivitas (Audit Trail)**: Setiap aksi admin (tambah berita, ubah status aspirasi, download berkas) tercatat otomatis di menu Log Aktivitas dengan rekaman waktu dan IP Address.
- [ ] **Manajemen Pengguna**: Admin tidak dapat menghapus akunnya sendiri (proteksi self-deletion).
