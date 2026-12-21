# Panduan Fitur Website Resmi Desa Kampung Baru

Dokumen ini berisi panduan penggunaan seluruh fitur pada website **Desa Kampung Baru** (`desakampungbaru.com`), baik untuk pengunjung/masyarakat (halaman publik) maupun operator/admin desa (dashboard admin).

---

## 1. Fitur Halaman Publik (Masyarakat)

1. **Beranda (`/`)**
   - Menampilkan hero slider desa, akses cepat informasi desa, ringkasan statistik kependudukan, berita terbaru, agenda kegiatan, sambutan Kepala Desa, lapak UMKM warga, dan ringkasan transparansi APBDes.
2. **Profil Desa (`/profil`)**
   - Berisi sejarah desa, visi dan misi, kondisi geografis, batas wilayah, serta peta lokasi desa.
3. **Pemerintahan Desa (`/pemerintahan`)**
   - Menampilkan struktur organisasi dan daftar foto Kepala Desa, Perangkat Desa, BPD, LPM, PKK, serta Kepala Dusun / Pengurus Dusun.
4. **Statistik Desa (`/statistik`)**
   - Menampilkan grafik dan data demografi penduduk (total penduduk, kepala keluarga, jenis kelamin, kelompok usia, pendidikan, pekerjaan, dan agama).
5. **Transparansi APBDes (`/transparansi`)**
   - Daftar laporan APBDes per tahun anggaran beserta rincian pendapatan, belanja, pembiayaan, persentase realisasi, grafik visualisasi (batang & donat), serta unduhan dokumen PDF.
6. **Layanan Administrasi & Surat Online (`/layanan`, `/layanan-manual`, `/penduduk-tidak-tetap`, `/rekap-layanan`)**
   - Informasi persyaratan layanan manual dan pengajuan surat secara daring.
   - Pengajuan layanan **Penduduk Tidak Tetap** beserta unggah berkas pendukung.
   - **Cek Status Tiket** di halaman `/rekap-layanan` menggunakan nomor tiket permohonan.
7. **Berita & Pengumuman (`/berita`)**
   - Daftar berita, artikel kegiatan, dan pengumuman resmi desa lengkap dengan kategori dan pencarian.
8. **Galeri Foto (`/galeri`)**
   - Album dokumentasi kegiatan desa.
9. **Lapak & Jasa Warga / UMKM (`/lapak`)**
   - Katalog produk usaha mikro dan jasa milik warga desa beserta kontak penjual.
10. **Agenda Kegiatan (`/agenda`)**
    - Jadwal kegiatan desa yang akan datang maupun yang telah terlaksana.
11. **Aspirasi & Pengaduan Masyarakat (`/aspirasi`, `/aspirasi/cek`)**
    - Formulir penyampaian aspirasi, saran, atau pengaduan warga dengan nomor referensi untuk memantau status tindak lanjut.
12. **Kontak & Lokasi (`/kontak`)**
    - Alamat kantor desa, jam pelayanan, nomor telepon/WhatsApp, email, dan peta lokasi.

---

## 2. Fitur Dashboard Admin (`/admin`)

> Akses dashboard melalui `/login` menggunakan akun **Super Admin** atau **Operator**.

1. **Dashboard Utama (`/admin/dashboard`)**
   - Ringkasan jumlah berita, permohonan layanan, aspirasi masuk, serta aktivitas terbaru.
2. **Profil Desa (`/admin/profile`)**
   - Mengubah nama desa, sejarah, visi-misi, alamat, kontak, logo desa, serta gambar hero.
3. **Pemerintahan & Perangkat Desa (`/admin/officials`)**
   - Tambah, edit, hapus, dan atur urutan tampil **Kepala Desa**, **Perangkat Desa**, **BPD**, **LPM**, **PKK**, dan **Pengurus Dusun**.
   - Nama Kepala Desa yang aktif otomatis digunakan pada tanda tangan cetak surat pengantar.
4. **Statistik Penduduk (`/admin/statistics`)**
   - Kelola data kependudukan per periode, termasuk **Import & Export CSV** untuk mempermudah pembaruan data massal.
5. **Laporan APBDes (`/admin/budget`)**
   - Tambah, edit, publikasikan/arsipkan laporan APBDes per tahun anggaran (input nominal otomatis terformat dengan pemisah titik ribuan).
   - Mendukung **Export PDF** laporan APBDes.
6. **Pengajuan Surat & Layanan (`/admin/service-requests`)**
   - Melihat daftar permohonan masuk, memeriksa berkas lampiran, memperbarui status permohonan, dan memberikan catatan operator.
   - **Cetak Surat (PDF)**: Mencetak surat pengantar resmi dengan kop Pemerintah Desa Kampung Baru, data pemohon, nomor tiket, dan tanda tangan Kepala Desa aktif.
7. **Kelola Jenis Layanan (`/admin/services`)**
   - Menambah, mengubah, dan menonaktifkan jenis layanan administrasi beserta persyaratannya.
8. **Berita & Kategori (`/admin/news`, `/admin/news-categories`)**
   - Membuat, mengedit, mempublikasikan/mengarsipkan, dan menghapus berita serta kategori berita.
9. **Galeri (`/admin/galleries`)**
   - Membuat album dan mengunggah foto dokumentasi kegiatan desa (maksimal ukuran foto 2 MB).
10. **Agenda Kegiatan (`/admin/events`)**
    - Mengelola jadwal kegiatan desa.
11. **Lapak UMKM Warga (`/admin/market`)**
    - Mengelola daftar produk dan jasa warga.
12. **Aspirasi Masyarakat (`/admin/aspirations`)**
    - Melihat pesan/laporan warga dan memberikan tanggapan resmi.
13. **Manajemen Pengguna & Audit Log (`/admin/users`, `/admin/audit-logs`)** *(Khusus Super Admin)*
    - Mengelola akun admin/operator dan memantau riwayat aktivitas sistem.

---

## 3. Catatan Penting untuk Operator

- **Ukuran Upload Gambar**: Maksimal **2 MB** per file (format JPG, PNG, atau WEBP).
- **Keamanan Akun**: Selalu gunakan tombol **Keluar (Logout)** setelah selesai menggunakan dashboard admin di komputer bersama.
- **SEO & Pencarian Google**: Sitemap tersedia otomatis di `/sitemap.xml`.
