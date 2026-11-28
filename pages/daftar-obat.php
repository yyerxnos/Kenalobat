<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Daftar obat edukatif KenalObat — Professional Medicine Catalogue.">
  <title>Daftar Obat — KenalObat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= versioned_asset_url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="/KenalObat/assets/css/animasi.css">
</head>
<body class="catalog-page">

  <?php include '../includes/header.php'; ?>

  <div class="offcanvas offcanvas-end site-drawer" tabindex="-1" id="siteMenu" aria-labelledby="siteMenuLabel">
    <div class="offcanvas-header">
      <div class="drawer-brand">
        <img src="/KenalObat/assets/logo.png" alt="Logo KenalObat" width="42" height="42">
        <h2 id="siteMenuLabel">Kenal<span>Obat</span></h2>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body">
      <p class="drawer-caption">Menu utama</p>
      <nav class="drawer-nav">
        <a href="../index.php"><i class="bi bi-house-door" aria-hidden="true"></i><span>Beranda</span></a>
        <a class="is-current" href="/KenalObat/pages/daftar-obat.php"><i class="bi bi-capsule" aria-hidden="true"></i><span>Daftar Obat</span></a>
        <a href="/KenalObat/pages/edukasi.php"><i class="bi bi-book" aria-hidden="true"></i><span>Edukasi</span></a>
        <a href="/KenalObat/pages/tentang.php"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Tentang</span></a>
      </nav>
      <a class="drawer-login" href="/KenalObat/admin/login.php"><i class="bi bi-person" aria-hidden="true"></i><span>Login Admin</span></a>
      <div class="drawer-note">
        <i class="bi bi-shield-check" aria-hidden="true"></i>
        <span>Informasi untuk edukasi, bukan diagnosis.</span>
      </div>
    </div>
  </div>

  <main>
    <section class="catalog-intro container page-shell">
      <p class="section-kicker">PUSTAKA KENALOBAT</p>
      <h1>Daftar Obat</h1>
      <p>Temukan informasi obat berdasarkan nama atau kategori untuk membantu mengenali kegunaan dan penggunaannya.</p>
      
      <div class="catalog-tools">
        <div class="search-wrap">
          <i class="bi bi-search" aria-hidden="true"></i>
          <input id="searchMedicine" type="search" class="form-control" placeholder="Cari Nama Obat..." aria-label="Cari nama obat">
        </div>
        <div class="category-wrap">
          <label for="categoryFilter">Kategori obat</label>
          <div class="select-box">
            <select id="categoryFilter" class="form-select">
              <option value="all">Pilih kategori obat</option>
              <option value="analgesik">Analgesik</option>
              <option value="antihistamin">Antihistamin</option>
              <option value="antibiotik">Antibiotik</option>
              <option value="rehidrasi">Rehidrasi</option>
            </select>
          </div>
        </div>
      </div>
    </section>

    <section class="container page-shell">
      <div id="medicineGrid" class="medicine-grid">
        <!-- Paracetamol -->
        <article class="medicine-card">
          <div class="medicine-image">
            <img src="/KenalObat/assets/obat/paracetamol.png" alt="Paracetamol" loading="lazy">
          </div>
          <div class="medicine-body">
            <span class="medicine-category">ANALGESIK</span>
            <h2>Paracetamol</h2>
            <p>Meredakan demam dan nyeri ringan.</p>
            <a href="/KenalObat/pages/detail-obat.php?medicine=Paracetamol" class="card-link">
              Lihat detail <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </article>

        <!-- Amoxicillin -->
        <article class="medicine-card">
          <div class="medicine-image">
            <img src="/KenalObat/assets/obat/amoxcillin.jpg" alt="Amoxicillin" loading="lazy">
          </div>
          <div class="medicine-body">
            <span class="medicine-category">ANTIBIOTIK</span>
            <h2>Amoxicillin</h2>
            <p>Antibiotik untuk infeksi bakteri tertentu.</p>
            <a href="/KenalObat/pages/detail-obat.php?medicine=Amoxicillin" class="card-link">
              Lihat detail <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </article>

        <!-- Cetirizine -->
        <article class="medicine-card">
          <div class="medicine-image">
            <img src="/KenalObat/assets/obat/cetirezine.jpg" alt="Cetirizine" loading="lazy">
          </div>
          <div class="medicine-body">
            <span class="medicine-category">ANTIHISTAMIN</span>
            <h2>Cetirizine</h2>
            <p>Membantu meredakan gejala alergi.</p>
            <a href="/KenalObat/pages/detail-obat.php?medicine=Cetirizine" class="card-link">
              Lihat detail <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </article>

        <!-- Oralit -->
        <article class="medicine-card">
          <div class="medicine-image">
            <img src="/KenalObat/assets/obat/oralit.jpg" alt="Oralit" loading="lazy">
          </div>
          <div class="medicine-body">
            <span class="medicine-category">REHIDRASI</span>
            <h2>Oralit</h2>
            <p>Mengganti cairan dan elektrolit tubuh.</p>
            <a href="/KenalObat/pages/detail-obat.php?medicine=Oralit" class="card-link">
              Lihat detail <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </article>
      </div>

      <div id="emptyState" class="empty-state d-none">
        <i class="bi bi-search"></i>
        <h2>Obat tidak ditemukan</h2>
        <p>Coba gunakan nama atau kategori lain.</p>
      </div>

      <nav class="pagination-wrap" aria-label="Pagination daftar obat">
        <button class="page-control" type="button" aria-label="Halaman sebelumnya" disabled>
          <i class="bi bi-chevron-left"></i>
        </button>
        <button class="page-control active" type="button">1</button>
        <button class="page-control" type="button">2</button>
        <button class="page-control" type="button" aria-label="Halaman berikutnya">
          <i class="bi bi-chevron-right"></i>
        </button>
      </nav>
    </section>
  </main>

  <?php include '../includes/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= versioned_asset_url('assets/js/script.js') ?>"></script>
  <script src="/KenalObat/assets/js/animasi.js"></script>
  <!-- Data Architecture Scripts -->
  <script src="/KenalObat/assets/js/config/config.js"></script>
  <script src="/KenalObat/data/mockData.js"></script>
  <script src="/KenalObat/assets/js/repositories/dataRepository.js"></script>
  <script src="/KenalObat/assets/js/services/apiService.js"></script>
  <script src="/KenalObat/assets/js/components/uiComponents.js"></script>
  <script src="/KenalObat/assets/js/app.js"></script>
</body>
</html>
