@extends('layouts.guest')

@section('title', 'Login')
@section('header', 'Login')

@section('content')
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email / Username -->
        <div>
            <x-input-label for="login" :value="__('Email atau Username')" />
            <x-text-input id="login" name="login" type="text" class="mt-1 block w-full" :value="old('login')" required
                autofocus autocomplete="username" placeholder="Email atau Username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <!-- Password -->
        <div x-data="{ showPassword: false }">
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-sm text-gray-600 underline hover:text-gray-900
                               focus-visible:outline-none focus-visible:ring-2
                               focus-visible:ring-indigo-500 rounded">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <div class="relative mt-1">
                <x-text-input id="password" name="password" class="block w-full pr-16"
                    x-bind:type="showPassword ? 'text' : 'password'" required autocomplete="current-password" />

                <button type="button"
                    class="absolute inset-y-0 right-0 px-4 text-sm font-medium
                           text-indigo-600 hover:text-indigo-800
                           focus-visible:outline-none focus-visible:ring-2
                           focus-visible:ring-indigo-500 rounded-r-md"
                    @click="showPassword = !showPassword"
                    x-text="showPassword ? '{{ __('Hide') }}' : '{{ __('Show') }}'"></button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" name="remember" type="checkbox"
                class="h-4 w-4 rounded border-gray-300 accent-indigo-600
                       focus-visible:ring-2 focus-visible:ring-indigo-500">
            <label for="remember_me" class="ml-2 text-sm text-gray-600">
                {{ __('Remember me') }}
            </label>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between">
            <a href="{{ route('register') }}"
                class="text-sm text-gray-600 underline hover:text-gray-900
                       focus-visible:outline-none focus-visible:ring-2
                       focus-visible:ring-indigo-500 rounded">
                {{ __("Don't have an account?") }}
            </a>

            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
@endsection
