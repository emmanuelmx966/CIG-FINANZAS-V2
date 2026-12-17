<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('billing.plan_label') }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 p-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-center">{{ __('billing.plan_label') }}</h1>

        @if (session('status'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 rounded text-sm">{{ session('status') }}</div>
        @endif

        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($plans as $plan)
                <div class="bg-white p-6 rounded-xl shadow">
                    <h2 class="text-xl font-bold">{{ $plan->name_es }}</h2>
                    <p class="text-slate-600 text-sm mt-2">{{ $plan->description_es }}</p>

                    <div class="mt-4">
                        <span class="text-3xl font-bold">${{ number_format((float) $plan->monthly_price, 2) }}</span>
                        <span class="text-slate-500 text-sm">/{{ __('billing.billing_cycle_label') }}</span>
                    </div>

                    @if ($plan->trial_days > 0)
                        <p class="mt-2 text-sm text-green-600">{{ $plan->trial_days }} días de prueba</p>
                    @endif

                    <form method="POST" action="{{ route('subscribe') }}" class="mt-6">
                        @csrf
                        <input type="hidden" name="plan_code" value="{{ $plan->code }}">
                        <input type="hidden" name="billing_cycle" value="monthly">
                        <button class="w-full bg-blue-600 text-white rounded-lg py-2 font-semibold hover:bg-blue-700 transition">
                            {{ __('billing.subscribe_button') }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>