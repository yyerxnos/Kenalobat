<?php

$opsiSession = [
    'use_strict_mode' => 1,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
];

// XAMPP yang dipindah drive bisa masih memakai lokasi session lama.
if (ini_get('session.save_handler') === 'files') {
    $pathAktif = explode(';', session_save_path(), 3);
    $folderAktif = end($pathAktif);

    if ($folderAktif !== '' && (!is_dir($folderAktif) || !is_writable($folderAktif))) {
        $folderXampp = dirname(__DIR__, 3);
        $folderTmp = $folderXampp . DIRECTORY_SEPARATOR . 'tmp';

        if (is_file($folderXampp . DIRECTORY_SEPARATOR . 'xampp-control.exe')
            && is_dir($folderTmp) && is_writable($folderTmp)) {
            $opsiSession['save_path'] = $folderTmp;
        }
    }
}

if (!session_start($opsiSession)) {
    http_response_code(503);
    header('Cache-Control: no-store');
    exit('PHP gagal membuka session. Periksa pengaturan session.save_path di XAMPP.');
}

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
