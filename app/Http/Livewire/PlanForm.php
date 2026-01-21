<?php

namespace App\Http\Livewire;

use App\Models\Channel;
use App\Models\Plan;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\Rule;
use Livewire\Component;

class PlanForm extends Component
{
    use AuthorizesRequests;

    public ?Plan $plan = null;

    public array $channels = [];

    public string $channel_id = '';

    public string $name = '';

    public string $slug = '';

    public ?string $description = null;

    public string $price_cents = '';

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
        'price_cents.integer' => 'O preço deve ser um número inteiro.',
        'price_cents.min' => 'O preço deve ser maior que zero.',
        'currency.required' => 'Informe a moeda.',
        'currency.size' => 'A moeda deve ter 3 caracteres.',
        'interval.required' => 'Selecione o intervalo.',
        'interval.in' => 'Intervalo inválido.',
        'interval_count.required' => 'Informe a quantidade de intervalos.',
        'interval_count.integer' => 'A quantidade de intervalos deve ser um número inteiro.',
        'interval_count.min' => 'A quantidade de intervalos deve ser no mínimo 1.',
        'interval_count.max' => 'A quantidade de intervalos deve ser no máximo 52.',
        'is_active.required' => 'Informe o status do plano.',
        'is_active.in' => 'Valor de status inválido.',
    ];

    public function mount(?Plan $plan = null): void
    {
        $this->channels = Channel::orderBy('name')->pluck('name', 'id')->toArray();

        if ($plan) {
            $this->authorize('update', $plan);

            $this->plan = $plan;
            $this->channel_id = (string) $plan->channel_id;
            $this->name = $plan->name;
            $this->slug = $plan->slug;
            $this->description = $plan->description;
            $this->price_cents = (string) $plan->price_cents;
            $this->currency = $plan->currency;
            $this->interval = $plan->interval;
            $this->interval_count = $plan->interval_count;
            $this->is_active = $plan->is_active ? '1' : '0';
        } else {
            $this->authorize('create', Plan::class);
        }
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        $data = $this->validate();

        $payload = [
            'channel_id' => (int) $data['channel_id'],
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'price_cents' => (int) $data['price_cents'],
            'currency' => strtoupper($data['currency']),
            'interval' => $data['interval'],
            'interval_count' => (int) $data['interval_count'],
            'is_active' => $data['is_active'] === '1',
        ];

        if ($this->plan) {
            $this->plan->update($payload);
            session()->flash('status', 'Plano atualizado com sucesso.');
        } else {
            $this->plan = Plan::create($payload);
            session()->flash('status', 'Plano criado com sucesso.');
        }

        // TODO: Integrar atualização com o provedor de pagamentos (Stripe/PIX) após salvar o plano.

        return redirect()->route('admin.plans.edit', $this->plan);
    }

    public function render()
    {
        return view('livewire.plan-form');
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
            'price_cents' => ['required', 'integer', 'min:1'],
            'currency' => ['required', 'string', 'size:3'],
            'interval' => ['required', Rule::in(['day', 'week', 'month', 'year'])],
            'interval_count' => ['required', 'integer', 'min:1', 'max:52'],
            'is_active' => ['required', Rule::in(['0', '1'])],
        ];
    }
}
