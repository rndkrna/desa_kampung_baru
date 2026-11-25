<?php

namespace Tests\Feature;

use App\Models\VillageProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_contact_page_renders_successfully(): void
    {
        $response = $this->get(route('contact.index'));

        $response->assertStatus(200);
        $response->assertSee('Hubungi Kami');
        $response->assertSee('Kantor Balai Desa');
        $response->assertSee('Peta Lokasi Kantor Desa');
    }
}
