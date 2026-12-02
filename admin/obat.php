<?php
require_once __DIR__ . '/../includes/auth.php';
wajibLoginAdmin();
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
    #sidebar { width: 250px; background: white; min-height: 100vh; position: fixed; border-right: 1px solid var(--ko-border); padding: 1.5rem 1rem; }
    .nav-link { color: var(--ko-secondary); font-weight: 500; border-radius: 10px; padding: 0.6rem 1rem; margin-bottom: 0.2rem; }
    .nav-link.active { background: #E7F4F3; color: var(--ko-primary); font-weight: 600; }
    #main-content { margin-left: 250px; padding: 2rem; }
    .table-container { background: white; border: 1px solid var(--ko-border); border-radius: 12px; overflow: hidden; }
    .table thead { background: #E7F4F3; }
    .table th { padding: 1rem; border: none; font-weight: 600; }
    .table td { padding: 1rem; vertical-align: middle; border-bottom: 1px solid var(--ko-border); }
    .btn-teal { background: var(--ko-primary); color: white; }
  </style>
</head>
<body>

<div id="sidebar">
  <div class="d-flex align-items-center mb-4 px-2">
    <img src="/KenalObat/assets/logo.png" width="36" height="36" class="me-2">
    <span class="fw-bold fs-5">Kenal<span style="color: var(--ko-primary);">Obat</span></span>
  </div>
  <nav class="nav flex-column">
    <a href="/KenalObat/admin/dashboard.php" class="nav-link"><i class="bi bi-grid-fill me-2"></i>Dashboard</a>
    <a href="/KenalObat/admin/obat.php" class="nav-link active"><i class="bi bi-capsule me-2"></i>Kelola Obat</a>
    <a href="/KenalObat/admin/kategori.php" class="nav-link"><i class="bi bi-layers me-2"></i>Kelola Kategori</a>
    <a href="/KenalObat/admin/edukasi.php" class="nav-link"><i class="bi bi-book me-2"></i>Kelola Edukasi</a>
  </nav>
</div>

<div id="main-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold fs-3 mb-1">Kelola Obat</h2>
      <p class="text-secondary mb-0">Kelola informasi obat yang tersedia di KenalObat.</p>
    </div>
    <a href="/KenalObat/admin/tambah-obat.php" class="btn btn-teal px-3 py-2"><i class="bi bi-plus me-1"></i>Tambah Obat</a>
  </div>

  <div class="table-container p-3 mb-3">
    <input type="text" class="form-control mb-3" placeholder="Cari Nama Obat..." style="max-width: 300px;">
    <table class="table mb-0">
      <thead>
        <tr><th>Nama Obat</th><th>Kategori</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <tr><td>Paracetamol</td><td>Demam</td><td><i class="bi bi-pencil text-primary me-2"></i><i class="bi bi-trash text-danger"></i></td></tr>
        <tr><td>Cetirizine</td><td>Alergi</td><td><i class="bi bi-pencil text-primary me-2"></i><i class="bi bi-trash text-danger"></i></td></tr>
        <tr><td>Amoxicillin</td><td>Antibiotik</td><td><i class="bi bi-pencil text-primary me-2"></i><i class="bi bi-trash text-danger"></i></td></tr>
        <tr><td>Oralit</td><td>Diare</td><td><i class="bi bi-pencil text-primary me-2"></i><i class="bi bi-trash text-danger"></i></td></tr>
      </tbody>
    </table>
    <div class="mt-3 text-secondary small">Menampilkan 1 - 4 dari 67 obat</div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Data Architecture Scripts -->
  <script src="/KenalObat/assets/js/config/config.js"></script>
  <script src="/KenalObat/data/mockData.js"></script>
  <script src="/KenalObat/assets/js/repositories/dataRepository.js"></script>
  <script src="/KenalObat/assets/js/services/apiService.js"></script>
  <script src="/KenalObat/assets/js/components/uiComponents.js"></script>
  <script src="/KenalObat/assets/js/app.js"></script>
</body>
</html>
