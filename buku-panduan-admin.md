# Buku Panduan Penggunaan Dashboard Admin
**Website Resmi Pemerintah Desa Kampung Baru (`desakampungbaru.com`)**

Panduan ini disusun langkah demi langkah untuk membantu **Operator / Admin Desa** mengelola seluruh isi dan layanan pada website resmi desa.

---

## 1. Cara Masuk (Login) & Keluar (Logout)

### Login ke Dashboard Admin
1. Buka browser (Chrome / Edge / HP) dan kunjungi alamat:  
   `https://desakampungbaru.com/login`
2. Masukkan **Email** dan **Kata Sandi** akun admin/operator yang sudah terdaftar.
3. Klik tombol **Masuk**. Jika berhasil, Anda akan diarahkan ke halaman **Dashboard Admin**.

### Logout (Keluar)
1. Setelah selesai bekerja, klik ikon/nama akun Anda di pojok kanan atas atau menu **Keluar** di sidebar.
2. **Penting:** Selalu lakukan *Logout* jika menggunakan komputer kantor/bersama.

---

## 2. Mengelola Profil Desa (`/admin/profile`)
Gunakan menu ini untuk memperbarui identitas resmi desa:
1. Buka menu **Profil Desa** di sidebar.
2. Ubah informasi yang diperlukan: Nama Desa, Sejarah, Visi & Misi, Alamat Kantor, Nomor Telepon/WhatsApp, Email, serta koordinat peta.
3. Untuk mengganti **Logo Desa** atau **Gambar Hero (Banner Depan)**:
   - Klik **Pilih File**, pilih gambar dari komputer/HP (**maksimal 2 MB**, format JPG/PNG/WEBP).
   - Pratinjau gambar akan langsung tampil sebelum disimpan.
4. Klik **Simpan Perubahan**.

---

## 3. Mengelola Pemerintahan & Perangkat Desa (`/admin/officials`)
Gunakan menu ini untuk menampilkan struktur Kepala Desa, Perangkat Desa, BPD, LPM, PKK, dan Pengurus Dusun:
1. Buka menu **Perangkat Desa** di sidebar.
2. Klik **Tambah Data** untuk menambah pejabat baru.
3. Isi **Nama Lengkap**, **Jabatan** (contoh: *Kepala Desa*, *Sekretaris Desa*, *Kepala Dusun I*), pilih **Kategori Lembaga** (`Perangkat`, `BPD`, `LPM`, `PKK`, atau `Dusun`), **NIP** (jika ada), **Periode Jabatan**, dan unggah **Foto** (maksimal 2 MB).
4. Centang **Aktif** agar tampil di website publik.
5. Gunakan tombol panah **Naik / Turun** pada tabel untuk mengatur urutan tampil.
6. **Catatan Penting:** Nama pejabat dengan jabatan **Kepala Desa** yang berstatus **Aktif** akan otomatis muncul pada kolom tanda tangan **Cetak Surat Pengantar**.

---

## 4. Mengelola Statistik Penduduk (`/admin/statistics`)
1. Buka menu **Data Statistik** di sidebar.
2. Anda dapat menambah/mengedit data per periode secara langsung, mengisi total penduduk, jumlah KK, laki-laki, perempuan, serta data distribusi (Usia, Pendidikan, Pekerjaan, Agama).
3. **Import & Export CSV**:
   - Klik **Export CSV** untuk mengunduh data dalam format Excel/CSV.
   - Klik **Import CSV** untuk memperbarui data secara massal menggunakan template CSV yang sesuai.

---

## 5. Mengelola Laporan APBDes (`/admin/budget`)
1. Buka menu **Laporan APBDes** di sidebar.
2. Klik **Tambah Laporan** untuk tahun anggaran baru.
3. Isi **Tahun Anggaran**, **Total Pendapatan**, **Total Belanja**, **Pembiayaan**, dan **Persentase Realisasi (%)**.
   - *Catatan:* Saat mengetik nominal uang, tanda titik ribuan (`.`) akan otomatis terbentuk agar mudah dibaca.
4. Unggah dokumen PDF APBDes (opsional) dan beri catatan keterangan jika diperlukan.
5. Klik **Simpan**, lalu aktifkan status **Publikasikan** agar tampil di halaman publik `/transparansi` lengkap dengan grafik batang & donat.
6. Anda juga dapat mengklik **Export PDF** untuk mengunduh ringkasan laporan APBDes.

---

## 6. Memproses Pengajuan Surat & Layanan (`/admin/service-requests`)
1. Buka menu **Pengajuan Surat** di sidebar untuk melihat daftar permohonan warga yang masuk.
2. Klik **Detail** pada salah satu permohonan:
   - Periksa data pemohon (Nama, NIK, Alamat, Keperluan) dan unduh/lihat berkas lampiran yang diunggah warga.
   - Ubah **Status Permohonan** (*Menunggu*, *Diproses*, *Selesai*, atau *Ditolak*) dan isi **Catatan Petugas** jika diperlukan.
   - Klik **Simpan Status**. Warga dapat langsung memantau perubahan status ini melalui halaman **Rekap Layanan** (`/rekap-layanan`) menggunakan **Nomor Tiket** mereka.
3. **Cetak Surat Pengantar (PDF)**:
   - Pada halaman detail permohonan, klik tombol **Cetak Surat (PDF)**.
   - Sistem akan membuka surat resmi dengan kop **Pemerintah Desa Kampung Baru**, data pemohon, nomor tiket, dan kolom tanda tangan **Kepala Desa yang menjabat**, siap untuk dicetak atau disimpan sebagai PDF.

---

## 7. Mengelola Jenis Layanan (`/admin/services`)
1. Buka menu **Jenis Layanan** di sidebar.
2. Tambah atau edit nama layanan administrasi, deskripsi, serta daftar **Persyaratan Dokumen** yang harus disiapkan warga.

---

## 8. Mengelola Berita & Kategori (`/admin/news`, `/admin/news-categories`)
1. Buka menu **Berita Desa** di sidebar, lalu klik **Tulis Berita**.
2. Isi **Judul**, pilih **Kategori**, unggah **Foto Utama** (maksimal 2 MB), dan tulis isi berita.
3. Pilih status **Publikasikan** agar langsung tayang di website, atau **Draft/Arsip** jika belum siap tayang.

---

## 9. Mengelola Galeri, Agenda, & Lapak UMKM
- **Galeri (`/admin/galleries`)**: Buat album baru terlebih dahulu, lalu buka album tersebut untuk mengunggah foto-foto kegiatan desa (maksimal 2 MB per foto).
- **Agenda Kegiatan (`/admin/events`)**: Tambahkan jadwal kegiatan desa beserta tanggal, waktu, dan lokasi.
- **Lapak UMKM (`/admin/market`)**: Tambahkan produk atau jasa warga beserta foto, harga, deskripsi, dan nomor WhatsApp penjual.

---

## 10. Menanggapi Aspirasi Masyarakat (`/admin/aspirations`)
1. Buka menu **Aspirasi Masyarakat** di sidebar.
2. Klik salah satu pesan/laporan warga untuk membaca isi lengkapnya.
3. Tulis **Tanggapan Resmi** dan ubah statusnya, lalu simpan agar warga dapat melihat tindak lanjutnya melalui kode referensi mereka.

---

## 11. Manajemen Pengguna & Audit Log *(Khusus Super Admin)*
- **Pengguna (`/admin/users`)**: Menambah akun **Operator** baru atau mengatur ulang kata sandi pengguna.
- **Audit Log (`/admin/audit-logs`)**: Melihat catatan riwayat siapa saja yang membuat, mengubah, menghapus, atau mencetak data di sistem.

---

## Tips Pemecahan Masalah Singkat
- **Gagal Upload Gambar?** Pastikan ukuran file **tidak lebih dari 2 MB** dan berformat **JPG, PNG, atau WEBP**.
- **Perubahan Belum Muncul di Halaman Publik?** Lakukan *refresh* browser (`Ctrl + F5` di komputer, atau tarik layar ke bawah di HP).
