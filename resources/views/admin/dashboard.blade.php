@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <div class="rounded border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Bem-vindo de volta!</h2>
            <p class="mt-1 text-sm text-slate-600">Acompanhe a saúde das suas assinaturas e o desempenho financeiro dos seus canais em tempo real.</p>
        </div>

        <livewire:dashboard-stats />
    </div>
@endsection
