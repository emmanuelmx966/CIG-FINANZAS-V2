@extends('layouts.guest')

@section('title', __('auth.register_title') . ' — ' . config('app.name'))

@section('content')
    <h1 class="text-2xl font-bold mb-6 text-center">{{ __('auth.register_title') }}</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 text-red-700 rounded text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700">{{ __('auth.name') }}</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">{{ __('auth.email') }}</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">{{ __('auth.password') }}</label>
            <input type="password" name="password" required
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">{{ __('auth.password_confirm') }}</label>
            <input type="password" name="password_confirmation" required
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <button type="submit"
                class="w-full bg-blue-600 text-white rounded-lg py-2.5 font-semibold hover:bg-blue-700 transition">
            {{ __('auth.register_button') }}
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        {{ __('auth.have_account') }}
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">{{ __('auth.login_button') }}</a>
    </p>
@endsection