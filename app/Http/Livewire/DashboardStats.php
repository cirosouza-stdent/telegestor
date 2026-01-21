<?php

namespace App\Http\Livewire;

use App\Models\Channel;
use App\Models\Payment;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DashboardStats extends Component
{
    public array $metrics = [];

    public array $series = [];

    public function mount(): void
    {
        $this->refreshStats();
    }

    public function refreshStats(): void
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();

        $activeSubscribers = Subscription::query()
            ->where('status', 'active')
            ->count();

        $monthlyRevenue = (float) Payment::query()
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$startOfMonth, $now])
            ->sum('amount_cents') / 100;

        $cancelledThisMonth = Subscription::query()
            ->where('status', 'canceled')
            ->whereBetween('updated_at', [$startOfMonth, $now])
            ->count();

        $totalTracked = max($activeSubscribers + $cancelledThisMonth, 1);
        $churnRate = round(($cancelledThisMonth / $totalTracked) * 100, 2);

        $this->metrics = [
            'activeSubscribers' => $activeSubscribers,
            'monthlyRevenue' => $monthlyRevenue,
            'churnRate' => $churnRate,
            'channelCount' => Channel::query()->count(),
        ];

        $this->series = [
            'revenue' => $this->buildMonthlyRevenueSeries($now),
            'subscriptions' => $this->buildMonthlySubscriptionSeries($now),
        ];
    }

    public function render(): View
    {
        return view('livewire.dashboard-stats');
    }

    /**
     * @return array<int, array{label: string, value: float}>
     */
    protected function buildMonthlyRevenueSeries(Carbon $now): array
    {
        $series = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $total = (float) Payment::query()
                ->where('status', 'paid')
                ->whereBetween('paid_at', [$start, $end])
                ->sum('amount_cents') / 100;

            $series[] = [
                'label' => $month->translatedFormat('M/Y'),
                'value' => $total,
            ];
        }

        return $series;
    }

    /**
     * @return array<int, array{label: string, value: int}>
     */
    protected function buildMonthlySubscriptionSeries(Carbon $now): array
    {
        $series = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $count = Subscription::query()
                ->whereBetween('created_at', [$start, $end])
                ->count();

            $series[] = [
                'label' => $month->translatedFormat('M/Y'),
                'value' => $count,
            ];
        }

        return $series;
    }
}
