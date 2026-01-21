@extends('layouts.admin')

@section('title', 'Editar Canal')

@section('content')
    @can('manage channels')
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Editar Canal</h1>
                <p class="text-sm text-gray-600">Atualize os dados do canal e sincronize com o Telegram conforme necessário.</p>
            </div>
            <a href="{{ route('admin.channels.show', $channel) }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">Ver detalhes</a>
        </div>

        <livewire:channel-form :channel="$channel" />
    @else
        <div class="rounded bg-yellow-50 p-4 text-sm text-yellow-700">
            Você não tem permissão para editar canais.
        </div>
    @endcan
@endsection
