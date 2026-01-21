<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_admin_can_access_channel_and_plan_routes(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin);

        $this->get('/admin/channels')->assertOk();
        $this->get('/admin/channels/create')->assertOk();
        $this->get('/admin/plans')->assertOk();
        $this->get('/admin/plans/create')->assertOk();
    }

    public function test_non_admin_is_forbidden(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->get('/admin/channels')->assertForbidden();
        $this->get('/admin/plans')->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/channels')->assertRedirect('/login');
        $this->get('/admin/plans')->assertRedirect('/login');
    }
}
