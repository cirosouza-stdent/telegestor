<?php

namespace Tests\Feature;

use App\Jobs\ProcessTelegramWebhook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TelegramWebhookControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_persists_webhook_event_and_dispatches_job(): void
    {
        Queue::fake();

        $payload = [
            'update_id' => 123456,
            'message' => [
                'chat' => [
                    'id' => -100123456,
                    'type' => 'channel',
                ],
                'text' => 'Olá desde o teste!',
            ],
        ];

        $response = $this->postJson('/api/telegram/webhook', $payload);

        $response->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('webhook_events', [
            'external_id' => '123456',
            'source' => 'telegram',
        ]);

        Queue::assertPushed(ProcessTelegramWebhook::class);
    }
}
