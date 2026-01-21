@extends('layouts.admin')

@section('title', 'Canais')

@section('content')
    @can('manage channels')
        <livewire:channel-list />
    @else
        <div class="rounded bg-yellow-50 p-4 text-sm text-yellow-700">
            Você não tem permissão para visualizar os canais.
        </div>
    @endcan
@endsection
