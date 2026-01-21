<?php

namespace Tests\Unit;

use App\Jobs\ProcessTelegramWebhook;
use App\Models\WebhookEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcessTelegramWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_marks_event_as_processed(): void
    {
        $event = WebhookEvent::factory()->create(['status' => 'pending']);

        $job = new ProcessTelegramWebhook($event);
        $job->handle();

        $this->assertDatabaseHas('webhook_events', [
            'id' => $event->id,
            'status' => 'processed',
        ]);

        $this->assertNotNull($event->fresh()->processed_at);
    }
}
