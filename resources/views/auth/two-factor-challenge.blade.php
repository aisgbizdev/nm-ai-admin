@extends('layouts.guest')

@section('title', __('Two-Factor Challenge'))

@section('content')
    <div class="space-y-3">
        <div class="space-y-2 text-center">
            <p class="text-sm font-semibold text-indigo-600 uppercase tracking-[0.2em]">{{ __('Keamanan') }}</p>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('Masukkan Kode Autentikasi') }}</h1>
            <p class="text-sm text-gray-600">
                {{ __('Buka aplikasi autentikator Anda dan masukkan kode 6 digit, atau gunakan recovery code.') }}
            </p>
        </div>

        <form method="POST" action="{{ route('two-factor.challenge.store') }}" class="space-y-6">
            @csrf

            <div>
                <x-input-label for="code" :value="__('Kode 2FA')" />
                <x-text-input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code"
                    class="mt-1 block w-full" required autofocus />
                <x-input-error class="mt-2" :messages="$errors->get('code')" />
            </div>

            <x-primary-button class="w-full justify-center">
                {{ __('Verifikasi') }}
            </x-primary-button>
        </form>
    </div>
@endsection
