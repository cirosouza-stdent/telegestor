@extends('layouts.admin')

@section('title', 'Editar Plano')

@section('content')
    @can('manage plans')
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Editar Plano</h1>
                <p class="text-sm text-gray-600">Ajuste o plano e mantenha os dados alinhados com o provedor de pagamentos.</p>
            </div>
            <a href="{{ route('admin.plans.show', $plan) }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">Ver detalhes</a>
        </div>

        <livewire:plan-form :plan="$plan" />
    @else
        <div class="rounded bg-yellow-50 p-4 text-sm text-yellow-700">
            Você não tem permissão para editar planos.
        </div>
    @endcan
@endsection
