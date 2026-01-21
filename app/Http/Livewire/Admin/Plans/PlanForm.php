<?php

namespace App\Http\Livewire\Admin\Plans;

use App\Models\Channel;
use App\Models\Plan;
use Illuminate\Validation\Rule;
use Livewire\Component;

class PlanForm extends Component
{
    public ?Plan $plan = null;

    public array $channels = [];

    public int|string $channel_id = '';

    public string $name = '';

    public string $slug = '';

    public ?string $description = null;

    public int $price_cents = 0;

    public string $currency = 'BRL';

    public string $interval = 'month';

    public int $interval_count = 1;

    public string $is_active = '1';

    protected array $messages = [
        'channel_id.required' => 'Selecione o canal associado.',
        'channel_id.exists' => 'Canal selecionado inválido.',
        'name.required' => 'Informe o nome do plano.',
        'slug.required' => 'Informe o slug do plano.',
        'slug.unique' => 'Este slug já está em uso.',
        'slug.alpha_dash' => 'O slug deve conter apenas letras, números, hífens e underscores.',
        'price_cents.required' => 'Informe o preço em centavos.',
        'price_cents.integer' => 'O preço deve ser um inteiro.',
        'price_cents.min' => 'O preço deve ser maior ou igual a zero.',
        'currency.required' => 'Informe a moeda.',
        'currency.size' => 'A moeda deve ter 3 caracteres.',
        'interval.required' => 'Selecione o intervalo.',
        'interval.in' => 'Intervalo inválido.',
        'interval_count.required' => 'Informe a quantidade do intervalo.',
        'interval_count.integer' => 'A quantidade de intervalos deve ser um número inteiro.',
        'interval_count.between' => 'A quantidade de intervalos deve estar entre 1 e 52.',
        'is_active.in' => 'Valor de status inválido.',
    ];

    public function mount(?Plan $plan = null): void
    {
        $this->plan = $plan;
        $this->channels = Channel::orderBy('name')->pluck('name', 'id')->toArray();

        if ($plan) {
            $this->channel_id = $plan->channel_id;
            $this->name = $plan->name;
            $this->slug = $plan->slug;
            $this->description = $plan->description;
            $this->price_cents = $plan->price_cents;
            $this->currency = $plan->currency;
            $this->interval = $plan->interval;
            $this->interval_count = $plan->interval_count;
            $this->is_active = $plan->is_active ? '1' : '0';
        }
    }

    public function save()
    {
        $validated = $this->validate($this->rules());

        $validated['channel_id'] = (int) $validated['channel_id'];
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);
        $validated['metadata'] = $this->plan?->metadata ?? [];

        if ($this->plan) {
            $this->plan->update($validated);
            session()->flash('status', 'Plano atualizado com sucesso.');
        } else {
            $this->plan = Plan::create($validated);
            session()->flash('status', 'Plano criado com sucesso.');
        }

        return redirect()->route('admin.plans.edit', $this->plan);
    }

    public function render()
    {
        return view('livewire.admin.plans.plan-form');
    }

    protected function rules(): array
    {
        $planId = $this->plan?->id;

        return [
            'channel_id' => ['required', 'exists:channels,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('plans', 'slug')->ignore($planId),
            ],
            'description' => ['nullable', 'string'],
            'price_cents' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'interval' => ['required', Rule::in(['day', 'week', 'month', 'year'])],
            'interval_count' => ['required', 'integer', 'between:1,52'],
            'is_active' => ['required', Rule::in(['0', '1'])],
        ];
    }
}
