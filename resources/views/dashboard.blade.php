<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 p-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Dashboard</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                    {{ __('auth.logout') }}
                </button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <p class="text-slate-700 text-lg">
                {{ __('auth.welcome', ['name' => auth()->user()->name]) }}
            </p>
            <p class="text-sm text-slate-500 mt-2">
                {{ __('auth.logged_in_as') }}: <strong>{{ auth()->user()->email }}</strong>
                ({{ auth()->user()->role }})
            </p>
        </div>
    </div>
</body>
</html>