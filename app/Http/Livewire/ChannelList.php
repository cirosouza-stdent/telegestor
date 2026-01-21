<?php

namespace App\Http\Livewire;

use App\Models\Channel;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class ChannelList extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public string $search = '';

    public string $status = 'all';

    public ?int $confirmingChannel = null;

    protected string $paginationTheme = 'tailwind';

    protected array $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => 'all'],
        'page' => ['except' => 1],
    ];

    public function mount(): void
    {
        $this->authorize('viewAny', Channel::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function confirmDeletion(int $channelId): void
    {
        $this->confirmingChannel = $channelId;
    }

    public function cancelDeletion(): void
    {
        $this->confirmingChannel = null;
    }

    public function deleteChannel(): void
    {
        if (! $this->confirmingChannel) {
            return;
        }

        $channel = Channel::find($this->confirmingChannel);

        if (! $channel) {
            $this->confirmingChannel = null;
            return;
        }

        $this->authorize('delete', $channel);

        $channel->delete();
        $this->confirmingChannel = null;
        session()->flash('status', 'Canal removido com sucesso.');
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.channel-list', [
            'channels' => $this->channels(),
        ]);
    }

    private function channels()
    {
        return Channel::query()
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($inner): void {
                    $inner->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('slug', 'like', '%' . $this->search . '%')
                        ->orWhere('telegram_channel_id', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->status !== 'all', function ($query): void {
                $query->where('status', $this->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }
}
