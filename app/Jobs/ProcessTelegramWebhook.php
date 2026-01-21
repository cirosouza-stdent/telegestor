<?php

namespace App\Jobs;

use App\Models\WebhookEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessTelegramWebhook implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(private readonly WebhookEvent $event)
    {
    }

    public function handle(): void
    {
        Log::info('Processando webhook do Telegram', ['event_id' => $this->event->id]);

        // TODO: Implementar parsing do payload, atualizar assinaturas e criar ações necessárias.

        $this->event->update([
            'status' => 'processed',
            'processed_at' => now(),
        ]);
    }
}
