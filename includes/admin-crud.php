<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
wajibLoginAdmin();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . '/../config/koneksi.php';

function dbAdmin(string $sql, string $tipe = '', ...$nilai): mysqli_stmt
{
    global $koneksi;

    $stmt = $koneksi->prepare($sql);

    if ($tipe !== '') {
        $stmt->bind_param($tipe, ...$nilai);

        foreach ($nilai as $posisi => $isi) {
            if ($tipe[$posisi] === 'b' && $isi !== null) {
                foreach (str_split($isi, 65536) as $potongan) {
                    $stmt->send_long_data($posisi, $potongan);
                }
            }
        }
    }

    $stmt->execute();

    return $stmt;
}

function h($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function teksAdmin(string $nama): string
{
    return trim((string) filter_input(INPUT_POST, $nama));
}

function idAdmin(int $sumber, string $nama = 'id'): int
{
    $id = filter_input($sumber, $nama, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if (!$id) {
        http_response_code(400);
        exit('ID atau kategori tidak valid.');
    }

    return $id;
}

function cekFormAdmin(): void
{
    if (!tokenFormValid()) {
        http_response_code(403);
        exit('Form tidak valid. Buka ulang halaman dan coba lagi.');
    }
}

function kembaliAdmin(string $halaman): void
{
    header('Location: ' . $halaman, true, 303);
    exit;
}

function slugAdmin(string $nama): string
{
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($nama)), '-');

    return (substr($slug, 0, 85) ?: 'data') . '-' . bin2hex(random_bytes(5));
}

function pesanDatabaseAdmin(mysqli_sql_exception $error): string
{
    switch ((int) $error->getCode()) {
        case 1062:
            return 'Data dengan nama atau slug yang sama sudah ada.';
        case 1451:
            return 'Kategori masih dipakai obat. Pindahkan kategori obatnya terlebih dahulu.';
        case 1452:
            return 'Kategori yang dipilih sudah tidak tersedia. Muat ulang halaman.';
        default:
            error_log($error->getMessage());
            return 'Perubahan gagal disimpan. Periksa log PHP untuk detailnya.';
    }
}

function hapusAdmin(string $tabel, string $halaman): string
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return '';
    }

    cekFormAdmin();
    $id = idAdmin(INPUT_POST);

    // Nama tabel berasal dari kode PHP di halaman daftar.
    try {
        dbAdmin("DELETE FROM {$tabel} WHERE id = ?", 'i', $id);
        kembaliAdmin($halaman);
    } catch (mysqli_sql_exception $error) {
        return pesanDatabaseAdmin($error);
    }
}

function mimeFotoAdmin(string $isi): ?string
{
    $info = @getimagesizefromstring($isi);
    $mime = $info['mime'] ?? '';

    return in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)
        ? $mime
        : null;
}

function uploadFotoAdmin(string $nama): ?string
{
    $file = $_FILES[$nama] ?? null;

    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
        throw new InvalidArgumentException('Upload gagal. Ukuran maksimal foto 5 MB.');
    }

    $isi = file_get_contents($file['tmp_name']);

    if ($isi === false || mimeFotoAdmin($isi) === null) {
        throw new InvalidArgumentException('Pilih foto JPG, PNG, atau WEBP yang valid.');
    }

    return $isi;
}

function tokenAdmin(): void
{
    ?>
    <input type="hidden" name="token_form" value="<?= h($_SESSION['token_form']) ?>">
    <?php
}

function tampilPesanAdmin(string $pesan): void
{
    if ($pesan !== '') {
        ?>
        <div class="alert alert-danger" role="alert"><?= h($pesan) ?></div>
        <?php
    }
}

function aksiAdmin(string $halamanEdit, int $id): void
{
    ?>
    <a href="<?= h($halamanEdit) ?>?id=<?= $id ?>"
       class="btn btn-sm btn-outline-primary" aria-label="Edit" title="Edit">
      <i class="bi bi-pencil"></i>
    </a>

    <form method="post" class="d-inline"
          onsubmit="return confirm('Hapus data ini?');">
      <?php tokenAdmin(); ?>
      <input type="hidden" name="id" value="<?= $id ?>">
      <button type="submit" class="btn btn-sm btn-outline-danger"
              aria-label="Hapus" title="Hapus">
        <i class="bi bi-trash"></i>
      </button>
    </form>
    <?php
}

function pilihanKategoriAdmin(
    array $daftar,
    string $nama,
    string $label,
    int $terpilih
): void {
    ?>
    <label for="<?= h($nama) ?>" class="form-label fw-semibold"><?= h($label) ?></label>
    <select id="<?= h($nama) ?>" name="<?= h($nama) ?>" class="form-select" required>
      <option value="">Pilih kategori</option>
      <?php foreach ($daftar as $kategori): ?>
        <option value="<?= (int) $kategori['id'] ?>"
            <?= (int) $kategori['id'] === $terpilih ? 'selected' : '' ?>>
          <?= h($kategori['nama_kategori']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <?php
}

function fotoSaatIniAdmin(array $data, string $jenis, string $kolomLama): void
{
    $url = '';

    if (!empty($data['ada_foto'])) {
        $url = 'foto.php?jenis=' . $jenis . '&id=' . (int) $data['id'];
    } else {
        $path = (string) ($data[$kolomLama] ?? '');

        if (strpos($path, 'assets/') === 0 ||
    strpos($path, '/assets/') === 0) {
    $url = kenalobat_url($path);
} elseif (strpos($path, '/KenalObat/assets/') === 0) {
    $url = kenalobat_url(substr($path, strlen('/KenalObat/')));
}
}
    if ($url !== '') {
        ?>
        <img src="<?= h($url) ?>" alt="Foto saat ini"
             class="img-thumbnail d-block mb-2" style="max-width: 180px;">
        <?php
    }
}

// Mencatat aktivitas admin sebagai pengganti MySQL Trigger
function catatAktivitasAdmin(
    string $tipe,
    string $judul,
    string $deskripsi
): void {
    dbAdmin(
        'INSERT INTO aktivitas_admin (tipe, judul, deskripsi)
         VALUES (?, ?, ?)',
        'sss',
        $tipe,
        $judul,
        $deskripsi
    );
}