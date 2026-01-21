@extends('layouts.admin')

@section('title', 'Novo Plano')

@section('content')
    @can('manage plans')
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Cadastrar Plano</h1>
            <p class="text-sm text-gray-600">Defina as informações de cobrança e disponibilidade do plano.</p>
        </div>

        <livewire:plan-form />
    @else
        <div class="rounded bg-yellow-50 p-4 text-sm text-yellow-700">
            Você não tem permissão para criar novos planos.
        </div>
    @endcan
@endsection
