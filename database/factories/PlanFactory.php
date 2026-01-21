<?php

namespace Database\Factories;

use App\Models\Channel;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PlanFactory extends Factory
{
    protected $model = Plan::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);

        return [
            'channel_id' => Channel::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name . '-' . $this->faker->unique()->randomNumber()),
            'description' => $this->faker->sentence(),
            'price_cents' => $this->faker->numberBetween(1000, 10000),
            'currency' => 'BRL',
            'interval' => 'month',
            'interval_count' => 1,
            'is_active' => true,
        ];
    }
}
