@extends('layouts.app')

@section('title', __('Profil'))

@section('header', __('Profil'))

@section('content')
    @php
        $userInitial = strtoupper(substr($user?->name ?? 'U', 0, 1));
        $isVerified = filled($user?->email_verified_at);
        $twoFactorEnabled = filled($user?->two_factor_confirmed_at);
    @endphp

    <div class="relative isolate overflow-hidden">
        <div class="p-6 space-y-8">
            <div
                class="bg-gradient-to-r from-indigo-500 via-blue-500 to-sky-400 rounded-3xl shadow-lg border border-white/30 text-white">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 p-6 sm:p-10">
                    <div class="space-y-3">
                        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-white/80">{{ __('Profil') }}</p>
                        <h1 class="text-3xl sm:text-4xl font-bold drop-shadow">{{ __('Ringkasan Akun Anda') }}</h1>
                        <p class="text-white/90 max-w-3xl">
                            {{ __('Semua status penting di satu tempat: identitas, verifikasi email, peran, dan keamanan 2FA. Kelola cepat lewat tombol pintas di bawah.') }}
                        </p>
                    </div>
                    <div
                        class="flex items-center gap-4 bg-white/10 backdrop-blur border border-white/20 rounded-2xl px-4 py-3 shadow-lg">
                        <div
                            class="h-16 w-16 flex items-center justify-center rounded-2xl bg-white text-indigo-700 text-2xl font-bold shadow-inner">
                            {{ $userInitial }}
                        </div>
                        <div class="space-y-1">
                            <p class="text-lg font-semibold">{{ $user?->name ?? __('Pengguna') }}</p>
                            <p class="text-sm text-white/80">{{ $user?->email ?? '-' }}</p>
                            <div
                                class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-1 rounded-full border border-white/40 bg-white/15">
                                <span
                                    class="h-2 w-2 rounded-full {{ $isVerified ? 'bg-emerald-300' : 'bg-amber-300' }}"></span>
                                <span>{{ $isVerified ? __('Email terverifikasi') : __('Email belum diverifikasi') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div
                        class="bg-white/95 backdrop-blur-lg border border-white/60 shadow-lg rounded-3xl p-6 sm:p-8 space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">{{ __('Ringkasan Akun') }}</h2>
                                <p class="text-sm text-gray-600">
                                    {{ __('Detail utama akun Anda, lengkap dengan status verifikasi & keamanan.') }}
                                </p>
                            </div>
                            <a href="{{ route('profile.edit') }}#profile-info"
                                class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-indigo-700 bg-indigo-50 border border-indigo-200 rounded-xl hover:bg-indigo-100 transition">
                                <i class="fa-solid fa-pen"></i>
                                {{ __('Ubah Data') }}
                            </a>
                        </div>

                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div
                                class="p-4 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-100 shadow-sm">
                                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide">{{ __('Nama') }}
                                </dt>
                                <dd class="mt-2 text-base font-semibold text-gray-900">{{ $user?->name ?? '-' }}</dd>
                            </div>
                            <div
                                class="p-4 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-100 shadow-sm">
                                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                    {{ __('Username') }}
                                </dt>
                                <dd class="mt-2 text-base font-semibold text-gray-900">{{ $user?->username ?? '-' }}</dd>
                            </div>
                            <div
                                class="p-4 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-100 shadow-sm">
                                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide">{{ __('Email') }}
                                </dt>
                                <dd class="mt-2 text-base font-semibold text-gray-900 flex items-center gap-2">
                                    <span>{{ $user?->email ?? '-' }}</span>
                                    <span @class([
                                        'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold border',
                                        'bg-emerald-50 text-emerald-700 border-emerald-200' => $isVerified,
                                        'bg-amber-50 text-amber-700 border-amber-200' => !$isVerified,
                                    ])>
                                        @if ($isVerified)
                                            <i class="fa-regular fa-circle-check"></i>
                                        @else
                                            <i class="fa-regular fa-circle-xmark"></i>
                                        @endif
                                        {{ $isVerified ? __('Verified') : __('Unverified') }}
                                    </span>
                                </dd>
                            </div>
                            <div
                                class="p-4 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-100 shadow-sm">
                                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide">{{ __('Peran') }}
                                </dt>
                                <dd class="mt-2 text-base font-semibold text-gray-900 flex items-center gap-2">
                                    <span>{{ $user?->role ?? __('User') }}</span>
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold border bg-indigo-50 text-indigo-700 border-indigo-200">
                                        <i class="fa-solid fa-shield-halved"></i>
                                        {{ __('Role Active') }}
                                    </span>
                                </dd>
                            </div>
                            <div
                                class="p-4 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-100 shadow-sm">
                                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                    {{ __('2FA Status') }}
                                </dt>
                                <dd class="mt-2 text-base font-semibold">
                                    <span @class([
                                        'inline-flex items-center gap-2 px-3 py-1 rounded-full border text-xs',
                                        'bg-emerald-50 text-emerald-700 border-emerald-200' => $twoFactorEnabled,
                                        'bg-amber-50 text-amber-700 border-amber-200' => !$twoFactorEnabled,
                                    ])>
                                        <i
                                            class="fa-solid {{ $twoFactorEnabled ? 'fa-shield-halved' : 'fa-triangle-exclamation' }}"></i>
                                        {{ $twoFactorEnabled ? __('Aktif') : __('Belum aktif') }}
                                    </span>
                                </dd>
                            </div>
                            <div
                                class="p-4 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-100 shadow-sm">
                                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                    {{ __('Bergabung') }}</dt>
                                <dd class="mt-2 text-base font-semibold text-gray-900">
                                    {{ optional($user?->created_at)->format('d M Y') ?? '-' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="space-y-6">
                    <div
                        class="bg-white/95 backdrop-blur-lg border border-white/60 shadow-lg rounded-3xl p-6 sm:p-8 space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-semibold text-gray-900">{{ __('Keamanan') }}</h3>
                            <span
                                class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ __('Disarankan') }}
                            </span>
                        </div>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li class="flex items-start gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-indigo-400"></span>
                                {{ __('Perbarui sandi secara berkala untuk menjaga keamanan.') }}
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-indigo-400"></span>
                                {{ __('Pastikan email Anda aktif untuk pemulihan akun.') }}
                            </li>
                        </ul>
                        <a href="{{ route('profile.password') }}"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-700">
                            <i class="fa-solid fa-arrow-right"></i>
                            {{ __('Ubah Sandi & 2FA') }}
                        </a>
                    </div>

                    <div
                        class="bg-white/95 backdrop-blur-lg border border-white/60 shadow-lg rounded-3xl p-6 sm:p-8 space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-semibold text-gray-900">{{ __('Kontrol Akun') }}</h3>
                            <span
                                class="px-3 py-1 text-xs font-semibold rounded-full bg-rose-50 text-rose-700 border border-rose-100">
                                {{ __('Hati-hati') }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-700">
                            {{ __('Kelola penghapusan akun dan pahami bahwa tindakan ini bersifat permanen.') }}
                        </p>
                        <a href="{{ route('profile.edit') }}#account-control"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-rose-700">
                            <i class="fa-solid fa-arrow-right"></i>
                            {{ __('Kelola Penghapusan') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
