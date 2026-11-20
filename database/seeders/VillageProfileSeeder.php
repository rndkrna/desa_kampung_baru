<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VillageProfileSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('village_profiles')->updateOrInsert(
            ['id' => 1],
            [
                'nama_desa' => 'Desa Kampung Baru',
                'kecamatan' => 'Kecamatan Makmur',
                'kabupaten' => 'Kabupaten Sejahtera',
                'provinsi' => 'Jawa Barat',
                'kode_pos' => '40123',
                'logo' => null,
                'foto_kantor' => null,
                'sejarah' => '<p>Desa Kampung Baru didirikan dengan semangat gotong royong dan kebersamaan masyarakat dalam membangun lingkungan yang aman, mandiri, dan berdaya saing. Berawal dari pemukiman agraris yang rukun, kini Desa Kampung Baru terus bertransformasi menuju desa digital yang melayani masyarakat dengan cepat, transparan, dan terpercaya.</p>',
                'visi' => '<p><strong>"Terwujudnya Desa Kampung Baru yang Maju, Mandiri, Religius, Sejahtera, dan Berbasis Digital."</strong></p>',
                'misi' => '<ul><li>Mewujudkan tata kelola pemerintahan desa yang bersih, transparan, akuntabel, dan berbasis teknologi digital.</li><li>Meningkatkan kualitas pelayanan publik yang ramah, cepat, dan mudah diakses oleh seluruh warga.</li><li>Mendorong pertumbuhan ekonomi desa melalui optimalisasi potensi UMKM dan pertanian lokal.</li><li>Meningkatkan kualitas infrastruktur, fasilitas umum, dan kelestarian lingkungan hidup.</li><li>Membina kerukunan, keamanan, dan partisipasi aktif masyarakat dalam pembangunan desa.</li></ul>',
                'kondisi_geografis' => '<p>Desa Kampung Baru terletak di wilayah dataran yang subur dengan luas wilayah sekitar 450 hektar. Wilayah ini berbatasan langsung dengan persawahan produktif di sebelah timur dan kawasan perbukitan di sebelah utara, menjadikannya strategis untuk pengembangan agribisnis dan pariwisata pedesaan.</p>',
                'potensi_desa' => '<p>Potensi utama Desa Kampung Baru mencakup sektor pertanian padi organik, perkebunan palawija, kerajinan anyaman bambu, serta geliat UMKM kuliner khas desa yang telah menembus pasar luar daerah.</p>',
                'program_kerja' => '<p>Program prioritas desa tahun anggaran berjalan mencakup digitalisasi administrasi kependudukan, perbaikan jalan lingkungan, pemberdayaan kelompok tani wanita, dan penguatan posyandu terpadu.</p>',
                'nama_kades' => 'H. Muhammad Arifin, S.Sos.',
                'foto_kades' => null,
                'sambutan_kades' => '<p>Assalamu’alaikum Warahmatullahi Wabarakatuh.</p><p>Selamat datang di portal resmi Pemerintah Desa Kampung Baru. Website ini kami hadirkan sebagai wujud komitmen keterbukaan informasi publik dan peningkatan mutu pelayanan kepada seluruh warga.</p><p>Melalui platform digital ini, masyarakat dapat dengan mudah memantau kabar terkini, transparansi anggaran APBDes, informasi kependudukan, serta menyampaikan aspirasi secara langsung. Mari kita bersama-sama mewujudkan Desa Kampung Baru yang lebih maju, harmonis, dan sejahtera.</p><p>Wassalamu’alaikum Warahmatullahi Wabarakatuh.</p>',
                'alamat_kantor' => 'Jl. Raya Desa Kampung Baru No. 01, Kec. Makmur, Kab. Sejahtera',
                'telepon' => '(021) 8765-4321',
                'whatsapp' => '0812-3456-7890',
                'email' => 'pelayanan@desakampungbaru.id',
                'jam_pelayanan' => 'Senin – Jumat: 08.00 – 15.00 WIB',
                'latitude' => -6.2000000,
                'longitude' => 106.8000000,
                'zoom_level' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
