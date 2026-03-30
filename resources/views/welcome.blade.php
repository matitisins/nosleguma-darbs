<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Quizzinho') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-white shadow rounded p-6 space-y-4">
            <div>
                <h1 class="text-2xl font-bold">Quizzinho</h1>
                <p class="text-sm text-gray-600">Login to play and save your score.</p>
            </div>

            <div class="flex gap-3">
                <a class="flex-1 text-center px-4 py-2 bg-black text-white rounded" href="{{ route('login') }}">
                    Log in
                </a>

                @if (Route::has('register'))
                    <a class="flex-1 text-center px-4 py-2 bg-gray-100 rounded" href="{{ route('register') }}">
                        Register
                    </a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>