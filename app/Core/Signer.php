<?php

namespace App\Core;

class Signer
{
    private static function key(): string
    {
        $k = (string) Config::get('app.key', '');
        if (str_starts_with($k, 'base64:')) {
            $k = base64_decode(substr($k, 7)) ?: $k;
        }
        if ($k === '') {
            $k = 'ohhyess-default-key-please-change';
        }
        return $k;
    }

    public static function sign(array $payload, int $expiresIn = 0): string
    {
        if ($expiresIn > 0) {
            $payload['exp'] = time() + $expiresIn;
        }
        $json = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $b64  = rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
        $sig  = rtrim(strtr(base64_encode(hash_hmac('sha256', $b64, self::key(), true)), '+/', '-_'), '=');
        return $b64 . '~' . $sig;
    }

    public static function verify(string $token): ?array
    {
        $sep = str_contains($token, '~') ? '~' : (str_contains($token, '.') ? '.' : null);
        if ($sep === null) {
            return null;
        }
        [$b64, $sig] = explode($sep, $token, 2);
        $expectedSig = rtrim(strtr(base64_encode(hash_hmac('sha256', $b64, self::key(), true)), '+/', '-_'), '=');
        if (!hash_equals($expectedSig, $sig)) {
            return null;
        }
        $json = base64_decode(strtr($b64, '-_', '+/'));
        if (!$json) {
            return null;
        }
        $payload = json_decode($json, true);
        if (!is_array($payload)) {
            return null;
        }
        if (isset($payload['exp']) && time() > (int) $payload['exp']) {
            return null;
        }
        return $payload;
    }
}
