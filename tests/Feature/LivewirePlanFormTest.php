<?php

namespace Tests\Feature;

use App\Models\Channel;
use App\Models\Plan;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LivewirePlanFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_admin_can_create_plan(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $channel = Channel::factory()->create();

        Livewire::actingAs($admin)
            ->test(\App\Http\Livewire\PlanForm::class)
            ->set('channel_id', (string) $channel->id)
            ->set('name', 'Plano Premium')
            ->set('slug', 'plano-premium')
            ->set('description', 'Oferta mensal para membros premium.')
            ->set('price_cents', '9900')
            ->set('currency', 'BRL')
            ->set('interval', 'month')
            ->set('interval_count', 1)
            ->set('is_active', '1')
            ->call('save');

        $plan = Plan::where('slug', 'plano-premium')->first();

        $this->assertNotNull($plan);
        $this->assertEquals(9900, $plan->price_cents);
    }

    public function test_price_must_be_greater_than_zero(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $channel = Channel::factory()->create();

        Livewire::actingAs($admin)
            ->test(\App\Http\Livewire\PlanForm::class)
            ->set('channel_id', (string) $channel->id)
            ->set('name', 'Plano Básico')
            ->set('slug', 'plano-basico')
            ->set('price_cents', '0')
            ->set('currency', 'BRL')
            ->set('interval', 'month')
            ->set('interval_count', 1)
            ->set('is_active', '1')
            ->call('save')
            ->assertHasErrors(['price_cents' => 'min']);
    }
}
