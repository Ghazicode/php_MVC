<?php

namespace App\Middleware;

use App\Models\Session;

class AuthMiddleware
{
    public static function handle(): bool
    {
        $tokenHash = $_COOKIE['auth_token'] ?? null;

        if (!is_string($tokenHash) || !preg_match('/^[a-f0-9]{64}$/', $tokenHash)) {
            return false;
        }

        $session = (new Session())->findValidHash($tokenHash);

        if (!$session) {
            setcookie('auth_token', '', [
                'expires' => time() - 3600,
                'path' => '/',
                'httponly' => true,
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'samesite' => 'Lax',
            ]);

            return false;
        }

        return true;
    }
}