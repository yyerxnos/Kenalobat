<?php

require_once __DIR__ . '/../includes/admin-crud.php';

$id = idAdmin(INPUT_GET);
$jenis = filter_input(INPUT_GET, 'jenis');

if ($jenis === 'obat') {
    $sql = 'SELECT foto_blob FROM obat WHERE id = ?';
} elseif ($jenis === 'edukasi') {
    $sql = 'SELECT foto_blob FROM artikel_edukasi WHERE id = ?';
} else {
    http_response_code(404);
    exit;
}

$data = dbAdmin($sql, 'i', $id)->get_result()->fetch_assoc();
$foto = $data['foto_blob'] ?? '';
$mime = $foto !== '' ? mimeFotoAdmin($foto) : null;

if ($mime === null) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
echo $foto;