<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ChannelUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('channel')) ?? false;
    }

    public function rules(): array
    {
        $channelId = $this->route('channel')?->id;

        return [
            'telegram_channel_id' => ['required', 'string', 'max:255', 'unique:channels,telegram_channel_id,' . $channelId],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:channels,slug,' . $channelId],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive,archived'],
        ];
    }
}
