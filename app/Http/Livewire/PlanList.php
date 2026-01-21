<?php

namespace App\Http\Livewire;

use App\Models\Plan;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;

class PlanList extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public string $search = '';

    public string $status = 'all';

    public ?int $confirmingPlan = null;

    protected string $paginationTheme = 'tailwind';

    protected array $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => 'all'],
        'page' => ['except' => 1],
    ];

    public function mount(): void
    {
        $this->authorize('viewAny', Plan::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function confirmDeletion(int $planId): void
    {
        $this->confirmingPlan = $planId;
    }

    public function cancelDeletion(): void
    {
        $this->confirmingPlan = null;
    }

    public function deletePlan(): void
    {
        if (! $this->confirmingPlan) {
            return;
        }

        $plan = Plan::find($this->confirmingPlan);

        if (! $plan) {
            $this->confirmingPlan = null;
            return;
        }

        $this->authorize('delete', $plan);

        $plan->delete();
        $this->confirmingPlan = null;
        session()->flash('status', 'Plano removido com sucesso.');
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.plan-list', [
            'plans' => $this->plans(),
        ]);
    }

    private function plans()
    {
        return Plan::query()
            ->with('channel')
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($inner): void {
                    $inner->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('slug', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->status !== 'all', function ($query): void {
                $query->where('is_active', $this->status === 'active');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }
}
