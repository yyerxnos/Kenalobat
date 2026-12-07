<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/admin-crud.php';

$id = isset($_GET['id']) ? idAdmin(INPUT_GET) : 0;
$nama = '';
$pesan = '';

if ($id) {
    $kategori = dbAdmin(
        'SELECT nama_kategori FROM kategori_obat WHERE id = ?', 'i', $id
    )->get_result()->fetch_assoc();

    if (!$kategori) {
        http_response_code(404);
        exit('Kategori tidak ditemukan.');
    }

    $nama = $kategori['nama_kategori'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekFormAdmin();
    $nama = teksAdmin('nama_kategori');

    if ($nama === '' || mb_strlen($nama) > 100) {
        $pesan = 'Nama kategori wajib diisi dan maksimal 100 karakter.';
    } else {
        try {
            if ($id) {
                dbAdmin(
                    'UPDATE kategori_obat SET nama_kategori = ? WHERE id = ?',
                    'si', $nama, $id
                );
            } else {
    $koneksi->begin_transaction();

    try {
        dbAdmin(
            'INSERT INTO kategori_obat (nama_kategori, slug) VALUES (?, ?)',
            'ss', $nama, slugAdmin($nama)
        );

        catatAktivitasAdmin(
            'kategori_baru',
            'Kategori baru ditambahkan',
            $nama
        );

        $koneksi->commit();
    } catch (Throwable $error) {
        $koneksi->rollback();
        throw $error;
    }
}

            kembaliAdmin('kategori.php');
        } catch (mysqli_sql_exception $error) {
            $pesan = pesanDatabaseAdmin($error);
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Kategori — KenalObat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --ko-primary: #14B8A6;
      --ko-navy: #142338;
      --ko-secondary: #64748B;
      --ko-border: #E2E8F0;
      --ko-bg: #F4F8FA;
    }
    body { background: var(--ko-bg); font-family: 'Inter', sans-serif; color: var(--ko-navy); }
    .nav-link { color: var(--ko-secondary); font-weight: 500; border-radius: 10px; padding: 0.6rem 1rem; margin-bottom: 0.2rem; }
    .nav-link.active { background: #E7F4F3; color: var(--ko-primary); font-weight: 600; }
    .card-custom { background: white; border: 1px solid var(--ko-border); border-radius: 12px; padding: 2rem; max-width: 600px; }
    .btn-teal { background: var(--ko-primary); color: white; }
  </style>
</head>
<body>

<?php require __DIR__ . '/../includes/admin-sidebar.php'; ?>

<div id="main-content">
  <div class="mb-4">
    <h2 class="fw-bold fs-3 mb-1"><?= $id ? 'Edit Kategori' : 'Tambah Kategori' ?></h2>
    <p class="text-secondary mb-0">Lengkapi Informasi kategori di bawah ini</p>
  </div>

  <div class="card-custom">
    <?php tampilPesanAdmin($pesan); ?>
<form method="post" data-admin-submit>
  <?php tokenAdmin(); ?>

  <div class="mb-3">
    <label for="nama-kategori" class="form-label">Nama Kategori</label>
    <input id="nama-kategori" name="nama_kategori" type="text"
           class="form-control" maxlength="100" required value="<?= h($nama) ?>">
  </div>

  <a href="kategori.php" class="btn btn-outline-secondary px-4">Batal</a>
  <button type="submit" class="btn btn-teal px-4">Simpan Kategori</button>
</form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Data Architecture Scripts -->
  <script src="<?= kenalobat_url() ?>assets/js/config/config.js"></script>
  <script src="<?= kenalobat_url() ?>data/mockData.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/repositories/dataRepository.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/services/apiService.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/components/uiComponents.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/app.js"></script>
</body>
</html>
