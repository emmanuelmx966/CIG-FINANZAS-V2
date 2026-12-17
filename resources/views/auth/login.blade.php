@extends('layouts.guest')

@section('title', __('auth.login_title') . ' — ' . config('app.name'))

@section('content')
    <h1 class="text-2xl font-bold mb-6 text-center">{{ __('auth.login_title') }}</h1>

    @if (session('status'))
        <div class="mb-4 p-3 bg-green-50 text-green-700 rounded text-sm">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 text-red-700 rounded text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700">{{ __('auth.email') }}</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">{{ __('auth.password') }}</label>
            <input type="password" name="password" required
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center">
                <input type="checkbox" name="remember" class="mr-2"> {{ __('auth.remember_me') }}
            </label>
            <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline">
                {{ __('auth.forgot_password') }}
            </a>
        </div>
        <button type="submit"
                class="w-full bg-blue-600 text-white rounded-lg py-2.5 font-semibold hover:bg-blue-700 transition">
            {{ __('auth.login_button') }}
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        {{ __('auth.no_account') }}
        <a href="{{ route('register') }}" class="text-blue-600 hover:underline">{{ __('auth.register_button') }}</a>
    </p>
@endsection