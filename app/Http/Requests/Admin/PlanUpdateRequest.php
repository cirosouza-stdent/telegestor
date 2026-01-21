<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PlanUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('plan')) ?? false;
    }

    public function rules(): array
    {
        $planId = $this->route('plan')?->id;

        return [
            'channel_id' => ['required', 'exists:channels,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:plans,slug,' . $planId],
            'description' => ['nullable', 'string'],
            'price_cents' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'interval' => ['required', 'in:day,week,month,year'],
            'interval_count' => ['required', 'integer', 'min:1', 'max:52'],
            'is_active' => ['required', 'boolean'],
            'metadata' => ['nullable', 'array'],
        ];
    }
}
