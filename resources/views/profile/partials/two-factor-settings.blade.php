@php
    use Illuminate\Support\Facades\Crypt;
@endphp

@php
    $pendingSecret = session('two_factor:secret');
    $pendingUri = session('two_factor:otpauth');
    $hasTwoFactor = filled($user->two_factor_confirmed_at);
    $recoveryCodes = [];

    if ($user?->two_factor_recovery_codes) {
        $recoveryCodes = json_decode(Crypt::decryptString($user->two_factor_recovery_codes), true) ?? [];
    }
@endphp

<section class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">{{ __('Two-Factor Authentication') }}</h2>
            <p class="text-sm text-gray-600">
                {{ $hasTwoFactor ? __('2FA aktif. Gunakan kode autentikator atau recovery codes.') : __('Lindungi akun dengan kode autentikator (TOTP).') }}
            </p>
        </div>

        <div @class([
            'px-3 py-1 text-xs font-semibold rounded-full border',
            'bg-emerald-50 text-emerald-700 border-emerald-200' => $hasTwoFactor,
            'bg-amber-50 text-amber-700 border-amber-200' => !$hasTwoFactor,
        ])>
            {{ $hasTwoFactor ? __('Aktif') : __('Belum aktif') }}
        </div>
    </div>

    @if (!$hasTwoFactor)
        @if ($pendingSecret)
            <div class="space-y-4">
                <div class="rounded-xl border border-indigo-100 bg-indigo-50/60 p-4">
                    <p class="text-sm font-semibold text-indigo-800">
                        {{ __('Pindai QR atau masukkan kode di aplikasi autentikator:') }}</p>
                    <div class="mt-3 flex flex-col sm:flex-row sm:gap-6">
                        @if ($pendingUri)
                            <div class="p-2 bg-white rounded h-fit">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($pendingUri) }}"
                                    alt="QR Code"
                                    class="w-40 h-40 rounded-md border border-indigo-100 shadow-sm bg-white">
                            </div>
                        @endif
                        <div class="flex-1 space-y-2">
                            <div class="space-y-2">
                                <p class="text-xs uppercase text-indigo-600 font-bold">{{ __('Kode Rahasia') }}</p>
                                <code
                                    class="block w-full break-all rounded-md bg-white px-3 py-2 text-sm text-gray-800 border border-indigo-100">
                                    {{ $pendingSecret }}
                                </code>
                                <p class="text-xs text-gray-600">
                                    {{ __('Masukkan kode 6 digit dari aplikasi untuk mengaktifkan.') }}
                                </p>
                            </div>

                            <form method="POST" action="{{ route('two-factor.confirm') }}" class="space-y-3">
                                @csrf
                                <x-input-label for="two_factor_code" :value="__('Kode 2FA')" />
                                <div class="flex w-full gap-3">
                                    <x-text-input id="two_factor_code" name="code" type="text" inputmode="numeric"
                                        autocomplete="one-time-code" class="block w-full sm:max-w-xs bg-white"
                                        required />
                                    <x-primary-button>{{ __('Submit') }}</x-primary-button>
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('code')" />

                            </form>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('two-factor.disable') }}">
                    @csrf
                    @method('delete')
                    <x-secondary-button>{{ __('Batalkan') }}</x-secondary-button>
                </form>
            </div>
        @else
            <form method="POST" action="{{ route('two-factor.setup') }}" class="space-y-3">
                @csrf
                <p class="text-sm text-gray-700">
                    {{ __('Mulai setup untuk mendapatkan QR dan kode rahasia.') }}
                </p>
                <x-primary-button>{{ __('Mulai Setup 2FA') }}</x-primary-button>
            </form>
        @endif
    @else
        <div class="space-y-4">
            <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 p-4">
                <p class="text-sm font-semibold text-emerald-800">{{ __('Recovery Codes') }}</p>
                <p class="text-xs text-emerald-700">
                    {{ __('Gunakan salah satu kode ini jika tidak dapat mengakses aplikasi autentikator.') }}
                </p>
                <div class="mt-3 grid grid-cols-2 gap-2 text-sm font-mono text-gray-800">
                    @foreach ($recoveryCodes as $code)
                        <div class="rounded-md bg-white px-3 py-2 border border-emerald-100">{{ $code }}</div>
                    @endforeach
                </div>
                <a href="{{ route('two-factor.recovery.download') }}"
                    class="inline-flex items-center gap-2 mt-3 px-3 py-2 text-sm font-semibold text-indigo-700 bg-white border border-indigo-200 rounded-md hover:bg-indigo-50">
                    <i class="fa-solid fa-download"></i>
                    {{ __('Download Recovery Codes') }}
                </a>
            </div>

            <form method="POST" action="{{ route('two-factor.disable') }}" class="space-y-3">
                @csrf
                @method('delete')
                <x-input-label for="disable_two_factor_code" :value="__('Masukkan Recovery Code untuk menonaktifkan')" />
                <x-text-input id="disable_two_factor_code" name="code" type="text"
                    class="mt-1 block w-full sm:max-w-xs" required />
                <x-input-error class="mt-2" :messages="$errors->get('code')" />
                <x-danger-button>{{ __('Nonaktifkan 2FA') }}</x-danger-button>
            </form>
        </div>
    @endif
</section>
