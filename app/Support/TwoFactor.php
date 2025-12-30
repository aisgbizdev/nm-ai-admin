<?php

namespace App\Support;

use Illuminate\Support\Str;

class TwoFactor
{
    public static function generateSecret(int $length = 20): string
    {
        $random = random_bytes($length);

        return self::base32Encode($random);
    }

    public static function makeOtpAuthUri(string $secret, string $email, string $issuer): string
    {
        $label = rawurlencode($issuer).':'.rawurlencode($email);
        $issuer = rawurlencode($issuer);

        return "otpauth://totp/{$label}?secret={$secret}&issuer={$issuer}&algorithm=SHA1&digits=6&period=30";
    }

    public static function verifyCode(string $secret, string $code, int $window = 1): bool
    {
        $code = preg_replace('/\D/', '', $code ?? '');

        if (strlen($code) !== 6) {
            return false;
        }

        $binarySecret = self::base32Decode($secret);
        $timeSlice = (int) floor(time() / 30);

        for ($i = -$window; $i <= $window; $i++) {
            $calculated = self::oneTimePassword($binarySecret, $timeSlice + $i);

            if (hash_equals($calculated, $code)) {
                return true;
            }
        }

        return false;
    }

    public static function generateRecoveryCodes(int $count = 8): array
    {
        return collect(range(1, $count))
            ->map(fn (): string => strtoupper(Str::random(10)))
            ->all();
    }

    protected static function oneTimePassword(string $secret, int $timeSlice): string
    {
        $time = pack('N*', 0).pack('N*', $timeSlice);
        $hash = hash_hmac('sha1', $time, $secret, true);
        $offset = ord($hash[19]) & 0xF;

        $truncatedHash = (ord($hash[$offset]) & 0x7F) << 24
            | (ord($hash[$offset + 1]) & 0xFF) << 16
            | (ord($hash[$offset + 2]) & 0xFF) << 8
            | (ord($hash[$offset + 3]) & 0xFF);

        $code = $truncatedHash % 1000000;

        return str_pad((string) $code, 6, '0', STR_PAD_LEFT);
    }

    protected static function base32Encode(string $data): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $binary = '';

        foreach (str_split($data) as $char) {
            $binary .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
        }

        $encoded = collect(str_split($binary, 5))
            ->map(function (string $chunk) use ($alphabet): string {
                if (strlen($chunk) < 5) {
                    $chunk = str_pad($chunk, 5, '0', STR_PAD_RIGHT);
                }

                return $alphabet[bindec($chunk)];
            })
            ->implode('');

        $padding = (8 - (strlen($encoded) % 8)) % 8;

        return $encoded.str_repeat('=', $padding);
    }

    protected static function base32Decode(string $encoded): string
    {
        $clean = strtoupper($encoded);
        $clean = rtrim($clean, '=');
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $binary = '';

        foreach (str_split($clean) as $char) {
            $index = strpos($alphabet, $char);
            if ($index === false) {
                continue;
            }

            $binary .= str_pad(decbin($index), 5, '0', STR_PAD_LEFT);
        }

        return collect(str_split($binary, 8))
            ->filter(fn (string $byte): bool => strlen($byte) === 8)
            ->map(fn (string $byte): string => chr(bindec($byte)))
            ->implode('');
    }
}
