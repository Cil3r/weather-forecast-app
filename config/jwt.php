<?php
class JWT {
    private static $secret = "weather_app_secret_key_2024";
    private static $expiry = 86400; // 24 horas

    public static function generate($payload) {
        $header = base64_encode(json_encode(["alg" => "HS256", "typ" => "JWT"]));
        $payload["exp"] = time() + self::$expiry;
        $payload = base64_encode(json_encode($payload));
        $signature = base64_encode(hash_hmac("sha256", "$header.$payload", self::$secret, true));
        return "$header.$payload.$signature";
    }

    public static function verify($token) {
        $parts = explode(".", $token);
        if (count($parts) !== 3) return false;
        [$header, $payload, $signature] = $parts;
        $valid = base64_encode(hash_hmac("sha256", "$header.$payload", self::$secret, true));
        if ($signature !== $valid) return false;
        $data = json_decode(base64_decode($payload), true);
        if ($data["exp"] < time()) return false;
        return $data;
    }
}