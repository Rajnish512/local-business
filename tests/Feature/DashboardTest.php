<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_admins_can_visit_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard', absolute: false));
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_non_admins_cannot_visit_the_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.dashboard'))->assertForbidden();
    }
}
