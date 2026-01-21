<?php

namespace Database\Factories;

use App\Models\WebhookEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

class WebhookEventFactory extends Factory
{
    protected $model = WebhookEvent::class;

    public function definition(): array
    {
        return [
            'source' => 'telegram',
            'event_type' => 'message',
            'external_id' => (string) $this->faker->unique()->randomNumber(),
            'payload' => ['message' => $this->faker->sentence()],
            'status' => 'pending',
        ];
    }
}
