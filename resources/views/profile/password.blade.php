@extends('layouts.app')

@section('title', __('Password'))

@section('header', __('Password'))

@section('content')
    <div class="relative isolate overflow-hidden">
        <div class="mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
            <div
                class="bg-white/80 backdrop-blur-lg border border-white/40 shadow-xl rounded-2xl p-6 sm:p-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <p class="text-sm font-semibold text-indigo-600 uppercase tracking-widest">{{ __('Keamanan Akun') }}</p>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ __('Ubah Password') }}</h2>
                    <p class="text-gray-600">
                        {{ __('Perbarui sandi Anda untuk menjaga keamanan akun.') }}</p>
                </div>
                <div
                    class="flex items-center gap-3 bg-indigo-50 text-indigo-700 px-4 py-3 rounded-xl border border-indigo-100 shadow-sm">
                    <div
                        class="h-12 w-12 flex items-center justify-center rounded-full bg-indigo-600 text-white text-xl font-semibold">
                        {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $user?->name ?? __('Pengguna') }}</p>
                        <p class="text-xs text-gray-600">{{ $user?->email ?? '' }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white/90 backdrop-blur-lg border border-white/40 shadow-lg rounded-2xl p-4 sm:p-8">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div class="bg-white/90 backdrop-blur-lg border border-white/40 shadow-lg rounded-2xl p-4 sm:p-8">
                        @include('profile.partials.two-factor-settings')
                    </div>
                </div>

                <div class="space-y-6">
                    <div
                        class="bg-white/90 h-fit backdrop-blur-lg border border-white/40 shadow-lg rounded-2xl p-4 sm:p-8 space-y-4">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Tips Keamanan') }}</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li class="flex items-start gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-indigo-400"></span>
                                {{ __('Gunakan kombinasi huruf besar, kecil, angka, dan simbol.') }}
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-indigo-400"></span>
                                {{ __('Hindari menggunakan sandi yang sama di banyak layanan.') }}
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-indigo-400"></span>
                                {{ __('Perbarui sandi Anda secara berkala.') }}
                            </li>
                        </ul>
                        <a href="{{ route('profile.index') }}"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-700">
                            <i class="fa-solid fa-arrow-left"></i>
                            {{ __('Kembali ke Profil') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
