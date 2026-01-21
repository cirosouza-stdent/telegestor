<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar - Telegestor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-indigo-900 to-slate-900 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="bg-white/95 shadow-xl rounded-lg px-8 py-10">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-slate-900">Painel Administrativo</h1>
                <p class="text-sm text-slate-600">Entre com suas credenciais para continuar.</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">E-mail</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 block w-full rounded border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring focus:ring-indigo-200 focus:ring-opacity-50" placeholder="seuemail@exemplo.com" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Senha</label>
                    <input id="password" type="password" name="password" required class="mt-1 block w-full rounded border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring focus:ring-indigo-200 focus:ring-opacity-50" placeholder="••••••••" />
                </div>

                <div class="flex items-center justify-between">
                    <div class="text-xs text-slate-500">Apenas usuários autorizados.</div>
                    <button type="submit" class="inline-flex items-center rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2">
                        Entrar
                    </button>
                </div>
            </form>
        </div>
        <p class="mt-6 text-center text-xs text-slate-300">
            © {{ date('Y') }} Telegestor. Todos os direitos reservados.
        </p>
    </div>
</body>
</html>
