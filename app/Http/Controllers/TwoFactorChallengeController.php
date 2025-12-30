<?php

namespace App\Http\Controllers;

use App\Http\Requests\TwoFactorConfirmRequest;
use App\Models\User;
use App\Support\TwoFactor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function create(): RedirectResponse|View
    {
        if (! session()->has('two_factor:user:id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    public function store(TwoFactorConfirmRequest $request): RedirectResponse
    {
        $userId = $request->session()->get('two_factor:user:id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::query()->find($userId);

        if (! $user || ! $user->two_factor_secret) {
            $this->clearPending($request);

            return redirect()->route('login');
        }

        $code = $request->string('code')->toString();
        $secret = Crypt::decryptString($user->two_factor_secret);

        if ($this->verifyRecoveryCode($user, $code) || TwoFactor::verifyCode($secret, $code)) {
            $remember = $request->session()->pull('two_factor:remember', false);
            Auth::login($user, $remember);
            $request->session()->regenerate();

            $intended = $request->session()->pull('two_factor:intended', route('dashboard', absolute: false));
            $this->clearPending($request);

            return redirect()->intended($intended);
        }

        return back()->withErrors(['code' => __('Kode 2FA tidak valid.')]);
    }

    protected function verifyRecoveryCode(User $user, string $code): bool
    {
        if (! $user->two_factor_recovery_codes) {
            return false;
        }

        $codes = json_decode(Crypt::decryptString($user->two_factor_recovery_codes), true) ?? [];
        $code = strtoupper(trim($code));

        if (! in_array($code, $codes, true)) {
            return false;
        }

        $remaining = array_values(array_filter($codes, fn (string $item): bool => $item !== $code));

        $user->forceFill([
            'two_factor_recovery_codes' => Crypt::encryptString(json_encode($remaining)),
        ])->save();

        return true;
    }

    protected function clearPending(Request $request): void
    {
        $request->session()->forget(['two_factor:user:id', 'two_factor:remember', 'two_factor:intended']);
    }
}
