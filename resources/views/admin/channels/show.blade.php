@extends('layouts.admin')

@section('title', 'Detalhes do Canal')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ $channel->name }}</h1>
            <p class="text-sm text-gray-600">Slug: {{ $channel->slug }}</p>
        </div>
        @can('manage channels')
            <a href="{{ route('admin.channels.edit', $channel) }}" class="inline-flex items-center rounded bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">Editar</a>
        @endcan
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded-lg p-6 space-y-3">
            <h2 class="text-lg font-medium text-gray-800">Informações Gerais</h2>
            <div>
                <span class="text-sm font-medium text-gray-600">Identificador Telegram:</span>
                <p class="text-sm text-gray-800">{{ $channel->telegram_channel_id }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Status:</span>
                <p class="text-sm text-gray-800">{{ ucfirst($channel->status) }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Criado em:</span>
                <p class="text-sm text-gray-800">{{ optional($channel->created_at)->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Última sincronização:</span>
                <p class="text-sm text-gray-800">{{ optional($channel->last_synced_at)->format('d/m/Y H:i') ?? 'Nunca sincronizado' }}</p>
            </div>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-800 mb-3">Descrição</h2>
            <p class="text-sm text-gray-700">{{ $channel->description ?: 'Nenhuma descrição informada.' }}</p>
        </div>
    </div>
@endsection
