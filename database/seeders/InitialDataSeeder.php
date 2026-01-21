<?php

namespace Database\Seeders;

use App\Models\Channel;
use App\Models\Plan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        $channel = Channel::firstOrCreate(
            ['slug' => 'demo-channel'],
            [
                'telegram_channel_id' => '@demo_channel',
                'name' => 'Demo Channel',
                'description' => 'Canal demonstrativo para onboarding da plataforma.',
                'status' => 'active',
            ]
        );

        Plan::firstOrCreate(
            ['slug' => 'demo-monthly-plan'],
            [
                'channel_id' => $channel->id,
                'name' => 'Monthly Plan',
                'description' => 'Plano mensal padrão para testes.',
                'price_cents' => 9900,
                'currency' => 'BRL',
                'interval' => 'month',
                'interval_count' => 1,
                'is_active' => true,
                'metadata' => [
                    'reference' => Str::uuid()->toString(),
                ],
            ]
        );
    }
}
