<?php

require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function balasMasukanAdmin(mixed $data, int $kode = 200): never
{
    http_response_code($kode);
    echo json_encode(
        ['success' => $kode < 400, 'data' => $data],
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );
    exit;
}

if (empty($_SESSION['admin_id'])) {
    balasMasukanAdmin(null, 401);
}

$metode = $_SERVER['REQUEST_METHOD'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$statusValid = ['Baru', 'Dibaca', 'Ditindaklanjuti', 'Selesai', 'Diarsipkan'];

if ($id === false) {
    balasMasukanAdmin(null, 400);
}

if ($metode !== 'GET' && $metode !== 'POST') {
    header('Allow: GET, POST');
    balasMasukanAdmin(null, 405);
}

try {
    require_once __DIR__ . '/../config/koneksi.php';

    if ($metode === 'POST') {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if ($token === '' || !hash_equals($_SESSION['token_form'], $token)) {
            balasMasukanAdmin(null, 403);
        }

        $isi = json_decode(file_get_contents('php://input'), true);
        $status = $isi['status'] ?? '';
        if ($id === null || !in_array($status, $statusValid, true)) {
            balasMasukanAdmin(null, 400);
        }

        $koneksi->execute_query(
            'UPDATE masukan_pengunjung SET status = ? WHERE id = ?',
            [$status, $id]
        );

        if ($koneksi->affected_rows === 0 && !$koneksi->execute_query(
            'SELECT id FROM masukan_pengunjung WHERE id = ?', [$id]
        )->fetch_row()) {
            balasMasukanAdmin(null, 404);
        }

        balasMasukanAdmin(['id' => $id]);
    }

    if (filter_input(INPUT_GET, 'ringkasan') === '1') {
        $ringkasan = $koneksi->query(
            "SELECT COUNT(*) AS total, COALESCE(SUM(status = 'Baru'), 0) AS baru,
                    COALESCE(SUM(status = 'Ditindaklanjuti'), 0) AS proses,
                    COALESCE(SUM(status = 'Selesai'), 0) AS selesai
             FROM masukan_pengunjung"
        )->fetch_assoc();

        balasMasukanAdmin(['inbox' => $ringkasan]);
    }

    $kolom = "id, nama, CONCAT(UPPER(LEFT(kategori, 1)), SUBSTRING(kategori, 2)) AS jenis,
              pesan, status, created_at";

    if ($id !== null) {
        $item = $koneksi->execute_query(
            "SELECT $kolom, email FROM masukan_pengunjung WHERE id = ?", [$id]
        )->fetch_assoc();

        balasMasukanAdmin($item, $item ? 200 : 404);
    }

    $status = (string) filter_input(INPUT_GET, 'status');
    if ($status !== '' && !in_array($status, $statusValid, true)) {
        balasMasukanAdmin(null, 400);
    }

    $syarat = $status === '' ? ["status <> 'Diarsipkan'"] : ['status = ?'];
    $nilai = $status === '' ? [] : [$status];

    $jenis = strtolower(trim((string) filter_input(INPUT_GET, 'jenis')));
    if ($jenis !== '') {
        $syarat[] = 'kategori = ?';
        $nilai[] = $jenis;
    }

    $cari = trim((string) filter_input(INPUT_GET, 'q'));
    if ($cari !== '') {
        $pola = '%' . strtr($cari, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $syarat[] = "(nama LIKE ? ESCAPE '!' OR pesan LIKE ? ESCAPE '!')";
        array_push($nilai, $pola, $pola);
    }

    $where = ' WHERE ' . implode(' AND ', $syarat);
    $limit = max(1, min(50, (int) (filter_input(INPUT_GET, 'limit', FILTER_VALIDATE_INT) ?: 10)));
    $page = max(1, (int) filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT));
    $total = (int) $koneksi->execute_query(
        'SELECT COUNT(*) FROM masukan_pengunjung' . $where, $nilai
    )->fetch_row()[0];
    $totalPages = (int) ceil($total / $limit);
    $page = min($page, max(1, $totalPages));
    $offset = ($page - 1) * $limit;

    $items = $koneksi->execute_query(
        "SELECT $kolom FROM masukan_pengunjung" . $where
        . ' ORDER BY created_at DESC, id DESC LIMIT ? OFFSET ?',
        [...$nilai, $limit, $offset]
    )->fetch_all(MYSQLI_ASSOC);

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $items,
        'meta' => ['page' => $page, 'limit' => $limit, 'total' => $total, 'total_pages' => $totalPages],
    ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    balasMasukanAdmin(null, 500);
}