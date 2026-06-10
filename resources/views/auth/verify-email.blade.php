<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verificar Email - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
            <h1 class="text-2xl font-bold mb-6 text-center">Verifique seu Email</h1>

            @if (session('status') === 'verification-link-sent')
                <div class="mb-4 text-green-600 text-sm">
                    Um novo link de verificação foi enviado para seu email.
                </div>
            @endif

            <p class="mb-4 text-sm text-gray-600">
                Obrigado por se cadastrar! Antes de começar, verifique seu email clicando no link que enviamos.
            </p>

            <p class="mb-4 text-sm text-gray-600">
                Se você não recebeu o email, podemos enviar outro.
            </p>

            <form method="POST" action="{{ route('verification.send') }}" class="inline">
                @csrf
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Reenviar Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="inline ml-2">
                @csrf
                <button type="submit" class="text-sm text-gray-600 hover:text-gray-900 underline">
                    Sair
                </button>
            </form>
        </div>
    </div>
</body>
</html>
