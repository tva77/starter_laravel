<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Autenticação de Dois Fatores - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
            <h1 class="text-2xl font-bold mb-6 text-center">Autenticação de Dois Fatores</h1>

            <p class="mb-4 text-sm text-gray-600">
                Por favor, insira o código de autenticação do seu aplicativo autenticador.
            </p>

            @if ($errors->any())
                <div class="mb-4 text-red-600 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('two-factor.login') }}">
                @csrf

                <div class="mb-4">
                    <label for="code" class="block text-sm font-medium text-gray-700">Código de Autenticação</label>
                    <input id="code" type="text" name="code" autofocus
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Verificar
                    </button>
                </div>
            </form>

            <hr class="my-6">

            <p class="mb-4 text-sm text-gray-600">
                Ou use um dos seus códigos de recuperação.
            </p>

            <form method="POST" action="{{ route('two-factor.login') }}">
                @csrf

                <div class="mb-4">
                    <label for="recovery_code" class="block text-sm font-medium text-gray-700">Código de Recuperação</label>
                    <input id="recovery_code" type="text" name="recovery_code"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Usar Código de Recuperação
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
