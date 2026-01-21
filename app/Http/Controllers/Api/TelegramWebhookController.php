<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessTelegramWebhook;
use App\Models\WebhookEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // TODO: Validar assinatura do Telegram assim que a configuração estiver disponível.

        $event = WebhookEvent::create([
            'source' => 'telegram',
            'event_type' => $request->input('message.chat.type', 'unknown'),
            'external_id' => $request->input('update_id'),
            'payload' => $request->all(),
        ]);

        ProcessTelegramWebhook::dispatch($event);

        Log::info('Webhook do Telegram recebido', ['event_id' => $event->id]);

        return response()->json(['ok' => true]);
    }
}
