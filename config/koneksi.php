<?php

$configFile = __DIR__ . '/koneksi.local.php';

if (!is_file($configFile)) {
    throw new RuntimeException('Konfigurasi database belum tersedia.');
}

$config = require $configFile;

$koneksi = new mysqli(
    $config['host'],
    $config['username'],
    $config['password'],
    $config['database'],
    $config['port']
);

$koneksi->set_charset('utf8mb4');
