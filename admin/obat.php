<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/admin-crud.php';

$pesan = hapusAdmin('obat', 'obat.php');
$cari = trim((string) filter_input(INPUT_GET, 'q'));

$daftar = dbAdmin(
    "SELECT o.id, o.nama_obat, k.nama_kategori, o.jumlah_dilihat
     FROM obat AS o
     JOIN kategori_obat AS k ON k.id = o.kategori_id
     WHERE o.nama_obat LIKE CONCAT('%', ?, '%')
     ORDER BY o.nama_obat",
    's',
    $cari
)->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelola Obat — KenalObat</title>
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
    .table-container { background: white; border: 1px solid var(--ko-border); border-radius: 12px; overflow: hidden; }
    .table thead { background: #E7F4F3; }
    .table th { padding: 1rem; border: none; font-weight: 600; }
    .table td { padding: 1rem; vertical-align: middle; border-bottom: 1px solid var(--ko-border); }
    .btn-teal { background: var(--ko-primary); color: white; }
  </style>
</head>
<body>

<?php require __DIR__ . '/../includes/admin-sidebar.php'; ?>

<div id="main-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold fs-3 mb-1">Kelola Obat</h2>
      <p class="text-secondary mb-0">Kelola informasi obat yang tersedia di KenalObat.</p>
    </div>
    <a href="<?= kenalobat_url() ?>admin/tambah-obat.php" class="btn btn-teal px-3 py-2"><i class="bi bi-plus me-1"></i>Tambah Obat</a>
  </div>

  <?php tampilPesanAdmin($pesan); ?>

  <div class="table-container p-3 mb-3">
   <form method="get" class="d-flex gap-2 mb-3">
  <input type="search" name="q" class="form-control" style="max-width: 300px;"
         placeholder="Cari nama obat" aria-label="Cari nama obat"
         value="<?= h($cari) ?>">
  <button type="submit" class="btn btn-outline-secondary">Cari</button>
</form>
    <div class="admin-table-scroll">
    <table class="table mb-0">
      <thead>
        <tr>
  <th>Nama Obat</th>
  <th>Kategori</th>
  <th class="text-end">Dilihat</th>
  <th>Aksi</th>
</tr>
      </thead>
      <tbody>
  <?php foreach ($daftar as $baris): ?>
    <tr>
      <td><?= h($baris['nama_obat']) ?></td>
      <td><?= h($baris['nama_kategori']) ?></td>
      <td class="text-end">
        <?= number_format((int) $baris['jumlah_dilihat'], 0, ',', '.') ?>
      </td>
      <td><?php aksiAdmin('edit-obat.php', (int) $baris['id']); ?></td>
    </tr>
  <?php endforeach; ?>

  <?php if (!$daftar): ?>
    <tr><td colspan="3">Tidak ada obat yang ditampilkan.</td></tr>
  <?php endif; ?>
</tbody>
    </table>
    </div>
    <div class="mt-3 text-secondary small">
      <?= $daftar ? 'Menampilkan ' . count($daftar) . ' obat' : 'Tidak ada obat untuk ditampilkan.' ?>
    </div>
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
