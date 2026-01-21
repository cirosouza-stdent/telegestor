<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Painel Administrativo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div class="flex min-h-screen">
        <aside class="hidden w-72 flex-shrink-0 bg-slate-900 text-slate-100 md:flex md:flex-col">
            <div class="px-6 py-8">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 text-xl font-semibold text-indigo-300">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-indigo-500 text-white">TG</span>
                    Telegestor
                </a>
                <p class="mt-3 text-xs text-slate-400">Monitoramento em tempo real de canais, planos e assinaturas.</p>
            </div>
            <nav class="mt-4 flex-1 space-y-1 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center rounded px-3 py-2 text-sm font-medium hover:bg-indigo-500/10 hover:text-indigo-300 @if(request()->routeIs('admin.dashboard')) bg-indigo-500/20 text-indigo-200 @endif">
                    <span class="mr-2 text-lg">📊</span>
                    Dashboard
                </a>
                <a href="{{ route('admin.channels.index') }}" class="flex items-center rounded px-3 py-2 text-sm font-medium hover:bg-indigo-500/10 hover:text-indigo-300 @if(request()->routeIs('admin.channels.*')) bg-indigo-500/20 text-indigo-200 @endif">
                    <span class="mr-2 text-lg">📡</span>
                    Canais
                </a>
                <a href="{{ route('admin.plans.index') }}" class="flex items-center rounded px-3 py-2 text-sm font-medium hover:bg-indigo-500/10 hover:text-indigo-300 @if(request()->routeIs('admin.plans.*')) bg-indigo-500/20 text-indigo-200 @endif">
                    <span class="mr-2 text-lg">💼</span>
                    Planos
                </a>
                <a href="{{ url('/admin/subscriptions') }}" class="flex items-center rounded px-3 py-2 text-sm font-medium hover:bg-indigo-500/10 hover:text-indigo-300">
                    <span class="mr-2 text-lg">🧾</span>
                    Assinaturas
                </a>
                <a href="{{ url('/admin/reports') }}" class="flex items-center rounded px-3 py-2 text-sm font-medium hover:bg-indigo-500/10 hover:text-indigo-300">
                    <span class="mr-2 text-lg">📈</span>
                    Relatórios
                </a>
            </nav>
            <div class="px-6 py-6 text-xs text-slate-500">
                Sessão iniciada como <span class="font-semibold text-slate-300">{{ auth()->user()->name ?? 'Administrador' }}</span>
            </div>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col">
            <header class="border-b border-slate-200 bg-white/80 backdrop-blur">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <div>
                        <h1 class="text-lg font-semibold text-slate-900">@yield('title', 'Painel Administrativo')</h1>
                        <p class="text-xs text-slate-500">Monitoramento contínuo de métricas de assinatura.</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="hidden text-sm font-medium text-slate-600 md:inline">{{ auth()->user()->email ?? 'admin@telegestor.local' }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center rounded border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                Sair
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
                @if (session('status'))
                    <div class="mb-4 rounded border border-green-200 bg-green-50 p-4 text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
