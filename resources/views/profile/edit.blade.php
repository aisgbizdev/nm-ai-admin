@extends('layouts.app')

@section('title', __('Profile'))

@section('header', __('Profile'))

@section('content')
    <div class="relative isolate overflow-hidden">
        <div class="mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
            <div
                class="bg-white/80 backdrop-blur-lg border border-white/40 shadow-xl rounded-2xl p-6 sm:p-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-2">
                    <p class="text-sm font-semibold text-indigo-600 uppercase tracking-widest">{{ __('Akun Anda') }}</p>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ __('Kelola Profil') }}</h2>
                    <p class="text-gray-600">
                        {{ __('Perbarui informasi pribadi, sandi, dan kontrol akun Anda dari satu tempat.') }}</p>
                </div>
                <div
                    class="flex items-center gap-3 bg-indigo-50 text-indigo-700 px-4 py-3 rounded-xl border border-indigo-100 shadow-sm">
                    <div
                        class="h-12 w-12 flex items-center justify-center rounded-full bg-indigo-600 text-white text-xl font-semibold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name ?? __('Pengguna') }}</p>
                        <p class="text-xs text-gray-600">{{ auth()->user()->email ?? '' }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <div class="bg-white/90 backdrop-blur-lg border border-white/40 shadow-lg rounded-2xl p-4 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>
    </div>

@endsection
