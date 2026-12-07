<?php

session_start([
    'use_strict_mode' => 1,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

if (empty($_SESSION['token_form'])) {
    $_SESSION['token_form'] = bin2hex(random_bytes(32));
}

function tokenFormValid(): bool
{
    $token = $_POST['token_form'] ?? '';

    return is_string($token) && hash_equals($_SESSION['token_form'], $token);
}

function wajibLoginAdmin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }

    header('Cache-Control: no-store');
}