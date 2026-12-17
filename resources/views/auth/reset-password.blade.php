@extends('layouts.guest')

@section('title', __('auth.reset_password_title') . ' — ' . config('app.name'))

@section('content')
    <h1 class="text-2xl font-bold mb-6 text-center">{{ __('auth.reset_password_title') }}</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 text-red-700 rounded text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label class="block text-sm font-medium text-slate-700">{{ __('auth.email') }}</label>
            <input type="email" name="email" value="{{ old('email', $email) }}" required
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">{{ __('auth.new_password') }}</label>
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
            {{ __('auth.reset_password_button') }}
        </button>
    </form>
@endsection