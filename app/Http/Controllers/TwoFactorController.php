<?php

namespace App\Http\Controllers;

use App\Http\Requests\TwoFactorConfirmRequest;
use App\Http\Requests\TwoFactorDisableRequest;
use App\Support\TwoFactor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TwoFactorController extends Controller
{
    public function setup(Request $request): RedirectResponse
    {
        $secret = TwoFactor::generateSecret();
        $otpauth = TwoFactor::makeOtpAuthUri($secret, $request->user()->email, config('app.name'));

        $request->session()->put('two_factor:secret', $secret);
        $request->session()->put('two_factor:otpauth', $otpauth);

        return back()->with('status', 'two-factor-setup');
    }

    public function confirm(TwoFactorConfirmRequest $request): RedirectResponse
    {
        $secret = $request->session()->get('two_factor:secret');

        if (! $secret) {
            return back()->withErrors(['code' => __('Silakan buat kode 2FA terlebih dahulu.')]);
        }

        if (! TwoFactor::verifyCode($secret, $request->string('code')->toString())) {
            return back()->withErrors(['code' => __('Kode verifikasi tidak valid.')]);
        }

        $codes = TwoFactor::generateRecoveryCodes();

        $request->user()->forceFill([
            'two_factor_secret' => Crypt::encryptString($secret),
            'two_factor_recovery_codes' => Crypt::encryptString(json_encode($codes)),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $request->session()->forget(['two_factor:secret', 'two_factor:otpauth']);

        return back()->with('status', 'two-factor-enabled');
    }

    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        return back()->withErrors(['code' => __('Recovery code tidak dapat dibuat ulang.')]);
    }

    public function downloadRecoveryCodes(Request $request): StreamedResponse
    {
        $user = $request->user();

        if (! $user?->two_factor_confirmed_at || ! $user->two_factor_recovery_codes) {
            abort(404);
        }

        $codes = json_decode(Crypt::decryptString($user->two_factor_recovery_codes), true) ?? [];
        $content = implode("\n", $codes);

        return response()->streamDownload(static fn (): mixed => print $content, 'recovery-codes.txt', [
            'Content-Type' => 'text/plain',
        ]);
    }

    public function disable(TwoFactorDisableRequest $request): RedirectResponse
    {
        $user = $request->user();

        $codes = [];
        if ($user->two_factor_recovery_codes) {
            $codes = json_decode(Crypt::decryptString($user->two_factor_recovery_codes), true) ?? [];
        }

        $inputCode = strtoupper(trim($request->string('code')->toString()));

        if (! in_array($inputCode, $codes, true)) {
            return back()->withErrors(['code' => __('Recovery code tidak valid.')]);
        }

        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $request->session()->forget(['two_factor:secret', 'two_factor:otpauth']);

        return back()->with('status', 'two-factor-disabled');
    }
}
