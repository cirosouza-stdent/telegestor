<?php

namespace Tests\Feature;

use App\Http\Livewire\DashboardStats;
use App\Models\Channel;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireDashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_dashboard_stats_component_renders_latest_metrics(): void
    {
        Carbon::setTestNow(Carbon::create(2024, 5, 15, 12));

        $user = User::factory()->create();
        $channel = Channel::factory()->create(['status' => 'active']);
        $plan = Plan::factory()->create(['channel_id' => $channel->id]);

        $activeSubscription = Subscription::create([
            'user_id' => $user->id,
            'channel_id' => $channel->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now()->subMonths(2),
            'ends_at' => now()->addMonths(1),
            'metadata' => [],
        ]);

        $canceledSubscription = Subscription::create([
            'user_id' => User::factory()->create()->id,
            'channel_id' => $channel->id,
            'plan_id' => $plan->id,
            'status' => 'canceled',
            'starts_at' => now()->subMonths(3),
            'ends_at' => now()->addMonth(),
            'canceled_at' => now()->startOfMonth(),
            'metadata' => [],
        ]);
        $canceledSubscription->touch();

        Payment::create([
            'subscription_id' => $activeSubscription->id,
            'amount_cents' => 15000,
            'currency' => 'BRL',
            'provider' => 'pix',
            'status' => 'paid',
            'transaction_id' => 'test-123',
            'payload' => [],
            'paid_at' => now()->subDay(),
        ]);

        Payment::create([
            'subscription_id' => $activeSubscription->id,
            'amount_cents' => 12500,
            'currency' => 'BRL',
            'provider' => 'pix',
            'status' => 'paid',
            'transaction_id' => 'test-456',
            'payload' => [],
            'paid_at' => now()->subMonths(1),
        ]);

        Livewire::test(DashboardStats::class)
            ->assertSee('Assinantes ativos')
            ->assertSee('R$ 150,00')
            ->assertSee('Novas assinaturas');

        Carbon::setTestNow();
    }
}
