<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/koneksi.php';

function balas(array $isi, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($isi, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

function gagal(string $kind = 'notfound', int $status = 404): never
{
    balas(['success' => false, 'error' => ['kind' => $kind]], $status);
}

// Routing
$path = $_SERVER['PATH_INFO'] ?? '/';
$path = trim($path, '/');

// Endpoint: GET /api/edukasi
if ($path === 'edukasi' || $path === '') {
    $search = trim($_GET['q'] ?? '');
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = min(20, max(1, (int)($_GET['limit'] ?? 12)));
    $offset = ($page - 1) * $limit;

    $sql = "SELECT id, judul_artikel, slug, deskripsi_singkat, gambar_thumbnail, tanggal_publikasi, waktu_baca, status_publikasi 
            FROM artikel_edukasi 
            WHERE status_publikasi = 'published'";
    $countSql = "SELECT COUNT(*) FROM artikel_edukasi WHERE status_publikasi = 'published'";
    $params = [];
    $types = "";

    if ($search !== '') {
        $sql .= " AND (judul_artikel LIKE ? OR deskripsi_singkat LIKE ?)";
        $countSql .= " AND (judul_artikel LIKE ? OR deskripsi_singkat LIKE ?)";
        $pola = "%$search%";
        $params[] = $pola;
        $params[] = $pola;
        $types .= "ss";
    }

    $sql .= " ORDER BY tanggal_publikasi DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";

    $total = (int)$koneksi->execute_query($countSql, $params ? array_slice($params, 0, -2) : [])->fetch_row()[0];
    $data = $koneksi->execute_query($sql, $params)->fetch_all(MYSQLI_ASSOC);

    balas([
        'success' => true,
        'data' => $data,
        'meta' => [
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => (int)ceil($total / $limit)
        ]
    ]);
}

// Endpoint: GET /api/edukasi/{id}
if (preg_match('#^edukasi/(.+)$#', $path, $matches)) {
    $ref = $matches[1];
    $sql = "SELECT * FROM artikel_edukasi WHERE status_publikasi = 'published' AND (id = ? OR slug = ?)";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param('ss', $ref, $ref);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    
    if (!$data) gagal();
    balas(['success' => true, 'data' => $data]);
}

gagal('notfound', 404);
