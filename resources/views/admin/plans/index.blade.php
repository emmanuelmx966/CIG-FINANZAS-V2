<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin · Planes — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 p-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-8">Planes (Admin)</h1>

        @if (session('status'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 rounded text-sm">{{ session('status') }}</div>
        @endif

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="p-3 text-left">Code</th>
                        <th class="p-3 text-left">Nombre (ES)</th>
                        <th class="p-3 text-left">Precio/mes</th>
                        <th class="p-3 text-left">Precio/año</th>
                        <th class="p-3 text-left">Trial</th>
                        <th class="p-3 text-left">Activo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($plans as $plan)
                        <tr class="border-t">
                            <td class="p-3 font-mono text-sm">{{ $plan->code }}</td>
                            <td class="p-3">{{ $plan->name_es }}</td>
                            <td class="p-3">${{ number_format((float) $plan->monthly_price, 2) }}</td>
                            <td class="p-3">${{ number_format((float) $plan->yearly_price, 2) }}</td>
                            <td class="p-3">{{ $plan->trial_days }} días</td>
                            <td class="p-3">{{ $plan->is_active ? 'Sí' : 'No' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>