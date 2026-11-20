<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_status(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_profile_page_status(): void
    {
        $response = $this->get('/profil');
        $response->assertStatus(200);
    }

    public function test_officials_page_status(): void
    {
        $response = $this->get('/pemerintahan');
        $response->assertStatus(200);
    }

    public function test_statistics_page_status(): void
    {
        $response = $this->get('/statistik');
        $response->assertStatus(200);
    }

    public function test_budget_page_status(): void
    {
        $response = $this->get('/transparansi');
        $response->assertStatus(200);
    }

    public function test_budget_detail_page_status(): void
    {
        $response = $this->get('/transparansi/2026');
        $response->assertStatus(200);
    }
}
