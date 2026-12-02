<?php
require_once __DIR__ . '/../includes/auth.php';
wajibLoginAdmin();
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
    #sidebar { width: 250px; background: white; min-height: 100vh; position: fixed; border-right: 1px solid var(--ko-border); padding: 1.5rem 1rem; }
    .nav-link { color: var(--ko-secondary); font-weight: 500; border-radius: 10px; padding: 0.6rem 1rem; margin-bottom: 0.2rem; }
    .nav-link.active { background: #E7F4F3; color: var(--ko-primary); font-weight: 600; }
    #main-content { margin-left: 250px; padding: 2rem; }
    .card-custom { background: white; border: 1px solid var(--ko-border); border-radius: 12px; padding: 2rem; max-width: 600px; }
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
    <a href="/KenalObat/admin/obat.php" class="nav-link"><i class="bi bi-capsule me-2"></i>Kelola Obat</a>
    <a href="/KenalObat/admin/kategori.php" class="nav-link active"><i class="bi bi-layers me-2"></i>Kelola Kategori</a>
    <a href="/KenalObat/admin/edukasi.php" class="nav-link"><i class="bi bi-book me-2"></i>Kelola Edukasi</a>
  </nav>
</div>

<div id="main-content">
  <div class="mb-4">
    <h2 class="fw-bold fs-3 mb-1">Tambah Kategori</h2>
    <p class="text-secondary mb-0">Lengkapi Informasi kategori di bawah ini</p>
  </div>

  <div class="card-custom">
    <form>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Nama Kategori</label>
        <input type="text" class="form-control" placeholder="Masukkan nama Kategori">
      </div>
      <div class="d-flex gap-2">
        <a href="/KenalObat/admin/kategori.php" class="btn btn-outline-secondary px-4">Batal</a>
        <button type="submit" class="btn btn-teal px-4">Simpan Kategori</button>
      </div>
    </form>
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
