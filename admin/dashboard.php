<?php
require_once __DIR__ . '/../includes/auth.php';
wajibLoginAdmin();
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin — KenalObat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --ko-primary: #14B8A6;
      --ko-deep-teal: #0F9E9A;
      --ko-navy: #142338;
      --ko-secondary: #64748B;
      --ko-border: #E2E8F0;
      --ko-bg: #F4F8FA;
    }
    body { background: var(--ko-bg); font-family: 'Inter', sans-serif; color: var(--ko-navy); }
    #sidebar { width: 250px; background: white; min-height: 100vh; position: fixed; border-right: 1px solid var(--ko-border); padding: 1.5rem 1rem; }
    .nav-link { color: var(--ko-secondary); font-weight: 500; border-radius: 10px; padding: 0.6rem 1rem; margin-bottom: 0.2rem; }
    .nav-link:hover { background: #f8fafc; color: var(--ko-navy); }
    .nav-link.active { background: #E7F4F3; color: var(--ko-primary); font-weight: 600; }
    #main-content { margin-left: 250px; padding: 2rem; }
    .stat-card { background: white; border: 1px solid var(--ko-border); border-radius: 12px; padding: 1.25rem; }
    .stat-icon { width: 42px; height: 42px; background: #E7F4F3; color: var(--ko-primary); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .card-custom { background: white; border: 1px solid var(--ko-border); border-radius: 12px; padding: 1.5rem; }
  </style>
</head>
<body>

<div id="sidebar">
  <div class="d-flex align-items-center mb-4 px-2">
    <img src="/KenalObat/assets/logo.png" width="36" height="36" class="me-2">
    <span class="fw-bold fs-5" style="color: var(--ko-navy);">Kenal<span style="color: var(--ko-primary);">Obat</span></span>
  </div>
  <nav class="nav flex-column">
    <a href="/KenalObat/admin/dashboard.php" class="nav-link active"><i class="bi bi-grid-fill me-2"></i>Dashboard</a>
    <a href="/KenalObat/admin/obat.php" class="nav-link"><i class="bi bi-capsule me-2"></i>Kelola Obat</a>
    <a href="/KenalObat/admin/kategori.php" class="nav-link"><i class="bi bi-layers me-2"></i>Kelola Kategori</a>
    <a href="/KenalObat/admin/edukasi.php" class="nav-link"><i class="bi bi-book me-2"></i>Kelola Edukasi</a>
  </nav>
  <div style="position: absolute; bottom: 1.5rem; width: calc(100% - 2rem);">
   <form action="logout.php" method="post" class="m-0">
  <input type="hidden" name="token_form" value="<?= $_SESSION['token_form'] ?>">

  <button type="submit" class="nav-link text-danger border-0 bg-transparent">
    <i class="bi bi-box-arrow-right me-2"></i>Keluar
  </button>
</form>
  </div>
</div>

<div id="main-content">
  <!-- Page Heading -->
  <div class="mb-4">
    <h2 class="fw-bold fs-3 mb-1">Dashboard Admin</h2>
    <p class="text-secondary mb-0">Selamat datang! Kelola informasi obat dan kategori melalui dashboard KenalObat.</p>
  </div>

  <!-- Stats Grid -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="stat-card d-flex justify-content-between align-items-center">
        <div>
          <div class="text-secondary small fw-medium">Total Obat</div>
          <div class="fs-2 fw-bold my-1">67</div>
          <div class="text-secondary small">Obat Terdaftar</div>
        </div>
        <div class="stat-icon"><i class="bi bi-capsule"></i></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card d-flex justify-content-between align-items-center">
        <div>
          <div class="text-secondary small fw-medium">Total Kategori</div>
          <div class="fs-2 fw-bold my-1">8</div>
          <div class="text-secondary small">Kategori tersedia</div>
        </div>
        <div class="stat-icon"><i class="bi bi-layers"></i></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card d-flex justify-content-between align-items-center">
        <div>
          <div class="text-secondary small fw-medium">Total Edukasi</div>
          <div class="fs-2 fw-bold my-1">12</div>
          <div class="text-secondary small">Artikel edukasi</div>
        </div>
        <div class="stat-icon"><i class="bi bi-book"></i></div>
      </div>
    </div>
  </div>

  <!-- Chart & Activity Row -->
  <div class="row g-4 mb-4">
    <div class="col-md-7">
      <div class="card-custom h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-bold mb-0 fs-6">Grafik Data Obat</h5>
          <select class="form-select form-select-sm w-auto text-secondary border-0 bg-light">
            <option>6 Bulan Terakhir</option>
          </select>
        </div>
        <!-- Mock CSS Bar Chart -->
        <div class="d-flex align-items-end justify-content-between pt-4 pb-2 px-3" style="height: 200px; border-bottom: 1px solid var(--ko-border);">
          <div class="d-flex flex-column align-items-center flex-grow-1"><div style="height: 60px; width: 30px; background: var(--ko-primary); border-radius: 4px 4px 0 0;"></div><span class="small text-secondary mt-2">Jul</span></div>
          <div class="d-flex flex-column align-items-center flex-grow-1"><div style="height: 90px; width: 30px; background: var(--ko-primary); border-radius: 4px 4px 0 0;"></div><span class="small text-secondary mt-2">Agu</span></div>
          <div class="d-flex flex-column align-items-center flex-grow-1"><div style="height: 120px; width: 30px; background: var(--ko-primary); border-radius: 4px 4px 0 0;"></div><span class="small text-secondary mt-2">Sep</span></div>
          <div class="d-flex flex-column align-items-center flex-grow-1"><div style="height: 140px; width: 30px; background: var(--ko-primary); border-radius: 4px 4px 0 0;"></div><span class="small text-secondary mt-2">Okt</span></div>
          <div class="d-flex flex-column align-items-center flex-grow-1"><div style="height: 160px; width: 30px; background: var(--ko-primary); border-radius: 4px 4px 0 0;"></div><span class="small text-secondary mt-2">Nov</span></div>
          <div class="d-flex flex-column align-items-center flex-grow-1"><div style="height: 180px; width: 30px; background: var(--ko-primary); border-radius: 4px 4px 0 0;"></div><span class="small text-secondary mt-2">Des</span></div>
        </div>
      </div>
    </div>
    <div class="col-md-5">
      <div class="card-custom h-100">
        <h5 class="fw-bold mb-3 fs-6">Aktivitas Terbaru</h5>
        <div class="d-flex flex-column gap-3">
          <div class="d-flex gap-3">
            <div class="stat-icon flex-shrink-0" style="width:36px; height:36px; font-size:1rem;"><i class="bi bi-plus-lg"></i></div>
            <div>
              <div class="fw-semibold small">Obat baru ditambahkan</div>
              <div class="text-secondary extra-small" style="font-size: 0.8rem;">Paracetamol ditambahkan ke daftar obat.</div>
              <div class="text-muted extra-small" style="font-size: 0.75rem;">10 menit lalu</div>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div class="stat-icon flex-shrink-0" style="width:36px; height:36px; font-size:1rem;"><i class="bi bi-pencil"></i></div>
            <div>
              <div class="fw-semibold small">Kategori diperbarui</div>
              <div class="text-secondary extra-small" style="font-size: 0.8rem;">Kategori Demam berhasil diperbarui.</div>
              <div class="text-muted extra-small" style="font-size: 0.75rem;">1 jam lalu</div>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div class="stat-icon flex-shrink-0" style="width:36px; height:36px; font-size:1rem;"><i class="bi bi-file-earmark-text"></i></div>
            <div>
              <div class="fw-semibold small">Artikel edukasi ditambahkan</div>
              <div class="text-secondary extra-small" style="font-size: 0.8rem;">Artikel baru berhasil diterbitkan.</div>
              <div class="text-muted extra-small" style="font-size: 0.75rem;">3 jam lalu</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Access Row -->
  <h5 class="fw-bold mb-3 fs-6">Akses Cepat</h5>
  <div class="row g-3">
    <div class="col-md-4">
      <div class="card-custom">
        <h6 class="fw-bold">Kelola Obat</h6>
        <p class="text-secondary small mb-3">Tambah, edit, dan hapus informasi obat yang tersedia di KenalObat.</p>
        <a href="/KenalObat/admin/obat.php" class="text-decoration-none fw-semibold small" style="color: var(--ko-primary);">Buka Halaman &rarr;</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-custom">
        <h6 class="fw-bold">Kelola Kategori</h6>
        <p class="text-secondary small mb-3">Tambah, edit, dan hapus kategori obat yang tersedia di KenalObat.</p>
        <a href="/KenalObat/admin/kategori.php" class="text-decoration-none fw-semibold small" style="color: var(--ko-primary);">Buka Halaman &rarr;</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-custom">
        <h6 class="fw-bold">Kelola Edukasi</h6>
        <p class="text-secondary small mb-3">Tambah, edit, dan hapus artikel edukasi yang tersedia di KenalObat.</p>
        <a href="/KenalObat/admin/edukasi.php" class="text-decoration-none fw-semibold small" style="color: var(--ko-primary);">Buka Halaman &rarr;</a>
      </div>
    </div>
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
