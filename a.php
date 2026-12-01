<?php

$tokenHash = hash('sha256', $token);

setcookie('auth_token', $token, [
    'expires' => time() + (7 * 24 * 60 * 60),
    'path' => '/',
    'httponly' => true,
    'secure' => true,
    'samesite' => 'Lax',
]);