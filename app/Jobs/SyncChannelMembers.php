<?php

namespace App\Jobs;

use App\Models\Channel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncChannelMembers implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(private readonly Channel $channel)
    {
    }

    public function handle(): void
    {
        Log::info('Sincronizando membros do canal', ['channel_id' => $this->channel->id]);

        // TODO: Chamar API do Telegram para sincronizar membros e atualizar registros locais.

        $this->channel->update(['last_synced_at' => now()]);
    }
}
