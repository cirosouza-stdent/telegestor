<?php

namespace App\Http\Livewire\Admin\Plans;

use App\Models\Plan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class PlanList extends Component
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
        return view('livewire.admin.plans.plan-list', [
            'plans' => $this->plans(),
        ]);
    }

    private function plans(): LengthAwarePaginator
    {
        return Plan::query()
            ->with('channel')
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($inner): void {
                    $inner->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('slug', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->status !== 'all', fn ($query) => $query->where('is_active', $this->status === 'active'))
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }
}
