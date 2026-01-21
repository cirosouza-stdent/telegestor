<?php

namespace App\Http\Livewire\Admin\Channels;

use App\Models\Channel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class ChannelList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = 'all';

    protected string $paginationTheme = 'bootstrap';

    protected array $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => 'all'],
        'page' => ['except' => 1],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.channels.channel-list', [
            'channels' => $this->channels(),
        ]);
    }

    private function channels(): LengthAwarePaginator
    {
        return Channel::query()
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($inner): void {
                    $inner->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('slug', 'like', '%' . $this->search . '%')
                        ->orWhere('telegram_channel_id', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->status !== 'all', fn ($query) => $query->where('status', $this->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }
}
