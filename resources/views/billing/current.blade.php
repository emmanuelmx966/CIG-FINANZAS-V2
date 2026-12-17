<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('billing.current_subscription') }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 p-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-8">{{ __('billing.current_subscription') }}</h1>

        @if (session('status'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 rounded text-sm">{{ session('status') }}</div>
        @endif

        @if ($subscription)
            <div class="bg-white p-6 rounded-xl shadow">
                <p><strong>{{ __('billing.plan_label') }}:</strong> {{ $subscription->plan->name_es }}</p>
                <p class="mt-2"><strong>{{ __('billing.status_label') }}:</strong> {{ $subscription->status }}</p>
                <p class="mt-2"><strong>{{ __('billing.billing_cycle_label') }}:</strong> {{ $subscription->billing_cycle }}</p>
                <p class="mt-2"><strong>{{ __('billing.renewal_label') }}:</strong> {{ $subscription->current_period_end?->format('Y-m-d') ?? '—' }}</p>

                @if ($subscription->isTrialing())
                    <p class="mt-2 text-green-600">Trial hasta {{ $subscription->trial_ends_at->format('Y-m-d') }}</p>
                @endif

                <form method="POST" action="{{ route('subscription.cancel') }}" class="mt-6">
                    @csrf
                    <button class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        {{ __('billing.cancel_button') }}
                    </button>
                </form>
            </div>
        @else
            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-slate-700">{{ __('billing.no_active_subscription') }}</p>
                <a href="{{ route('plans.index') }}" class="mt-4 inline-block text-blue-600 hover:underline">
                    Ver planes →
                </a>
            </div>
        @endif
    </div>
</body>
</html>