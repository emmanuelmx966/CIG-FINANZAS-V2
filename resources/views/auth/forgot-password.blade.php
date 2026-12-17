@extends('layouts.guest')

@section('title', __('auth.forgot_password_title') . ' — ' . config('app.name'))

@section('content')
    <h1 class="text-2xl font-bold mb-2 text-center">{{ __('auth.forgot_password_title') }}</h1>
    <p class="text-center text-sm text-slate-600 mb-6">{{ __('auth.forgot_password_subtitle') }}</p>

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

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700">{{ __('auth.email') }}</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <button type="submit"
                class="w-full bg-blue-600 text-white rounded-lg py-2.5 font-semibold hover:bg-blue-700 transition">
            {{ __('auth.send_reset_link') }}
        </button>
    </form>

    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">{{ __('auth.back_to_login') }}</a>
    </p>
@endsection