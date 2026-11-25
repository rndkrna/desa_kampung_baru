<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\MarketListing;
use App\Models\Aspiration;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    // ── Berita ────────────────────────────────────────────────
    public function test_news_index_page_loads(): void
    {
        $response = $this->get(route('news.index'));
        $response->assertStatus(200);
        $response->assertSee('Warta Berita');
    }

    public function test_news_show_page_loads_and_increments_views(): void
    {
        $category = NewsCategory::factory()->create();
        $news = News::factory()->create([
            'news_category_id' => $category->id,
            'status'           => 'published',
            'published_at'     => now()->subDay(),
            'views'            => 5,
        ]);

        $response = $this->get(route('news.show', $news->slug));
        $response->assertStatus(200);
        $response->assertSee($news->judul);

        $this->assertDatabaseHas('news', ['id' => $news->id, 'views' => 6]);
    }

    // ── Galeri ────────────────────────────────────────────────
    public function test_gallery_index_page_loads(): void
    {
        $response = $this->get(route('gallery.index'));
        $response->assertStatus(200);
        $response->assertSee('Galeri');
    }

    public function test_gallery_show_page_loads(): void
    {
        $gallery = Gallery::factory()->create(['is_published' => true]);

        $response = $this->get(route('gallery.show', $gallery->slug));
        $response->assertStatus(200);
        $response->assertSee($gallery->judul);
    }

    // ── Lapak UMKM ────────────────────────────────────────────
    public function test_market_index_page_loads(): void
    {
        $response = $this->get(route('market.index'));
        $response->assertStatus(200);
        $response->assertSee('Lapak UMKM');
    }

    // ── Aspirasi ─────────────────────────────────────────────
    public function test_aspiration_index_page_loads(): void
    {
        $response = $this->get(route('aspirations.index'));
        $response->assertStatus(200);
        $response->assertSee('Aspirasi');
    }

    public function test_aspiration_check_page_loads(): void
    {
        $response = $this->get(route('aspirations.check'));
        $response->assertStatus(200);
    }

    // ── Layanan ───────────────────────────────────────────────
    public function test_services_index_and_manual_page_loads(): void
    {
        $response = $this->get(route('services.manual'));
        $response->assertStatus(200);
        $response->assertSee('Layanan Manual');
    }

    public function test_penduduk_tidak_tetap_page_loads_and_submits(): void
    {
        $response = $this->get(route('services.penduduk-tidak-tetap'));
        $response->assertStatus(200);
        $response->assertSee('Layanan Penduduk Tidak Tetap');

        $postResponse = $this->post(route('services.penduduk-tidak-tetap.store'), [
            'nama_pemohon'     => 'Ahmad Santoso',
            'nik'              => '3201234567890001',
            'kontak'           => '081234567890',
            'alamat_asal'      => 'Jl. Pahlawan No. 10, Bandung',
            'alamat_domisili'  => 'Kos Barokah RT 02 RW 01',
            'pekerjaan'        => 'Karyawan Proyek',
            'keperluan'        => 'Bekerja selama masa kontrak',
            'tanggal_mulai'    => '2026-11-01',
            'estimasi_tinggal' => '6 Bulan',
        ]);

        $postResponse->assertSessionHas('success');
        $this->assertDatabaseHas('service_requests', [
            'nama_pemohon' => 'Ahmad Santoso',
            'nik'          => '3201234567890001',
        ]);
    }

    public function test_rekap_layanan_page_loads(): void
    {
        $response = $this->get(route('services.rekap'));
        $response->assertStatus(200);
        $response->assertSee('Rekap Layanan');
        $response->assertSee('Transparansi Pelayanan');
    }

    public function test_service_show_page_loads(): void
    {
        $service = Service::factory()->create([
            'is_active'    => true,
            'slug'         => 'surat-keterangan-test',
        ]);

        $response = $this->get(route('services.show', $service->slug));
        $response->assertStatus(200);
        $response->assertSee($service->nama_layanan);
    }
}
