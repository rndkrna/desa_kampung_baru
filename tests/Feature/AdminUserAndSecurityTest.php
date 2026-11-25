<?php

namespace Tests\Feature;

use App\Helpers\FileUploadValidator;
use App\Models\Aspiration;
use App\Models\AuditLog;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminUserAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@desakampungbaru.id')->first()
            ?? User::factory()->create(['email' => 'admin@desakampungbaru.id']);
    }

    public function test_security_headers_are_present_in_responses(): void
    {
        $response = $this->get(route('home'));

        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_news_observer_records_audit_log_on_create_and_publish(): void
    {
        $this->actingAs($this->admin);

        $category = NewsCategory::first() ?? NewsCategory::create([
            'nama' => 'Pemerintahan',
            'slug' => 'pemerintahan',
        ]);

        $news = News::create([
            'news_category_id' => $category->id,
            'user_id'          => $this->admin->id,
            'judul'            => 'Berita Test Audit Log',
            'slug'             => 'berita-test-audit-log',
            'ringkasan'        => 'Ringkasan berita test audit log',
            'isi'              => 'Konten berita test audit log yang panjang.',
            'status'           => 'draft',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'aksi'       => 'create',
            'model_type' => News::class,
            'model_id'   => $news->id,
        ]);

        // Update status to published
        $news->update(['status' => 'published']);

        $this->assertDatabaseHas('audit_logs', [
            'aksi'       => 'publish',
            'model_type' => News::class,
            'model_id'   => $news->id,
        ]);
    }

    public function test_aspiration_observer_records_audit_log(): void
    {
        $aspiration = Aspiration::create([
            'nomor_referensi' => 'ASP-202611-TEST',
            'nama'            => 'Warga Uji',
            'judul'           => 'Aspirasi Uji Coba Keamanan',
            'isi'             => 'Perbaikan lampu jalan di RT 03 RW 02.',
            'kategori'        => 'Infrastruktur',
            'status'          => 'baru',
            'ip_address'      => '127.0.0.1',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'aksi'       => 'create',
            'model_type' => Aspiration::class,
            'model_id'   => $aspiration->id,
        ]);
    }

    public function test_admin_can_view_users_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.users.index'));
        $response->assertStatus(200);
        $response->assertSee('Pengguna');
        $response->assertSee('Hak Akses');
    }

    public function test_admin_can_create_new_user(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name'                  => 'Staf Pelayanan Baru',
            'email'                 => 'stafbaru@desakampungbaru.id',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role'                  => 'operator_layanan',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'stafbaru@desakampungbaru.id']);

        $newUser = User::where('email', 'stafbaru@desakampungbaru.id')->first();
        $this->assertTrue($newUser->hasRole('operator_layanan'));
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_admin_can_view_audit_logs(): void
    {
        AuditLog::record('test_action', null, 'Deskripsi log uji coba');

        $response = $this->actingAs($this->admin)->get(route('admin.audit-logs.index'));
        $response->assertStatus(200);
        $response->assertSee('Log Aktivitas Sistem');
        $response->assertSee('Deskripsi log uji coba');
    }
}
