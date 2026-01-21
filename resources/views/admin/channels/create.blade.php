@extends('layouts.admin')

@section('title', 'Novo Canal')

@section('content')
    @can('manage channels')
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Cadastrar Canal</h1>
            <p class="text-sm text-gray-600">Preencha os dados do canal para disponibilizar aos assinantes.</p>
        </div>

        <livewire:channel-form />
    @else
        <div class="rounded bg-yellow-50 p-4 text-sm text-yellow-700">
            Você não tem permissão para criar novos canais.
        </div>
    @endcan
@endsection
