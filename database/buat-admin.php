<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

echo 'Email admin: ';
$email = trim((string) fgets(STDIN));

echo 'Password admin: ';
$password = rtrim((string) fgets(STDIN), "\r\n");

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    exit("Isi email yang valid dan password.\n");
}

require_once __DIR__ . '/../config/koneksi.php';

$nama = 'Admin KenalObat';
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $koneksi->prepare(
        'INSERT INTO admins (nama_admin, email, password_hash) VALUES (?, ?, ?)'
    );
    $stmt->bind_param('sss', $nama, $email, $hash);
    $stmt->execute();
} catch (mysqli_sql_exception $error) {
    if ($error->getCode() === 1062) {
        exit("Email tersebut sudah terdaftar.\n");
    }

    throw $error;
}

echo "Akun admin berhasil dibuat.\n";