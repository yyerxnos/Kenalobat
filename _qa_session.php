<?php
// Skrip SEMENTARA untuk membuat sesi admin guna verifikasi visual. Dihapus setelah uji.
require __DIR__ . '/includes/auth.php';
$_SESSION['admin_id'] = 1;
session_write_close();
echo session_id();
