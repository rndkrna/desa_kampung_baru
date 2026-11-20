<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori Berita
        $categories = [
            ['nama' => 'Pemerintahan', 'slug' => 'pemerintahan', 'deskripsi' => 'Kabar seputar kebijakan dan kegiatan aparatur desa.'],
            ['nama' => 'Pembangunan', 'slug' => 'pembangunan', 'deskripsi' => 'Laporan pembangunan infrastruktur dan sarana desa.'],
            ['nama' => 'Kesehatan & Sosial', 'slug' => 'kesehatan-sosial', 'deskripsi' => 'Kegiatan posyandu, bansos, dan aksi kemasyarakatan.'],
            ['nama' => 'Ekonomi & UMKM', 'slug' => 'ekonomi-umkm', 'deskripsi' => 'Pemberdayaan usaha dan kegiatan ekonomi warga.'],
            ['nama' => 'Pengumuman', 'slug' => 'pengumuman', 'deskripsi' => 'Pengumuman resmi penting bagi seluruh warga desa.'],
        ];

        foreach ($categories as $cat) {
            DB::table('news_categories')->updateOrInsert(['slug' => $cat['slug']], array_merge($cat, ['created_at' => now(), 'updated_at' => now()]));
        }

        // 2. Berita Contoh
        $adminUserId = DB::table('users')->first()?->id;
        $pemId = DB::table('news_categories')->where('slug', 'pemerintahan')->first()?->id ?? 1;
        $pembaId = DB::table('news_categories')->where('slug', 'pembangunan')->first()?->id ?? 1;
        $kesId = DB::table('news_categories')->where('slug', 'kesehatan-sosial')->first()?->id ?? 1;

        $sampleNews = [
            [
                'news_category_id' => $pemId,
                'user_id' => $adminUserId,
                'judul' => 'Pemerintah Desa Kampung Baru Gelar Musrenbangdes Rencana Kerja 2027',
                'slug' => 'pemerintah-desa-kampung-baru-gelar-musrenbangdes-rencana-kerja-2027',
                'ringkasan' => 'Musyawarah Perencanaan Pembangunan Desa menyerap aspirasi seluruh unsur perwakilan warga dusun, RT, dan RW.',
                'isi' => '<p>Pemerintah Desa Kampung Baru menyelenggarakan Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) dalam rangka menyusun Rencana Kerja Pemerintah Desa (RKPDes) tahun anggaran mendatang. Acara ini dihadiri oleh Kepala Desa, Badan Permusyawaratan Desa (BPD), tokoh masyarakat, perwakilan pemuda, dan kelompok perempuan.</p><p>Musrenbangdes berlangsung secara demokratis dengan memprioritaskan program pembangunan infrastruktur jalan tani, peningkatan sanitasi lingkungan, serta penguatan posyandu dan digitalisasi pelayanan warga.</p>',
                'foto_utama' => null,
                'views' => 142,
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'news_category_id' => $pembaId,
                'user_id' => $adminUserId,
                'judul' => 'Pengecoran Jalan Lingkungan Dusun Sukamaju Selesai 100 Persen',
                'slug' => 'pengecoran-jalan-lingkungan-dusun-sukamaju-selesai-100-persen',
                'ringkasan' => 'Akses jalan penghubung antar-RW sepanjang 600 meter kini dapat dilalui kendaraan roda dua dan roda empat dengan nyaman.',
                'isi' => '<p>Pembangunan rabat beton jalan lingkungan di Dusun Sukamaju telah rampung 100 persen melalui alokasi Dana Desa. Proyek ini melibatkan tenaga kerja lokal dalam skema Padat Karya Tunai Desa (PKTD).</p><p>Kepala Desa Kampung Baru menyampaikan apresiasi kepada warga yang telah berpartisipasi aktif dalam pengawasan dan pemeliharaan jalan lingkungan ini.</p>',
                'foto_utama' => null,
                'views' => 88,
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'news_category_id' => $kesId,
                'user_id' => $adminUserId,
                'judul' => 'Pelayanan Posyandu Balita dan Lansia Serentak di Tiga Dusun',
                'slug' => 'pelayanan-posyandu-balita-dan-lansia-serentak-di-tiga-dusun',
                'ringkasan' => 'Pemberian vitamin A, imunisasi dasar lengkap, serta pemeriksaan tensi dan gula darah gratis bagi lansia.',
                'isi' => '<p>Kader Posyandu Desa Kampung Baru didampingi bidan desa kembali menggelar penimbangan serentak serta penyuluhan gizi seimbang untuk mencegah stunting. Lebih dari 120 balita dan 80 lansia terlayani pada kegiatan rutin bulanan ini.</p>',
                'foto_utama' => null,
                'views' => 64,
                'status' => 'published',
                'published_at' => now()->subDays(8),
                'created_at' => now()->subDays(8),
                'updated_at' => now()->subDays(8),
            ],
        ];

        foreach ($sampleNews as $n) {
            DB::table('news')->updateOrInsert(['slug' => $n['slug']], $n);
        }

        // 3. Pejabat & Aparatur Desa
        $officials = [
            ['nama' => 'H. Muhammad Arifin, S.Sos.', 'jabatan' => 'Kepala Desa', 'kategori' => 'perangkat', 'periode_mulai' => '2021', 'periode_selesai' => '2027', 'urutan_tampil' => 1, 'is_active' => true],
            ['nama' => 'Drs. Bambang Wahyudi', 'jabatan' => 'Sekretaris Desa', 'kategori' => 'perangkat', 'periode_mulai' => '2021', 'periode_selesai' => '2027', 'urutan_tampil' => 2, 'is_active' => true],
            ['nama' => 'Siti Rohani, S.E.', 'jabatan' => 'Kaur Keuangan', 'kategori' => 'perangkat', 'periode_mulai' => '2021', 'periode_selesai' => '2027', 'urutan_tampil' => 3, 'is_active' => true],
            ['nama' => 'Rahmat Hidayat', 'jabatan' => 'Kaur Umum & Perencanaan', 'kategori' => 'perangkat', 'periode_mulai' => '2021', 'periode_selesai' => '2027', 'urutan_tampil' => 4, 'is_active' => true],
            ['nama' => 'Agus Salim', 'jabatan' => 'Kasi Pemerintahan', 'kategori' => 'perangkat', 'periode_mulai' => '2021', 'periode_selesai' => '2027', 'urutan_tampil' => 5, 'is_active' => true],
            ['nama' => 'Dewi Lestari, S.Pd.', 'jabatan' => 'Kasi Kesejahteraan & Pelayanan', 'kategori' => 'perangkat', 'periode_mulai' => '2021', 'periode_selesai' => '2027', 'urutan_tampil' => 6, 'is_active' => true],
            ['nama' => 'H. Suherman, M.Ag.', 'jabatan' => 'Ketua BPD', 'kategori' => 'bpd', 'periode_mulai' => '2021', 'periode_selesai' => '2027', 'urutan_tampil' => 7, 'is_active' => true],
            ['nama' => 'Hj. Nurhayati', 'jabatan' => 'Ketua TP-PKK', 'kategori' => 'pkk', 'periode_mulai' => '2021', 'periode_selesai' => '2027', 'urutan_tampil' => 8, 'is_active' => true],
        ];

        foreach ($officials as $off) {
            DB::table('officials')->updateOrInsert(['nama' => $off['nama'], 'jabatan' => $off['jabatan']], array_merge($off, ['created_at' => now(), 'updated_at' => now()]));
        }

        // 4. Agenda Kegiatan
        $events = [
            [
                'judul' => 'Kerja Bakti Massal Kebersihan Saluran Irigasi Dusun 1 & 2',
                'deskripsi' => 'Pembersihan saluran irigasi bersama kelompok tani dan masyarakat untuk menyambut masa tanam kedua.',
                'lokasi' => 'Sepanjang Saluran Irigasi Blok Barat',
                'tanggal_mulai' => now()->addDays(3)->toDateString(),
                'tanggal_selesai' => now()->addDays(3)->toDateString(),
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '11:00:00',
                'penyelenggara' => 'Pemerintah Desa & Gapoktan',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Sosialisasi Administrasi Kependudukan & Layanan Surat Online',
                'deskripsi' => 'Pengenalan tata cara pengajuan surat dan cek permohonan melalui website resmi desa bagi ketua RT/RW.',
                'lokasi' => 'Aula Balai Desa Kampung Baru',
                'tanggal_mulai' => now()->addDays(7)->toDateString(),
                'tanggal_selesai' => now()->addDays(7)->toDateString(),
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '12:00:00',
                'penyelenggara' => 'Kasi Pemerintahan',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($events as $ev) {
            DB::table('events')->updateOrInsert(['judul' => $ev['judul']], $ev);
        }

        // 5. Katalog Layanan
        $services = [
            [
                'nama_layanan' => 'Surat Keterangan Usaha (SKU)',
                'slug' => 'surat-keterangan-usaha-sku',
                'deskripsi' => 'Surat keterangan kepemilikan usaha aktif di wilayah Desa Kampung Baru untuk keperluan perbankan atau legalitas.',
                'persyaratan' => '<ul><li>Fotokopi KTP Pemohon</li><li>Fotokopi Kartu Keluarga (KK)</li><li>Surat Pengantar dari RT/RW setempat</li><li>Foto tempat atau aktivitas usaha</li></ul>',
                'estimasi_hari' => 1,
                'biaya' => 'Gratis',
                'is_online' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Surat Keterangan Domisili Warga',
                'slug' => 'surat-keterangan-domisili-warga',
                'deskripsi' => 'Surat bukti tinggal/domisili warga di wilayah administrasi Desa Kampung Baru.',
                'persyaratan' => '<ul><li>Fotokopi KTP Pemohon</li><li>Fotokopi Kartu Keluarga</li><li>Surat Pengantar RT/RW</li></ul>',
                'estimasi_hari' => 1,
                'biaya' => 'Gratis',
                'is_online' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Surat Pengantar Catatan Kepolisian (SKCK)',
                'slug' => 'surat-pengantar-skck',
                'deskripsi' => 'Surat pengantar desa untuk pengurusan SKCK di Polsek / Polres setempat.',
                'persyaratan' => '<ul><li>Fotokopi KTP dan KK</li><li>Fotokopi Akta Kelahiran / Ijazah Terakhir</li><li>Surat Pengantar RT/RW</li><li>Pas foto ukuran 4x6 (2 lembar)</li></ul>',
                'estimasi_hari' => 1,
                'biaya' => 'Gratis',
                'is_online' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'slug' => 'surat-keterangan-tidak-mampu-sktm',
                'deskripsi' => 'Surat permohonan keringanan biaya pendidikan, kesehatan, atau bantuan sosial bagi keluarga prasejahtera.',
                'persyaratan' => '<ul><li>Fotokopi KTP dan Kartu Keluarga</li><li>Surat Pengantar RT/RW dengan keterangan kondisi ekonomi</li><li>Foto kondisi rumah (tampak depan dan dalam)</li><li>Pernyataan ketidakmampuan bermaterai</li></ul>',
                'estimasi_hari' => 2,
                'biaya' => 'Gratis',
                'is_online' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($services as $srv) {
            DB::table('services')->updateOrInsert(['slug' => $srv['slug']], $srv);
        }

        // 6. Data Statistik Kependudukan (Agregat)
        DB::table('population_statistics')->updateOrInsert(
            ['periode' => '2026-11'],
            [
                'total_penduduk' => 4850,
                'total_kk' => 1420,
                'laki_laki' => 2470,
                'perempuan' => 2380,
                'data_usia' => json_encode([
                    ['label' => '0 - 4 Tahun', 'jumlah' => 380],
                    ['label' => '5 - 14 Tahun', 'jumlah' => 740],
                    ['label' => '15 - 39 Tahun', 'jumlah' => 1950],
                    ['label' => '40 - 59 Tahun', 'jumlah' => 1210],
                    ['label' => '60+ Tahun', 'jumlah' => 570],
                ]),
                'data_pendidikan' => json_encode([
                    ['label' => 'SD / Sederajat', 'jumlah' => 920],
                    ['label' => 'SMP / Sederajat', 'jumlah' => 1150],
                    ['label' => 'SMA / SMK', 'jumlah' => 1840],
                    ['label' => 'Diploma / Sarjana', 'jumlah' => 740],
                    ['label' => 'Belum / Tidak Sekolah', 'jumlah' => 200],
                ]),
                'data_pekerjaan' => json_encode([
                    ['label' => 'Petani / Peternak', 'jumlah' => 1120],
                    ['label' => 'Wiraswasta / Pedagang', 'jumlah' => 840],
                    ['label' => 'Karyawan Swasta', 'jumlah' => 960],
                    ['label' => 'PNS / TNI / Polri', 'jumlah' => 150],
                    ['label' => 'Buruh Harian', 'jumlah' => 610],
                    ['label' => 'Lainnya / Mengurus Rumah Tangga', 'jumlah' => 1170],
                ]),
                'sumber_data' => 'Sistem Informasi Administrasi Kependudukan (SIAK) Desa',
                'updated_by' => 'Kaur Perencanaan',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 7. Transparansi APBDes
        DB::table('budget_reports')->updateOrInsert(
            ['tahun_anggaran' => 2026],
            [
                'total_pendapatan' => 1850000000.00,
                'total_belanja' => 1820000000.00,
                'pembiayaan' => 30000000.00,
                'realisasi_persen' => 82.50,
                'file_pdf' => null,
                'keterangan' => 'Realisasi APBDes Tahun Anggaran 2026 per Triwulan III meliputi bidang Penyelenggaraan Pemerintahan, Pembangunan Desa, Pembinaan Kemasyarakatan, dan Penanggulangan Bencana.',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 8. Fasilitas Umum untuk Peta Leaflet
        $facilities = [
            ['nama' => 'Kantor Pemerintah Desa Kampung Baru', 'kategori' => 'Pemerintahan', 'alamat' => 'Jl. Raya Desa No. 01', 'latitude' => -6.2000000, 'longitude' => 106.8000000, 'keterangan' => 'Pusat pelayanan masyarakat dan administrasi desa.'],
            ['nama' => 'Puskesmas Pembantu (Pustu) Kampung Baru', 'kategori' => 'Kesehatan', 'alamat' => 'Jl. Kesehatan No. 05', 'latitude' => -6.2025000, 'longitude' => 106.8020000, 'keterangan' => 'Layanan rawat jalan, imunisasi, dan pemeriksaan umum.'],
            ['nama' => 'SD Negeri 01 Kampung Baru', 'kategori' => 'Pendidikan', 'alamat' => 'Jl. Pendidikan No. 12', 'latitude' => -6.1985000, 'longitude' => 106.8035000, 'keterangan' => 'Sekolah dasar negeri percontohan ramah anak.'],
            ['nama' => 'Masjid Jami Baiturrahim', 'kategori' => 'Ibadah', 'alamat' => 'Blok Kauman RW 02', 'latitude' => -6.1995000, 'longitude' => 106.7990000, 'keterangan' => 'Pusat kegiatan keagamaan dan pengajian akbar warga.'],
            ['nama' => 'Lapangan Olahraga Gelora Baru', 'kategori' => 'Olahraga', 'alamat' => 'Dusun Sukamaju', 'latitude' => -6.2030000, 'longitude' => 106.7975000, 'keterangan' => 'Fasilitas lapangan sepak bola, voli, dan joging track.'],
        ];

        foreach ($facilities as $fac) {
            DB::table('village_facilities')->updateOrInsert(['nama' => $fac['nama']], array_merge($fac, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]));
        }

        // 9. Lapak UMKM Warga
        $markets = [
            [
                'nama_usaha' => 'Beras Organik Sejahtera Berkah',
                'nama_pemilik' => 'Pak Joko',
                'kategori' => 'Pertanian',
                'deskripsi' => 'Beras pandan wangi dan menthik susu organik hasil panen petani lokal Desa Kampung Baru, tanpa pestisida kimia.',
                'foto' => null,
                'harga_info' => 'Rp 16.000 / kg',
                'kontak_wa' => '081298765432',
                'alamat' => 'RT 02 / RW 01 Dusun Sukamaju',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_usaha' => 'Keripik Pisang Aneka Rasa Bu Siti',
                'nama_pemilik' => 'Bu Siti Maryam',
                'kategori' => 'Kuliner',
                'deskripsi' => 'Keripik pisang renyah dengan varian rasa original gurih, manis karamel, cokelat lumer, dan balado pedas.',
                'foto' => null,
                'harga_info' => 'Rp 15.000 / bungkus',
                'kontak_wa' => '085712345678',
                'alamat' => 'RT 04 / RW 02 Dusun Karanganyar',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($markets as $m) {
            DB::table('market_listings')->updateOrInsert(['nama_usaha' => $m['nama_usaha']], $m);
        }
    }
}
