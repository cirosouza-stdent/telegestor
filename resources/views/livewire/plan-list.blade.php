<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Planos</h1>
            <p class="text-sm text-gray-600">Organize os planos de assinatura disponíveis.</p>
        </div>
        @can('manage plans')
            <a href="{{ route('admin.plans.create') }}" class="inline-flex items-center rounded bg-blue-500 px-4 py-2 text-sm font-medium text-white hover:bg-blue-600">Novo Plano</a>
        @endcan
    </div>

    <div class="bg-white shadow rounded-lg p-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <label for="plan-search" class="block text-sm font-medium text-gray-700">Buscar</label>
                <input id="plan-search" type="text" wire:model.debounce.500ms="search" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" placeholder="Busque por nome ou slug" />
            </div>
            <div>
                <label for="plan-status" class="block text-sm font-medium text-gray-700">Status</label>
                <select id="plan-status" wire:model="status" class="mt-1 block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <option value="all">Todos</option>
                    <option value="active">Ativos</option>
                    <option value="inactive">Inativos</option>
                </select>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nome</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Canal</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Valor</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Intervalo</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                    <th scope="col" class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($plans as $plan)
                    <tr wire:key="plan-{{ $plan->id }}">
                        <td class="px-4 py-3 text-sm text-gray-900">
                            <div class="font-semibold">{{ $plan->name }}</div>
                            <div class="text-xs text-gray-500">{{ $plan->slug }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ optional($plan->channel)->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">R$ {{ number_format($plan->price_cents / 100, 2, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ ucfirst($plan->interval) }} (x{{ $plan->interval_count }})</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $plan->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $plan->is_active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-right">
                            @can('manage plans')
                                @if ($confirmingPlan === $plan->id)
                                    <div class="space-x-2">
                                        <button type="button" wire:click="deletePlan" class="inline-flex items-center rounded bg-red-500 px-3 py-1 text-xs font-semibold text-white hover:bg-red-600">Confirmar</button>
                                        <button type="button" wire:click="cancelDeletion" class="inline-flex items-center rounded bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-300">Cancelar</button>
                                    </div>
                                @else
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.plans.edit', $plan) }}" class="inline-flex items-center rounded bg-blue-500 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-600">Editar</a>
                                        <button type="button" wire:click="confirmDeletion({{ $plan->id }})" class="inline-flex items-center rounded bg-red-500 px-3 py-1 text-xs font-semibold text-white hover:bg-red-600">Excluir</button>
                                    </div>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">Nenhum plano encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $plans->links() }}
        </div>
    </div>
</div>
