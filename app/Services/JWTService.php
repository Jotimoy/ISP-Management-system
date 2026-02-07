<?php
namespace App\Services;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTService {
    private static $algo = 'HS256';
    private static $secret = null;

    public static function init(array $config = []){
        // Use provided config or environment variable; fall back to a long dev secret for local use
        self::$secret = $config['jwt_secret'] ?? (getenv('APP_JWT_SECRET') ?: 'dev_secret_please_change_2026_ABCDEFGHIJKLMNOPQRSTUVWXYZ');
    }

    public static function issueToken(array $payload, int $ttl = 3600){
        $now = time();
        $data = array_merge([ 'iat'=>$now, 'nbf'=>$now, 'exp'=>$now + $ttl ], $payload);
        return JWT::encode($data, self::$secret, self::$algo);
    }

    public static function validateToken(string $token){
        if(!$token) return null;
        try{
            $decoded = JWT::decode($token, new Key(self::$secret, self::$algo));
            return (array)$decoded;
        }catch(\Throwable $e){
            return null;
        }
    }
}

?>
