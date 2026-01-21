<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_subscription_and_payment(): void
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();

        $response = $this->postJson('/api/subscriptions', [
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'payment_provider' => 'stripe',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'channel_id' => $plan->channel_id,
        ]);

        $subscriptionId = $response->json('subscription_id');

        $this->assertDatabaseHas('payments', [
            'subscription_id' => $subscriptionId,
            'provider' => 'stripe',
            'status' => 'pending',
        ]);
    }

    public function test_it_returns_subscription_detail(): void
    {
        $subscription = Subscription::factory()->create();

        $response = $this->getJson('/api/subscriptions/' . $subscription->id);

        $response->assertOk()->assertJsonFragment([
            'id' => $subscription->id,
            'plan_id' => $subscription->plan_id,
        ]);
    }
}
