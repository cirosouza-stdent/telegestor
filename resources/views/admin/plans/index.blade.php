@extends('layouts.admin')

@section('title', 'Planos')

@section('content')
    @can('manage plans')
        <livewire:plan-list />
    @else
        <div class="rounded bg-yellow-50 p-4 text-sm text-yellow-700">
            Você não tem permissão para visualizar os planos.
        </div>
    @endcan
@endsection
