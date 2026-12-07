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

if (filter_input(INPUT_GET, 'aksi') === 'foto') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 4294967295],
    ]);

    if (!$id) {
        gagal();
    }

    $data = $koneksi->execute_query(
        "SELECT foto_blob FROM artikel_edukasi
         WHERE id = ? AND status_publikasi = 'published'",
        [$id]
    )->fetch_assoc();

    $foto = $data['foto_blob'] ?? '';
    $info = $foto === '' ? false : @getimagesizefromstring($foto);
    $mime = $info['mime'] ?? '';

    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        gagal();
    }

    header('Content-Type: ' . $mime);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    echo $foto;
    exit;
}

// Routing
$path = trim($_SERVER['PATH_INFO'] ?? '', '/');
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';

if (preg_match('#/api/(edukasi(?:/.*)?)$#', $uri, $route)) {
    $path = trim(rawurldecode($route[1]), '/');
}

// Endpoint: GET /api/edukasi
if ($path === 'edukasi' || $path === '') {
    $search = trim($_GET['q'] ?? '');
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = min(20, max(1, (int)($_GET['limit'] ?? 12)));
    $offset = ($page - 1) * $limit;

    $sql = "SELECT id, judul_artikel, slug, deskripsi_singkat, gambar_thumbnail,
               tanggal_publikasi, waktu_baca, status_publikasi,
               COALESCE(OCTET_LENGTH(foto_blob), 0) > 0 AS ada_foto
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
if (preg_match('#^edukasi/([^/]+)$#', $path, $matches)) {
    $ref = $matches[1];
    $id = ctype_digit($ref) ? (int) $ref : 0;

    $sql = "SELECT a.id, a.judul_artikel, a.slug, a.deskripsi_singkat,
                   a.isi_artikel, a.sumber_informasi, a.gambar_thumbnail,
                   a.tanggal_publikasi, a.waktu_baca, a.status_publikasi,
                   k.nama_kategori AS kategori_artikel,
                    COALESCE(OCTET_LENGTH(a.foto_blob), 0) > 0 AS ada_foto
            FROM artikel_edukasi AS a
            JOIN kategori_artikel AS k ON k.id = a.kategori_artikel_id
            WHERE a.status_publikasi = 'published'
              AND (a.id = ? OR a.slug = ?)
            ORDER BY (a.id = ?) DESC
            LIMIT 1";

    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param('isi', $id, $ref, $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    
    if (!$data) gagal();
    balas(['success' => true, 'data' => $data]);
}

gagal('notfound', 404);
