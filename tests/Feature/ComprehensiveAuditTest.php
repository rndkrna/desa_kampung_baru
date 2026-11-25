<?php

namespace Tests\Feature;

use App\Models\Aspiration;
use App\Models\AuditLog;
use App\Models\BudgetReport;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\MarketListing;
use App\Models\News;
use App\Models\Official;
use App\Models\PopulationStatistic;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComprehensiveAuditTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@desakampungbaru.id')->first();
    }

    /**
     * Audit Seluruh Rute Publik
     */
    public function test_audit_all_public_get_routes(): void
    {
        $publicRoutes = [
            route('home'),
            route('profile.index'),
            route('profile.officials'),
            route('statistics.index'),
            route('budget.index'),
            route('news.index'),
            route('gallery.index'),
            route('market.index'),
            route('aspirations.index'),
            route('aspirations.check'),
            route('services.index'),
            route('services.manual'),
            route('services.penduduk-tidak-tetap'),
            route('services.rekap'),
            route('contact.index'),
            route('login'),
        ];

        foreach ($publicRoutes as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }

    /**
     * Audit Rute Detail Publik (Berita, Galeri, APBDes, Layanan)
     */
    public function test_audit_public_detail_routes(): void
    {
        $news = News::first();
        if ($news) {
            $this->get(route('news.show', $news->slug))->assertStatus(200);
        }

        $gallery = Gallery::first();
        if ($gallery) {
            $this->get(route('gallery.show', $gallery->slug))->assertStatus(200);
        }

        $budget = BudgetReport::first();
        if ($budget) {
            $this->get(route('budget.show', $budget->tahun_anggaran))->assertStatus(200);
        }

        $service = Service::first();
        if ($service) {
            $this->get(route('services.show', $service->slug))->assertStatus(200);
        }
    }

    /**
     * Audit Seluruh Halaman Panel Admin (Index & Create)
     */
    public function test_audit_all_admin_index_and_create_routes(): void
    {
        $adminRoutes = [
            route('admin.dashboard'),
            route('admin.profile.edit'),
            route('admin.officials.index'),
            route('admin.officials.create'),
            route('admin.news.index'),
            route('admin.news.create'),
            route('admin.news-categories.index'),
            route('admin.events.index'),
            route('admin.events.create'),
            route('admin.galleries.index'),
            route('admin.galleries.create'),
            route('admin.statistics.index'),
            route('admin.statistics.create'),
            route('admin.budget.index'),
            route('admin.budget.create'),
            route('admin.aspirations.index'),
            route('admin.admin-services.index'),
            route('admin.admin-services.create'),
            route('admin.service-requests.index'),
            route('admin.market-listings.index'),
            route('admin.market-listings.create'),
            route('admin.users.index'),
            route('admin.users.create'),
            route('admin.audit-logs.index'),
        ];

        foreach ($adminRoutes as $url) {
            $response = $this->actingAs($this->admin)->get($url);
            $response->assertStatus(200);
        }
    }

    /**
     * Audit Seluruh Form Edit & Show di Panel Admin
     */
    public function test_audit_all_admin_edit_and_show_routes(): void
    {
        // 1. Aparatur Edit
        $official = Official::first();
        if ($official) {
            $this->actingAs($this->admin)->get(route('admin.officials.edit', $official))->assertStatus(200);
        }

        // 2. Berita Edit
        $news = News::first();
        if ($news) {
            $this->actingAs($this->admin)->get(route('admin.news.edit', $news))->assertStatus(200);
        }

        // 3. Agenda Edit
        $event = Event::first();
        if ($event) {
            $this->actingAs($this->admin)->get(route('admin.events.edit', $event))->assertStatus(200);
        }

        // 4. Galeri Show & Edit
        $gallery = Gallery::first();
        if ($gallery) {
            $this->actingAs($this->admin)->get(route('admin.galleries.show', $gallery))->assertStatus(200);
            $this->actingAs($this->admin)->get(route('admin.galleries.edit', $gallery))->assertStatus(200);
        }

        // 5. Statistik Edit
        $stat = PopulationStatistic::first();
        if ($stat) {
            $this->actingAs($this->admin)->get(route('admin.statistics.edit', $stat))->assertStatus(200);
        }

        // 6. APBDes Edit
        $budget = BudgetReport::first();
        if ($budget) {
            $this->actingAs($this->admin)->get(route('admin.budget.edit', $budget))->assertStatus(200);
        }

        // 7. Aspirasi Show
        $aspiration = Aspiration::first();
        if ($aspiration) {
            $this->actingAs($this->admin)->get(route('admin.aspirations.show', $aspiration))->assertStatus(200);
        }

        // 8. Layanan Edit
        $service = Service::first();
        if ($service) {
            $this->actingAs($this->admin)->get(route('admin.admin-services.edit', $service))->assertStatus(200);
        }

        // 9. Permohonan Surat Show
        $sr = ServiceRequest::first();
        if ($sr) {
            $this->actingAs($this->admin)->get(route('admin.service-requests.show', $sr))->assertStatus(200);
        }

        // 10. Lapak Edit
        $listing = MarketListing::first();
        if ($listing) {
            $this->actingAs($this->admin)->get(route('admin.market-listings.edit', $listing))->assertStatus(200);
        }

        // 11. Pengguna Edit
        $this->actingAs($this->admin)->get(route('admin.users.edit', $this->admin))->assertStatus(200);

        // 12. Audit Log Show
        $log = AuditLog::first();
        if ($log) {
            $this->actingAs($this->admin)->get(route('admin.audit-logs.show', $log))->assertStatus(200);
        }
    }

    /**
     * Audit Redirect Aliases untuk Menu Admin
     */
    public function test_audit_admin_route_aliases(): void
    {
        $this->actingAs($this->admin)->get('/admin/layanan')->assertRedirect(route('admin.admin-services.index'));
        $this->actingAs($this->admin)->get('/admin/pengajuan-layanan')->assertRedirect(route('admin.service-requests.index'));
        $this->actingAs($this->admin)->get('/admin/fasilitas')->assertRedirect(route('admin.profile.edit'));
        $this->actingAs($this->admin)->get('/admin/pengaturan')->assertRedirect(route('admin.profile.edit'));
    }
}
