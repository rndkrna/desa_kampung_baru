<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_unauthenticated_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_staff_can_access_admin_dashboard(): void
    {
        $admin = User::where('email', 'admin@desakampungbaru.id')->first();
        $this->assertNotNull($admin);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ringkasan Sistem');
        $response->assertSee('Berita Terbit');
        $response->assertSee('Permohonan Baru');
    }

    public function test_dashboard_redirects_to_admin_dashboard(): void
    {
        $admin = User::where('email', 'admin@desakampungbaru.id')->first();

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertRedirect(route('admin.dashboard'));
    }
}
