<?php

namespace Tests\Feature;

use App\Helpers\HtmlSanitizer;
use App\Models\Aspiration;
use App\Models\BudgetReport;
use App\Models\Event;
use App\Models\MarketListing;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\PopulationStatistic;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteAuditFixesTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->superAdmin = User::where('email', 'admin@desakampungbaru.id')->firstOrFail();
    }

    public function test_registered_warga_cannot_access_admin_panel(): void
    {
        $warga = User::factory()->create(['email_verified_at' => now()]);
        $warga->assignRole('warga');

        $this->actingAs($warga)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($warga)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($warga)->get(route('dashboard'))->assertRedirect(route('home'));
    }

    public function test_operator_cannot_access_super_admin_routes(): void
    {
        $operator = User::factory()->create(['email_verified_at' => now()]);
        $operator->assignRole('operator_layanan');

        $this->actingAs($operator)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($operator)->get(route('admin.service-requests.index'))->assertStatus(200);
        $this->actingAs($operator)->get(route('admin.aspirations.index'))->assertStatus(200);
        $this->actingAs($operator)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($operator)->get(route('admin.audit-logs.index'))->assertStatus(403);
        $this->actingAs($operator)->get(route('admin.news.index'))->assertStatus(403);
    }

    public function test_public_events_sitemap_and_robots_render(): void
    {
        Event::create([
            'judul'         => 'Musrenbangdes Tahunan',
            'lokasi'        => 'Balai Desa',
            'tanggal_mulai' => now()->addDays(5)->toDateString(),
            'is_published'  => true,
        ]);

        $this->get(route('events.index'))
            ->assertStatus(200)
            ->assertSee('Musrenbangdes Tahunan');

        $sitemapRes = $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false)
            ->assertSee('<urlset', false)
            ->assertSee(route('events.index'));

        $this->assertNotFalse(simplexml_load_string($sitemapRes->getContent()));

        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /admin/', $robots);
        $this->assertStringContainsString('Sitemap: https://desakampungbaru.com/sitemap.xml', $robots);
    }

    public function test_seo_meta_and_noindex_render_in_head(): void
    {
        $this->get(route('aspirations.check'))
            ->assertStatus(200)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('<link rel="canonical"', false);
    }

    public function test_admin_news_category_update_and_delete_work(): void
    {
        $category = NewsCategory::create([
            'nama' => 'Kategori Lama',
            'slug' => 'kategori-lama',
        ]);

        $this->actingAs($this->superAdmin)
            ->put(route('admin.news-categories.update', $category), [
                'nama'      => 'Kategori Baru',
                'deskripsi' => 'Deskripsi diperbarui',
            ])
            ->assertRedirect(route('admin.news-categories.index'));

        $this->assertDatabaseHas('news_categories', [
            'id'   => $category->id,
            'nama' => 'Kategori Baru',
            'slug' => 'kategori-baru',
        ]);

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.news-categories.destroy', $category))
            ->assertRedirect(route('admin.news-categories.index'));

        $this->assertDatabaseMissing('news_categories', ['id' => $category->id]);
    }

    public function test_soft_deleted_news_slug_does_not_collide(): void
    {
        $category = NewsCategory::first();

        $first = News::create([
            'news_category_id' => $category->id,
            'user_id'          => $this->superAdmin->id,
            'judul'            => 'Berita Kembar Unik',
            'slug'             => 'berita-kembar-unik',
            'isi'              => 'Isi berita pertama yang cukup panjang untuk validasi.',
            'status'           => 'draft',
        ]);
        $first->delete();

        $this->actingAs($this->superAdmin)->post(route('admin.news.store'), [
            'judul'            => 'Berita Kembar Unik',
            'news_category_id' => $category->id,
            'isi'              => 'Isi berita kedua dengan judul yang sama persis.',
            'status'           => 'published',
        ])->assertRedirect(route('admin.news.index'));

        $this->assertEquals(2, News::withTrashed()->where('judul', 'Berita Kembar Unik')->count());
    }

    public function test_admin_service_and_market_crud_work(): void
    {
        Storage::fake('public');

        // Admin Service CRUD
        $this->actingAs($this->superAdmin)->post(route('admin.admin-services.store'), [
            'nama_layanan'  => 'Surat Keterangan Domisili Usaha',
            'deskripsi'     => 'Layanan pengantar domisili usaha warga',
            'persyaratan'   => "1. Fotokopi KTP\n2. Fotokopi KK",
            'estimasi_hari' => 2,
            'biaya'         => 'Gratis',
            'is_active'     => '1',
            'is_online'     => '1',
        ])->assertRedirect(route('admin.admin-services.index'));

        $service = Service::where('nama_layanan', 'Surat Keterangan Domisili Usaha')->firstOrFail();
        $this->assertTrue($service->is_active);
        $this->assertTrue($service->is_online);

        // Admin Market Listing CRUD
        $this->actingAs($this->superAdmin)->post(route('admin.market-listings.store'), [
            'nama_usaha'   => 'Keripik Pisang Singkil',
            'nama_pemilik' => 'Siti Aminah',
            'kategori'     => 'Kuliner',
            'harga_info'   => 'Rp 15.000',
            'kontak_wa'    => '081234567899',
            'alamat'       => 'Dusun Melati',
            'foto'         => UploadedFile::fake()->create('keripik.jpg', 100, 'image/jpeg'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.market-listings.index'));

        $listing = MarketListing::where('nama_usaha', 'Keripik Pisang Singkil')->firstOrFail();
        $this->assertDatabaseHas('market_listings', [
            'id'           => $listing->id,
            'nama_pemilik' => 'Siti Aminah',
            'kontak_wa'    => '081234567899',
        ]);

        $this->get(route('market.index'))
            ->assertStatus(200)
            ->assertSee('Keripik Pisang Singkil')
            ->assertSee('Siti Aminah');
    }

    public function test_public_service_submission_and_private_file_download_with_idor_protection(): void
    {
        Storage::fake('private');

        $service = Service::create([
            'nama_layanan'  => 'Surat Keterangan Usaha Online',
            'slug'          => 'sku-online-test',
            'deskripsi'     => 'Pengajuan SKU online',
            'persyaratan'   => 'KTP & KK',
            'estimasi_hari' => 1,
            'biaya'         => 'Gratis',
            'is_active'     => true,
            'is_online'     => true,
        ]);

        $pdf = UploadedFile::fake()->createWithContent(
            'ktp.pdf',
            "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF"
        );

        $this->post(route('services.submit', $service->slug), [
            'nama_pemohon' => 'Budi Warga',
            'nik'          => '1110040101900001',
            'kontak'       => '081234560000',
            'alamat'       => 'Dusun Damai',
            'keperluan'    => 'Untuk pengajuan modal usaha mikro.',
            'files'        => [$pdf],
        ])->assertSessionHas('submission_success', true);

        $req = ServiceRequest::where('nama_pemohon', 'Budi Warga')->firstOrFail();
        $file = $req->files()->firstOrFail();
        Storage::disk('private')->assertExists($file->path_privat);

        // Admin download & preview succeed
        $this->actingAs($this->superAdmin)
            ->get(route('admin.service-requests.file.download', [$req, $file]))
            ->assertStatus(200);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.service-requests.file.download', [$req, $file, 'preview' => 1]))
            ->assertStatus(200);

        // IDOR check: mismatched parent request ID must return 404
        $otherReq = ServiceRequest::create([
            'nomor_tiket'  => 'TIKET-202612-9999',
            'service_id'   => $service->id,
            'nama_pemohon' => 'Pemohon Lain',
            'nik'          => '1110040101900002',
            'kontak'       => '081234560001',
            'keperluan'    => 'Keperluan lain',
            'status'       => 'diajukan',
        ]);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.service-requests.file.download', [$otherReq, $file]))
            ->assertStatus(404);

        // Admin update status & catatan_operator
        $this->actingAs($this->superAdmin)
            ->put(route('admin.service-requests.update', $req), [
                'status'           => 'selesai',
                'catatan_operator' => 'Surat sudah selesai dan siap diambil.',
            ])
            ->assertRedirect(route('admin.service-requests.show', $req));

        $req->refresh();
        $this->assertEquals('selesai', $req->status);
        $this->assertNotNull($req->completed_at);

        // Public rekap displays status and operator note
        $this->get(route('services.rekap', ['tiket' => $req->nomor_tiket]))
            ->assertStatus(200)
            ->assertSee($req->nomor_tiket)
            ->assertSee('Surat sudah selesai dan siap diambil.');

        // Spoofed PDF (plain PHP/HTML inside .pdf extension) should fail validation cleanly (not 500)
        $spoofed = UploadedFile::fake()->createWithContent('evil.pdf', '<?php echo "hack"; ?>');
        $this->post(route('services.submit', $service->slug), [
            'nama_pemohon' => 'Spoof Tester',
            'nik'          => '1110040101900099',
            'kontak'       => '081234560099',
            'keperluan'    => 'Menguji validasi berkas palsu.',
            'files'        => [$spoofed],
        ])->assertSessionHasErrors('files');
    }

    public function test_aspiration_submit_admin_reply_and_public_check(): void
    {
        $this->post(route('aspirations.store'), [
            'nama'     => 'Warga Peduli',
            'kontak'   => '081299998888',
            'kategori' => 'Infrastruktur',
            'judul'    => 'Perbaikan Drainase Gang Mawar',
            'isi'      => 'Mohon perbaikan saluran air di Gang Mawar karena sering tergenang saat hujan.',
        ])->assertRedirect();

        $aspiration = Aspiration::where('judul', 'Perbaikan Drainase Gang Mawar')->firstOrFail();

        $this->actingAs($this->superAdmin)
            ->put(route('admin.aspirations.update', $aspiration), [
                'status'        => 'diproses',
                'respon_publik' => 'Tim teknis desa sudah menjadwalkan survei minggu ini.',
            ])
            ->assertRedirect(route('admin.aspirations.show', $aspiration));

        $this->get(route('aspirations.check', ['ref' => $aspiration->nomor_referensi]))
            ->assertStatus(200)
            ->assertSee('Sedang Diproses')
            ->assertSee('Tim teknis desa sudah menjadwalkan survei minggu ini.');
    }

    public function test_budget_pdf_download_and_statistic_agama_preservation(): void
    {
        Storage::fake('public');
        $pdfPath = UploadedFile::fake()->create('apbdes.pdf', 200, 'application/pdf')->store('budget_reports', 'public');

        $budget = BudgetReport::create([
            'tahun_anggaran'   => 2031,
            'total_pendapatan' => 1500000000,
            'total_belanja'    => 1400000000,
            'pembiayaan'       => 100000000,
            'realisasi_persen' => 85.5,
            'file_pdf'         => $pdfPath,
            'is_published'     => true,
        ]);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.budget.download-pdf', $budget))
            ->assertStatus(200);

        $stat = PopulationStatistic::create([
            'periode'        => '2030-01',
            'total_penduduk' => 1000,
            'total_kk'       => 300,
            'laki_laki'      => 510,
            'perempuan'      => 490,
            'data_agama'     => [['label' => 'Islam', 'jumlah' => 980]],
        ]);

        // Update without sending data_agama preserves existing data_agama
        $this->actingAs($this->superAdmin)
            ->put(route('admin.statistics.update', $stat), [
                'total_penduduk' => 1020,
                'total_kk'       => 305,
                'laki_laki'      => 520,
                'perempuan'      => 500,
            ])
            ->assertRedirect(route('admin.statistics.index'));

        $this->assertEquals([['label' => 'Islam', 'jumlah' => 980]], $stat->fresh()->data_agama);

        // Export & Import CSV for Statistics and Budget
        $this->actingAs($this->superAdmin)->get(route('admin.statistics.export-csv'))->assertStatus(200);
        $this->actingAs($this->superAdmin)->get(route('admin.budget.export-csv'))->assertStatus(200);

        $statCsv = UploadedFile::fake()->createWithContent(
            'stats.csv',
            "periode,total_penduduk,total_kk,laki_laki,perempuan,sumber_data\n2032-01,2000,600,1010,990,SIAK\n"
        );
        $this->actingAs($this->superAdmin)
            ->post(route('admin.statistics.import-csv'), ['csv_file' => $statCsv])
            ->assertRedirect(route('admin.statistics.index'));
        $this->assertDatabaseHas('population_statistics', ['periode' => '2032-01', 'total_penduduk' => 2000]);

        $budgetCsv = UploadedFile::fake()->createWithContent(
            'apbdes.csv',
            "tahun_anggaran,total_pendapatan,total_belanja,pembiayaan,realisasi_persen,keterangan,is_published\n2033,2000000000,1900000000,100000000,90,APBDes 2033,1\n"
        );
        $this->actingAs($this->superAdmin)
            ->post(route('admin.budget.import-csv'), ['csv_file' => $budgetCsv])
            ->assertRedirect(route('admin.budget.index'));
        $this->assertDatabaseHas('budget_reports', ['tahun_anggaran' => 2033, 'is_published' => true]);
    }

    public function test_html_sanitizer_strips_xss_payloads(): void
    {
        $dirty = '<p>Berita resmi</p><script>alert("xss")</script><img src=x onerror="alert(1)"><a href="javascript:alert(1)" onclick="steal()">klik</a>';
        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringContainsString('<p>Berita resmi</p>', $clean);
        $this->assertStringNotContainsString('<script>', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('onclick', $clean);

        $plain = HtmlSanitizer::toPlainText('<p><strong>"Visi Desa"</strong></p><ul><li>Satu</li><li>Dua</li></ul>');
        $this->assertStringNotContainsString('<', $plain);
        $this->assertStringNotContainsString('>', $plain);
        $this->assertStringContainsString('- Satu', $plain);
        $this->assertStringContainsString('- Dua', $plain);

        $formatted = HtmlSanitizer::clean("Paragraf satu\n\n- Poin A\n- Poin B");
        $this->assertStringContainsString('<p>Paragraf satu</p>', $formatted);
        $this->assertStringContainsString('<ul><li>Poin A</li><li>Poin B</li></ul>', $formatted);
    }

    public function test_admin_profile_edit_renders_plain_text_without_html_tags(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('admin.profile.edit'));
        $response->assertStatus(200);
        $response->assertDontSee('&lt;p&gt;&lt;strong&gt;', false);
        $response->assertDontSee('&lt;ul&gt;&lt;li&gt;', false);
    }
}
