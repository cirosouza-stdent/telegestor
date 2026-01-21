@extends('layouts.admin')

@section('title', 'Detalhes do Plano')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ $plan->name }}</h1>
            <p class="text-sm text-gray-600">Slug: {{ $plan->slug }}</p>
        </div>
        @can('manage plans')
            <a href="{{ route('admin.plans.edit', $plan) }}" class="inline-flex items-center rounded bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">Editar</a>
        @endcan
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded-lg p-6 space-y-3">
            <h2 class="text-lg font-medium text-gray-800">Informações Gerais</h2>
            <div>
                <span class="text-sm font-medium text-gray-600">Canal:</span>
                <p class="text-sm text-gray-800">{{ optional($plan->channel)->name ?? '—' }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Preço:</span>
                <p class="text-sm text-gray-800">R$ {{ number_format($plan->price_cents / 100, 2, ',', '.') }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Intervalo:</span>
                <p class="text-sm text-gray-800">{{ ucfirst($plan->interval) }} (x{{ $plan->interval_count }})</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Status:</span>
                <p class="text-sm text-gray-800">{{ $plan->is_active ? 'Ativo' : 'Inativo' }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Criado em:</span>
                <p class="text-sm text-gray-800">{{ optional($plan->created_at)->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-800 mb-3">Descrição</h2>
            <p class="text-sm text-gray-700">{{ $plan->description ?: 'Nenhuma descrição informada.' }}</p>
        </div>
    </div>
@endsection
