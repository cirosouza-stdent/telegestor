<?php

namespace App\Http\Livewire;

use App\Models\Channel;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ChannelForm extends Component
{
    use AuthorizesRequests;

    public ?Channel $channel = null;

    public string $telegram_channel_id = '';

    public string $name = '';

    public string $slug = '';

    public ?string $description = null;

    public string $status = 'inactive';

    protected array $messages = [
        'telegram_channel_id.required' => 'Informe o identificador do canal no Telegram.',
        'telegram_channel_id.unique' => 'Este identificador já está cadastrado.',
        'name.required' => 'Informe o nome do canal.',
        'slug.required' => 'Informe o slug do canal.',
        'slug.alpha_dash' => 'O slug deve conter apenas letras, números, hífens e underscores.',
        'slug.unique' => 'Este slug já está em uso.',
        'status.required' => 'Selecione o status do canal.',
    ];

    public function mount(?Channel $channel = null): void
    {
        if ($channel) {
            $this->authorize('update', $channel);

            $this->channel = $channel;
            $this->telegram_channel_id = $channel->telegram_channel_id;
            $this->name = $channel->name;
            $this->slug = $channel->slug;
            $this->description = $channel->description;
            $this->status = $channel->status;
        } else {
            $this->authorize('create', Channel::class);
        }
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        $data = $this->validate();

        if ($this->channel) {
            $this->channel->update($data);
            session()->flash('status', 'Canal atualizado com sucesso.');
        } else {
            $this->channel = Channel::create($data);
            session()->flash('status', 'Canal criado com sucesso.');
        }

        // TODO: Integrar sincronização com a API do Telegram após salvar o canal.

        return redirect()->route('admin.channels.edit', $this->channel);
    }

    public function render()
    {
        return view('livewire.channel-form');
    }

    protected function rules(): array
    {
        $channelId = $this->channel?->id;

        return [
            'telegram_channel_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('channels', 'telegram_channel_id')->ignore($channelId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('channels', 'slug')->ignore($channelId),
            ],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive', 'archived'])],
        ];
    }
}
