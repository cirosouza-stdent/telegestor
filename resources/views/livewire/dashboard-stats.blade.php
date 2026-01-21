<div class="space-y-8" wire:init="refreshStats">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold text-slate-900">Visão Geral</h2>
        <button wire:click="refreshStats" type="button" class="inline-flex items-center gap-2 rounded border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            <span class="text-lg">🔄</span>
            Atualizar estatísticas
        </button>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-medium uppercase text-slate-500">Assinantes ativos</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($metrics['activeSubscribers'] ?? 0, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-slate-500">Usuários com assinatura ativa neste momento.</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-medium uppercase text-slate-500">Receita mensal</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">R$ {{ number_format($metrics['monthlyRevenue'] ?? 0.0, 2, ',', '.') }}</p>
            <p class="mt-2 text-xs text-slate-500">Pagamentos confirmados desde o início do mês.</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-medium uppercase text-slate-500">Churn estimado</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($metrics['churnRate'] ?? 0.0, 2, ',', '.') }}%</p>
            <p class="mt-2 text-xs text-slate-500">Cancelamentos no mês vs base ativa. <!-- TODO: substituir por cálculo com dados reais de churn. --></p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-medium uppercase text-slate-500">Canais monitorados</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($metrics['channelCount'] ?? 0, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-slate-500">Total de canais cadastrados na plataforma.</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2" x-data="{ revenue: @js($series['revenue'] ?? []), subs: @js($series['subscriptions'] ?? []) }">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">Receita por mês</h3>
                <span class="text-xs text-slate-500">Últimos 6 meses</span>
            </div>
            <div class="mt-6 flex items-end gap-3">
                <template x-for="point in revenue" :key="point.label">
                    <div class="flex w-full flex-col items-center gap-2">
                        <div class="flex h-36 w-full items-end rounded bg-indigo-50 p-1">
                            <div class="w-full rounded bg-indigo-500" :style="`height: ${Math.max(point.value, 0) === 0 ? 8 : (point.value / (Math.max(...revenue.map(r => r.value), 1)))*100}%`"></div>
                        </div>
                        <div class="text-center">
                            <p class="text-xs font-semibold text-slate-700" x-text="`R$ ${point.value.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`"></p>
                            <p class="text-[10px] uppercase text-slate-400" x-text="point.label"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">Novas assinaturas</h3>
                <span class="text-xs text-slate-500">Últimos 6 meses</span>
            </div>
            <div class="mt-6 space-y-4">
                <template x-for="point in subs" :key="point.label">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-900" x-text="point.label"></p>
                            <p class="text-xs text-slate-500">Assinaturas registradas</p>
                        </div>
                        <div class="relative flex h-2 w-40 overflow-hidden rounded-full bg-slate-200">
                            <div class="absolute inset-y-0 left-0 rounded-full bg-emerald-500" :style="`width: ${(point.value / (Math.max(...subs.map(r => r.value), 1)))*100}%`"></div>
                        </div>
                        <span class="text-sm font-semibold text-slate-800" x-text="point.value"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
