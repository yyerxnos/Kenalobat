<?php
// api/masukan.php
require_once __DIR__ . '/../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $nama = $data['nama'] ?? null;
    $email = $data['email'] ?? null;
    $jenis = $data['kategori'] ?? $data['jenis'] ?? '';
    $kategori = is_string($jenis) ? strtolower(trim($jenis)) : '';
    $pesan = $data['pesan'] ?? null;

    if (!in_array($kategori, ['kritik', 'saran', 'pengalaman']) || empty($pesan)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Input tidak valid']);
        exit;
    }

    $stmt = $koneksi->prepare('INSERT INTO masukan_pengunjung (nama, email, kategori, pesan) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $nama, $email, $kategori, $pesan);
    
    if ($stmt->execute()) {
        echo json_encode([
    'success' => true,
    'data' => ['id' => (int) $stmt->insert_id],
    'message' => 'Masukan berhasil disimpan',
]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal simpan']);
    }
}
?>