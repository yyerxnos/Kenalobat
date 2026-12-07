<?php

require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !tokenFormValid()) {
    header('Location: login.php');
    exit;
}

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;