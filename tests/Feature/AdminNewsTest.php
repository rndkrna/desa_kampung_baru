<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminNewsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@desakampungbaru.id')->first();
    }

    public function test_guest_cannot_access_admin_news(): void
    {
        $response = $this->get(route('admin.news.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_view_news_and_category_index(): void
    {
        $category = NewsCategory::firstOrCreate(
            ['slug' => 'pembangunan'],
            ['nama' => 'Pembangunan']
        );

        News::create([
            'news_category_id' => $category->id,
            'user_id'          => $this->admin->id,
            'judul'            => 'Pembangunan Jalan Desa',
            'slug'             => 'pembangunan-jalan-desa',
            'ringkasan'        => 'Ringkasan pembangunan',
            'isi'              => 'Konten berita lengkap pembangunan jalan poros desa.',
            'status'           => 'published',
            'published_at'     => now(),
        ]);

        $responseNews = $this->actingAs($this->admin)->get(route('admin.news.index'));
        $responseNews->assertStatus(200);
        $responseNews->assertSee('Pembangunan Jalan Desa');

        $responseCat = $this->actingAs($this->admin)->get(route('admin.news-categories.index'));
        $responseCat->assertStatus(200);
        $responseCat->assertSee('Pembangunan');
    }

    public function test_admin_can_create_news_category(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.news-categories.store'), [
            'nama'      => 'Kesehatan Warga Baru',
            'deskripsi' => 'Seputar posyandu dan kesehatan',
        ]);

        $response->assertRedirect(route('admin.news-categories.index'));
        $this->assertDatabaseHas('news_categories', [
            'nama' => 'Kesehatan Warga Baru',
            'slug' => 'kesehatan-warga-baru',
        ]);
    }

    public function test_admin_can_create_and_publish_news(): void
    {
        Storage::fake('public');
        $category = NewsCategory::first();

        $image = UploadedFile::fake()->create('berita.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($this->admin)->post(route('admin.news.store'), [
            'judul'            => 'Pesta Rakyat Kampung Baru',
            'news_category_id' => $category->id,
            'ringkasan'        => 'Ringkasan pesta rakyat',
            'isi'              => 'Laporan komprehensif kemeriahan pesta rakyat desa kampung baru.',
            'status'           => 'published',
            'foto_utama'       => $image,
        ]);

        $response->assertRedirect(route('admin.news.index'));
        $this->assertDatabaseHas('news', [
            'judul'  => 'Pesta Rakyat Kampung Baru',
            'status' => 'published',
        ]);

        $news = News::where('judul', 'Pesta Rakyat Kampung Baru')->first();
        $this->assertNotNull($news->foto_utama);
        Storage::disk('public')->assertExists($news->foto_utama);
    }

    public function test_admin_can_quick_archive_and_publish_news(): void
    {
        $category = NewsCategory::first();

        $news = News::create([
            'news_category_id' => $category->id,
            'user_id'          => $this->admin->id,
            'judul'            => 'Kabar Terkini Unik',
            'slug'             => 'kabar-terkini-unik',
            'isi'              => 'Isi kabar terkini desa kampung baru hari ini.',
            'status'           => 'published',
            'published_at'     => now(),
        ]);

        // Archive
        $this->actingAs($this->admin)->patch(route('admin.news.archive', $news));
        $this->assertEquals('archived', $news->fresh()->status);

        // Re-publish
        $this->actingAs($this->admin)->patch(route('admin.news.publish', $news));
        $this->assertEquals('published', $news->fresh()->status);
    }

    public function test_admin_can_soft_delete_news(): void
    {
        $category = NewsCategory::first();

        $news = News::create([
            'news_category_id' => $category->id,
            'user_id'          => $this->admin->id,
            'judul'            => 'Akan Dihapus Unik',
            'slug'             => 'akan-dihapus-unik',
            'isi'              => 'Konten berita yang akan segera dihapus oleh staf.',
            'status'           => 'draft',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.news.destroy', $news));
        $response->assertRedirect(route('admin.news.index'));

        $this->assertSoftDeleted($news);
    }
}
