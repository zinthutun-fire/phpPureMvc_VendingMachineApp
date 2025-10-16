<?php
namespace App\Core;

class JwtHelper
{
    private static $secret = 'your_secret_key_here'; // Change this to a secure value
    private static $algo = 'HS256';

    public static function encode(array $payload, $exp = '+1 hour')
    {
        $header = ['alg' => self::$algo, 'typ' => 'JWT'];
        $payload['exp'] = strtotime($exp);
        $segments = [
            self::base64UrlEncode(json_encode($header)),
            self::base64UrlEncode(json_encode($payload))
        ];
        $signing_input = implode('.', $segments);
        $signature = self::sign($signing_input, self::$secret);
        $segments[] = self::base64UrlEncode($signature);
        return implode('.', $segments);
    }

    public static function decode($jwt)
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) return null;
        [$header64, $payload64, $signature64] = $parts;
        $header = json_decode(self::base64UrlDecode($header64), true);
        $payload = json_decode(self::base64UrlDecode($payload64), true);
        $signature = self::base64UrlDecode($signature64);
        $valid = self::sign("$header64.$payload64", self::$secret) === $signature;
        if (!$valid || ($payload['exp'] ?? 0) < time()) return null;
        return $payload;
    }

    private static function sign($input, $key)
    {
        return hash_hmac('sha256', $input, $key, true);
    }

    private static function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode($data)
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }
}
