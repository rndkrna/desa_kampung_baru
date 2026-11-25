<?php

namespace Tests\Feature;

use App\Models\BudgetReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBudgetTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@desakampungbaru.id')->first();
    }

    public function test_guest_cannot_access_admin_budget(): void
    {
        $response = $this->get(route('admin.budget.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_view_budget_index_without_errors(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.budget.index'));

        $response->assertStatus(200);
        $response->assertSee('Laporan APBDes');
        $response->assertViewHas('budgets');
    }

    public function test_admin_can_view_budget_create(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.budget.create'));
        $response->assertStatus(200);
    }

    public function test_admin_can_toggle_budget_publish(): void
    {
        $budget = BudgetReport::first();
        if ($budget) {
            $initialStatus = $budget->is_published;
            $response = $this->actingAs($this->admin)->patch(route('admin.budget.toggle-publish', $budget));
            $response->assertSessionHas('success');
            $this->assertEquals(!$initialStatus, $budget->fresh()->is_published);
        }
    }
}
