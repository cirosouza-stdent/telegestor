<?php

namespace Database\Factories;

use App\Models\Channel;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        $channel = Channel::factory()->create();
        $plan = Plan::factory()->create(['channel_id' => $channel->id]);

        return [
            'user_id' => User::factory(),
            'channel_id' => $channel->id,
            'plan_id' => $plan->id,
            'status' => 'pending',
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
            'metadata' => [],
        ];
    }
}
