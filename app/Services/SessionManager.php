<?php
namespace App\Services;

class SessionManager {
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            $secure = false; // set to true when using HTTPS
            $httponly = true;
            $samesite = 'Lax';
            if (PHP_VERSION_ID >= 70300) {
                session_set_cookie_params([
                    'lifetime' => 0,
                    'path' => '/',
                    'domain' => '',
                    'secure' => $secure,
                    'httponly' => $httponly,
                    'samesite' => $samesite
                ]);
            } else {
                session_set_cookie_params(0, '/; samesite=' . $samesite, '', $secure, $httponly);
            }
            session_start();
        }
    }

    public static function regenerate() {
        if (session_status() !== PHP_SESSION_NONE) {
            session_regenerate_id(true);
        }
    }
}
