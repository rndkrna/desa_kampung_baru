# Buku Panduan Penggunaan Sistem Informasi & Pelayanan Publik
**Website Resmi Pemerintah Desa Kampung Baru (`desakampungbaru.com`)**

---

## 1. Deskripsi Sistem

### 1.1 Tentang Sistem
**Portal Resmi Pemerintah Desa Kampung Baru** adalah platform digital berbasis web yang dirancang untuk menjadi pusat informasi publik, transparansi anggaran, dokumentasi kegiatan, promosi UMKM warga, serta pelayanan administrasi desa secara daring (*online*).

Sistem ini terbagi menjadi dua bagian utama:
1. **Portal Publik (`https://desakampungbaru.com`)**: Halaman yang dapat diakses bebas oleh masyarakat untuk membaca berita, melihat profil & aparatur desa, memantau statistik penduduk & APBDes, mengajukan surat/layanan, serta menyampaikan aspirasi.
2. **Dashboard Admin (`https://desakampungbaru.com/portal-masuk-desa`)**: Panel pengelolaan internal bagi perangkat/operator desa untuk memproses permohonan warga dan memperbarui seluruh konten website.

### 1.2 Peran Pengguna (Role)
- **Masyarakat / Pengunjung Publik**: Mengakses informasi desa, mengajukan permohonan layanan/surat, mengecek status tiket, dan mengirim aspirasi/pengaduan.
- **Operator Desa**: Mengelola konten harian (berita, galeri, agenda, UMKM, profil, aparatur, statistik, APBDes) serta memproses pengajuan surat dan aspirasi masyarakat.
- **Super Admin**: Memiliki seluruh hak akses Operator ditambah pengelolaan **Akun Pengguna (`/admin/users`)** dan pemantauan **Audit Log (`/admin/audit-logs`)**.

---

## 2. Alur Penggunaan Sistem (Workflow Utama)

### 2.1 Alur Pelayanan Surat & Administrasi Online
1. **Warga** membuka menu **Layanan** (`/layanan` atau `/penduduk-tidak-tetap`), memilih jenis layanan, mengisi formulir, dan mengunggah berkas persyaratan.
2. **Sistem** menerbitkan **Nomor Tiket** unik kepada warga sebagai bukti pengajuan.
3. **Operator/Admin** membuka menu **Pengajuan Surat** (`/admin/service-requests`) di Dashboard Admin, memeriksa data & berkas lampiran, lalu memperbarui status (*Menunggu* → *Diproses* → *Selesai* / *Ditolak*) beserta catatan petugas.
4. **Admin** mengklik tombol **Cetak Surat (PDF)** pada halaman detail permohonan untuk mencetak surat pengantar resmi lengkap dengan kop desa, data pemohon, nomor tiket, dan tanda tangan **Kepala Desa yang menjabat**.
5. **Warga** dapat memantau perkembangan permohonan kapan saja melalui halaman **Rekap Layanan** (`/rekap-layanan`) dengan memasukkan Nomor Tiket.

### 2.2 Alur Aspirasi & Pengaduan Masyarakat
1. **Warga** membuka menu **Aspirasi Masyarakat** (`/aspirasi`), mengisi pesan/laporan, lalu mengirimkannya.
2. **Sistem** memberikan **Kode Referensi** kepada warga.
3. **Operator/Admin** membuka menu **Aspirasi Masyarakat** (`/admin/aspirations`), membaca laporan, dan menuliskan **Tanggapan Resmi** serta mengubah status tindak lanjut.
4. **Warga** mengecek balasan resmi desa di halaman `/aspirasi/cek` menggunakan Kode Referensi.

### 2.3 Alur Publikasi Konten & Transparansi
1. **Operator/Admin** menginput atau memperbarui data (Berita, Galeri, Agenda, Lapak UMKM, Profil, Perangkat Desa, Statistik, atau APBDes) melalui Dashboard Admin.
2. Data yang berstatus **Aktif / Dipublikasikan** akan langsung tampil secara otomatis di halaman publik website desa.

---

## 3. Cara Masuk (Login) & Keluar (Logout) Admin

### Login ke Dashboard Admin
1. Buka browser (Chrome / Edge / HP) dan kunjungi:  
   `https://desakampungbaru.com/portal-masuk-desa`
2. Masukkan **Email** dan **Kata Sandi** akun admin/operator yang sudah terdaftar.
3. Klik tombol **Masuk** untuk menuju halaman **Dashboard Admin**.

### Logout (Keluar)
1. Setelah selesai bekerja, klik ikon/nama akun Anda di pojok kanan atas atau menu **Keluar** di sidebar.
2. **Penting:** Selalu lakukan *Logout* jika menggunakan komputer kantor atau perangkat bersama.

---

## 4. Panduan Lengkap Fitur Dashboard Admin

### 4.1 Dashboard Utama (`/admin/dashboard`)
Menampilkan ringkasan jumlah berita, permohonan layanan masuk, aspirasi masyarakat, serta pintasan cepat menuju menu pengelolaan utama.

### 4.2 Profil Desa (`/admin/profile`)
1. Buka menu **Profil Desa** di sidebar.
2. Perbarui informasi: Nama Desa, Sejarah, Visi & Misi, Alamat Kantor, Nomor Telepon/WhatsApp, Email, serta koordinat peta lokasi.
3. Untuk mengganti **Logo Desa** atau **Gambar Hero (Banner Depan)**:
   - Klik **Pilih File**, pilih gambar (**maksimal 2 MB**, format JPG/PNG/WEBP).
   - Pratinjau gambar akan langsung tampil sebelum disimpan.
4. Klik **Simpan Perubahan**.

### 4.3 Pemerintahan & Perangkat Desa (`/admin/officials`)
1. Buka menu **Perangkat Desa** di sidebar.
2. Klik **Tambah Data** untuk menambah pejabat baru.
3. Isi **Nama Lengkap**, **Jabatan** (contoh: *Kepala Desa*, *Sekretaris Desa*, *Kepala Dusun I*), pilih **Kategori Lembaga** (`Perangkat`, `BPD`, `LPM`, `PKK`, atau `Dusun`), **NIP** (jika ada), **Periode Jabatan**, dan unggah **Foto** (maksimal 2 MB).
4. Centang **Aktif** agar tampil di website publik (`/pemerintahan`).
5. Gunakan tombol panah **Naik / Turun** pada tabel untuk mengatur urutan tampil.
6. **Catatan Penting:** Nama pejabat dengan jabatan **Kepala Desa** yang berstatus **Aktif** akan otomatis digunakan pada kolom tanda tangan **Cetak Surat Pengantar**.

### 4.4 Statistik Penduduk (`/admin/statistics`)
1. Buka menu **Data Statistik** di sidebar.
2. Tambah/edit data per periode: total penduduk, jumlah KK, laki-laki, perempuan, serta data distribusi (Usia, Pendidikan, Pekerjaan, Agama).
3. **Import & Export CSV**:
   - Klik **Export CSV** untuk mengunduh data dalam format Excel/CSV.
   - Klik **Import CSV** untuk memperbarui data secara massal menggunakan template CSV yang sesuai.

### 4.5 Laporan APBDes (`/admin/budget`)
1. Buka menu **Laporan APBDes** di sidebar.
2. Klik **Tambah Laporan** untuk tahun anggaran baru.
3. Isi **Tahun Anggaran**, **Total Pendapatan**, **Total Belanja**, **Pembiayaan**, dan **Persentase Realisasi (%)**.
   - *Catatan:* Saat mengetik nominal uang, tanda titik ribuan (`.`) akan otomatis terbentuk agar mudah dibaca.
4. Unggah dokumen PDF APBDes (opsional) dan beri catatan keterangan jika diperlukan.
5. Klik **Simpan**, lalu aktifkan status **Publikasikan** agar tampil di halaman publik `/transparansi` lengkap dengan grafik batang & donat.
6. Gunakan tombol **Export PDF** untuk mengunduh ringkasan laporan APBDes.

### 4.6 Pengajuan Surat & Layanan (`/admin/service-requests`)
1. Buka menu **Pengajuan Surat** di sidebar untuk melihat daftar permohonan warga yang masuk.
2. Klik **Detail** pada salah satu permohonan:
   - Periksa data pemohon (Nama, NIK, Alamat, Keperluan) dan unduh/lihat berkas lampiran.
   - Ubah **Status Permohonan** (*Menunggu*, *Diproses*, *Selesai*, atau *Ditolak*) dan isi **Catatan Petugas**.
   - Klik **Simpan Status**.
3. Klik **Cetak Surat (PDF)** untuk mencetak surat pengantar resmi dengan kop **Pemerintah Desa Kampung Baru**, data pemohon, nomor tiket, dan tanda tangan **Kepala Desa yang menjabat**.

### 4.7 Kelola Jenis Layanan (`/admin/services`)
1. Buka menu **Jenis Layanan** di sidebar.
2. Tambah atau edit nama layanan administrasi, deskripsi, serta daftar **Persyaratan Dokumen** yang harus disiapkan warga.

### 4.8 Berita & Kategori (`/admin/news`, `/admin/news-categories`)
1. Buka menu **Berita Desa** di sidebar, lalu klik **Tulis Berita**.
2. Isi **Judul**, pilih **Kategori**, unggah **Foto Utama** (maksimal 2 MB), dan tulis isi berita.
3. Pilih status **Publikasikan** agar langsung tayang di website, atau **Draft/Arsip** jika belum siap tayang.

### 4.9 Galeri, Agenda, & Lapak UMKM
- **Galeri (`/admin/galleries`)**: Buat album baru terlebih dahulu, lalu buka album tersebut untuk mengunggah foto-foto kegiatan desa (maksimal 2 MB per foto).
- **Agenda Kegiatan (`/admin/events`)**: Tambahkan jadwal kegiatan desa beserta tanggal, waktu, dan lokasi.
- **Lapak UMKM (`/admin/market`)**: Tambahkan produk atau jasa warga beserta foto, harga, deskripsi, dan nomor WhatsApp penjual.

### 4.10 Aspirasi Masyarakat (`/admin/aspirations`)
1. Buka menu **Aspirasi Masyarakat** di sidebar.
2. Klik salah satu pesan/laporan warga untuk membaca isi lengkapnya.
3. Tulis **Tanggapan Resmi** dan ubah statusnya, lalu simpan.

### 4.11 Manajemen Pengguna & Audit Log *(Khusus Super Admin)*
- **Pengguna (`/admin/users`)**: Menambah akun **Operator** baru atau mengatur ulang kata sandi pengguna.
- **Audit Log (`/admin/audit-logs`)**: Melihat catatan riwayat siapa saja yang membuat, mengubah, menghapus, atau mencetak data di sistem.

---

## 5. Pemecahan Masalah Singkat (Troubleshooting)
- **Gagal Upload Gambar?** Pastikan ukuran file **tidak lebih dari 2 MB** dan berformat **JPG, PNG, atau WEBP**.
- **Perubahan Belum Muncul di Halaman Publik?** Lakukan *refresh* browser (`Ctrl + F5` di komputer, atau tarik layar ke bawah di HP).
- **SEO & Pencarian Google:** Peta situs (sitemap) tersedia otomatis di `https://desakampungbaru.com/sitemap.xml` untuk didaftarkan ke Google Search Console.
