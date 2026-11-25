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
                'nama_desa' => 'Kampung Baru',
                'kecamatan' => 'Singkil Utara',
                'kabupaten' => 'Aceh Singkil',
                'provinsi' => 'Aceh',
                'kode_pos' => '24787',
                'logo' => 'logo/logo-aceh-singkil.png',
                'foto_kantor' => null,
                'sejarah' => '<p>Kampung Baru terletak di wilayah pesisir Ketapang Indah, Singkil Utara, Kabupaten Aceh Singkil. Berdiri dengan semangat kebersamaan dan adat istiadat Sekata Sepekat, Kampung Baru terus bertransformasi menjadi desa yang mandiri, produktif, dan berbasis pelayanan digital untuk kemaslahatan seluruh masyarakat.</p>',
                'visi' => '<p><strong>"Terwujudnya Kampung Baru yang Maju, Sejahtera, Berkarakter Islami, dan Terdepan dalam Pelayanan Berbasis Digital di Aceh Singkil."</strong></p>',
                'misi' => '<ul><li>Mewujudkan tata kelola pemerintahan desa/gampong yang bersih, transparan, dan akuntabel dengan prinsip Sekata Sepekat.</li><li>Meningkatkan kualitas pelayanan administrasi publik yang cepat, ramah, dan transparan.</li><li>Mendorong pertumbuhan ekonomi masyarakat berbasis potensi perikanan, kelapa sawit, perkebunan, dan UMKM lokal.</li><li>Meningkatkan kualitas infrastruktur desa, fasilitas pendidikan, dan keagamaan.</li><li>Memelihara nilai-nilai syariat Islam, kearifan lokal, dan kerukunan warga.</li></ul>',
                'kondisi_geografis' => '<p>Desa Kampung Baru terletak di kawasan Ketapang Indah, Kecamatan Singkil Utara, Kabupaten Aceh Singkil, Provinsi Aceh dengan koordinat 2.28051° LU dan 97.963135° BT. Berada di jalur strategis pantai barat Sumatra dengan potensi maritim dan agraris yang melimpah.</p>',
                'potensi_desa' => '<p>Potensi utama Kampung Baru mencakup hasil perikanan laut dan payau, perkebunan kelapa sawit, industri rumah tangga olahan hasil laut, serta UMKM kuliner khas Aceh Singkil.</p>',
                'program_kerja' => '<p>Digitalisasi pelayanan administrasi desa, optimalisasi sarana drainase dan jalan gampong, penguatan posyandu, dan pembinaan kelompok usaha nelayan serta petani mandiri.</p>',
                'nama_kades' => 'Kepala Desa Kampung Baru',
                'foto_kades' => null,
                'sambutan_kades' => '<p>Assalamu’alaikum Warahmatullahi Wabarakatuh.</p><p>Selamat datang di portal resmi Pemerintah Desa Kampung Baru, Ketapang Indah, Singkil Utara, Kabupaten Aceh Singkil. Portal ini kami hadirkan sebagai sarana transparansi informasi dan kemudahan pelayanan bagi seluruh warga masyarakat.</p><p>Dengan semangat Sekata Sepekat, mari kita bersama-sama membangun desa kita menjadi gampong yang berkah, maju, dan sejahtera.</p><p>Wassalamu’alaikum Warahmatullahi Wabarakatuh.</p>',
                'alamat_kantor' => 'Ketapang Indah, Kec. Singkil Utara, Kab. Aceh Singkil, Aceh 24787',
                'telepon' => '0821-6543-2100',
                'whatsapp' => '0821-6543-2100',
                'email' => 'gampong@kampungbaru.desa.id',
                'jam_pelayanan' => 'Senin – Jumat: 08.00 – 15.30 WIB',
                'latitude' => 2.2805100,
                'longitude' => 97.9631350,
                'zoom_level' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
