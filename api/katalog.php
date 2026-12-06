<?php

declare(strict_types=1);

function balasKatalog(array $isi, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        $isi,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
    );
    exit;
}

function katalogTidakDitemukan(): never
{
    balasKatalog([
        'success' => false,
        'error' => ['kind' => 'notfound'],
    ], 404);
}

function teksKatalog(string $nama, int $maks): string
{
    $nilai = $_GET[$nama] ?? '';

    return is_string($nilai) ? mb_substr(trim($nilai), 0, $maks) : '';
}

function pilihKatalog(
    mysqli $db,
    string $sql,
    string $tipe = '',
    mixed ...$nilai
): mysqli_result {
    $stmt = $db->prepare($sql);

    if ($tipe !== '') {
        $stmt->bind_param($tipe, ...$nilai);
    }

    $stmt->execute();
    $hasil = $stmt->get_result();
    $stmt->close();

    return $hasil;
}

function daftarKatalog(mysqli $db): never
{
    $cari = teksKatalog('q', 150);
    $kategori = teksKatalog('kategori', 110);

    $halaman = max(1, (int) (filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1));
    $perHalaman = min(6, max(1, (int) (filter_input(INPUT_GET, 'limit', FILTER_VALIDATE_INT) ?: 6)));

    $urut = teksKatalog('urut', 20);
    $urutan = match ($urut) {
        'populer' => 'o.jumlah_dilihat DESC, o.id ASC',
        'nama_desc' => 'o.nama_obat DESC, o.id ASC',
        'nama_asc' => 'o.nama_obat ASC, o.id ASC',
        default => 'o.id ASC',
    };

    $dari = ' FROM obat AS o JOIN kategori_obat AS k ON k.id = o.kategori_id';
    $syarat = [];
    $tipe = '';
    $nilai = [];

    if ($cari !== '') {
        $pola = '%' . strtr($cari, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $syarat[] = "(o.nama_obat LIKE ? ESCAPE '!' OR o.zat_aktif LIKE ? ESCAPE '!')";
        $tipe .= 'ss';
        array_push($nilai, $pola, $pola);
    }

    if ($kategori !== '' && $kategori !== 'all') {
        $syarat[] = 'k.slug = ?';
        $tipe .= 's';
        $nilai[] = $kategori;
    }

    if (teksKatalog('featured', 1) === '1') {
        $syarat[] = 'o.is_featured = 1';
    }

    $where = $syarat ? ' WHERE ' . implode(' AND ', $syarat) : '';
    $jumlah = pilihKatalog($db, 'SELECT COUNT(*)' . $dari . $where, $tipe, ...$nilai);
    $total = (int) $jumlah->fetch_row()[0];

    $totalHalaman = (int) ceil($total / $perHalaman);
    $halaman = min($halaman, max(1, $totalHalaman));
    $offset = ($halaman - 1) * $perHalaman;

    $nilai[] = $perHalaman;
    $nilai[] = $offset;

    $obat = pilihKatalog(
        $db,
        'SELECT o.id, o.nama_obat, o.deskripsi_singkat, o.gambar_obat, o.is_featured,
                o.foto_blob IS NOT NULL AS ada_foto, k.nama_kategori'
        . $dari . $where . " ORDER BY {$urutan} LIMIT ? OFFSET ?",
        $tipe . 'ii',
        ...$nilai
    )->fetch_all(MYSQLI_ASSOC);

    balasKatalog([
        'success' => true,
        'data' => $obat,
        'meta' => [
            'total' => $total,
            'page' => $halaman,
            'limit' => $perHalaman,
            'total_pages' => $totalHalaman,
        ],
    ]);
}

function detailKatalog(mysqli $db): never
{
    $ref = teksKatalog('ref', 170);

    if ($ref === '') {
        katalogTidakDitemukan();
    }

        $sql = 'SELECT o.id, o.nama_obat, o.deskripsi_singkat, o.gambar_obat,
                COALESCE(o.deskripsi_obat, o.deskripsi_singkat) AS deskripsi_obat,
                o.zat_aktif, o.dosis_atau_kekuatan, o.manfaat_obat, o.aturan_pakai,
                o.efek_samping, o.peringatan_obat, o.peringatan_ibu_hamil,
                o.foto_blob IS NOT NULL AS ada_foto, k.nama_kategori
            FROM obat AS o JOIN kategori_obat AS k ON k.id = o.kategori_id';

    $id = filter_var($ref, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 4294967295],
    ]);

    if ($id !== false) {
        $obat = pilihKatalog($db, $sql . ' WHERE o.id = ?', 'i', $id)->fetch_assoc();
    } else {
        $obat = pilihKatalog(
            $db,
            $sql . ' WHERE o.slug = ? OR o.nama_obat = ? ORDER BY (o.slug = ?) DESC, o.id LIMIT 1',
            'sss',
            $ref,
            $ref,
            $ref
        )->fetch_assoc();
    }

    if (!$obat) {
        katalogTidakDitemukan();
    }

    $stmt = $db->prepare(
        'UPDATE obat
         SET jumlah_dilihat = jumlah_dilihat + 1, updated_at = updated_at
         WHERE id = ?'
    );
    $id = (int) $obat['id'];
    $stmt->bind_param('i', $id);
    $stmt->execute();

    $bertambah = $stmt->affected_rows;
    $stmt->close();

    if ($bertambah !== 1) {
        katalogTidakDitemukan();
    }

    balasKatalog(['success' => true, 'data' => $obat]);
}

function kategoriKatalog(mysqli $db): never
{
    $kategori = $db->query(
        'SELECT k.id, k.nama_kategori, k.slug,
                (SELECT COUNT(*) FROM obat AS o WHERE o.kategori_id = k.id) AS total_obat
         FROM kategori_obat AS k
         ORDER BY k.id ASC'
    )->fetch_all(MYSQLI_ASSOC);

    balasKatalog(['success' => true, 'data' => $kategori]);
}

function fotoKatalog(mysqli $db): never
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 4294967295],
    ]);

    if (!$id) {
        katalogTidakDitemukan();
    }

    $row = pilihKatalog(
        $db,
        'SELECT foto_blob FROM obat WHERE id = ?',
        'i',
        $id
    )->fetch_assoc();

    $foto = $row['foto_blob'] ?? '';
    $info = $foto === '' ? false : @getimagesizefromstring($foto);
    $mime = $info['mime'] ?? '';

    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        katalogTidakDitemukan();
    }

    header('Content-Type: ' . $mime);
    echo $foto;
    exit;
}

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    balasKatalog(['success' => false, 'error' => ['kind' => 'method']], 405);
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require __DIR__ . '/../config/koneksi.php';

    match (teksKatalog('aksi', 20)) {
        'daftar' => daftarKatalog($koneksi),
        'detail' => detailKatalog($koneksi),
        'kategori' => kategoriKatalog($koneksi),
        'foto' => fotoKatalog($koneksi),
        default => katalogTidakDitemukan(),
    };
} catch (Throwable $error) {
    error_log('[KenalObat] ' . $error->getMessage());
    balasKatalog(['success' => false, 'error' => ['kind' => 'server']], 500);
}