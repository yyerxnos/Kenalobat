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
  <link rel="stylesheet" href="<?= kenalobat_url() ?>assets/css/animasi.css">
</head>
<body class="catalog-page">

  <?php include '../includes/header.php'; ?>

  <div class="offcanvas offcanvas-end site-drawer" tabindex="-1" id="siteMenu" aria-labelledby="siteMenuLabel">
    <div class="offcanvas-header">
      <div class="drawer-brand">
        <img src="<?= kenalobat_url() ?>assets/logo.png" alt="Logo KenalObat" width="42" height="42">
        <h2 id="siteMenuLabel">Kenal<span>Obat</span></h2>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body">
      <p class="drawer-caption">Menu utama</p>
      <nav class="drawer-nav">
        <a href="../index.php"><i class="bi bi-house-door" aria-hidden="true"></i><span>Beranda</span></a>
        <a class="is-current" href="<?= kenalobat_url() ?>pages/daftar-obat.php"><i class="bi bi-capsule" aria-hidden="true"></i><span>Daftar Obat</span></a>
        <a href="<?= kenalobat_url() ?>pages/edukasi.php"><i class="bi bi-book" aria-hidden="true"></i><span>Edukasi</span></a>
        <a href="<?= kenalobat_url() ?>pages/tentang.php"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Tentang</span></a>
      </nav>
      <a class="drawer-login" href="<?= kenalobat_url() ?>admin/login.php"><i class="bi bi-person" aria-hidden="true"></i><span>Login Admin</span></a>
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
        <div class="catalog-search-row">
          <div class="search-wrap">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input id="searchMedicine" type="search" class="form-control" placeholder="Cari Nama Obat..." aria-label="Cari nama obat">
          </div>
          <div class="filter-control">
            <button id="filterToggle" class="filter-toggle" type="button" aria-label="Buka filter kategori" aria-controls="categoryFilterPanel" aria-expanded="false">
              <i class="bi bi-sliders2" aria-hidden="true"></i>
              <span>Filter</span>
            </button>
            <div id="categoryFilterPanel" class="filter-panel" hidden>
              <div class="filter-header">
                <div class="filter-title"><i class="bi bi-funnel"></i> Filter Obat</div>
                <button id="resetFilter" type="button" class="btn-reset">Reset Filter</button>
              </div>
              <div class="filter-body">
                <div class="filter-group">
                  <label for="filterCategory">Kategori Obat</label>
                  <div id="categoryFilterOptions" class="category-filter-options"></div>
                  <select id="filterCategory" class="form-select" hidden>
                    <option value="">Semua Kategori</option>
                  </select>
                </div>
                <div class="filter-group">
                  <label for="filterSort">Urutkan Berdasarkan</label>
                  <select id="filterSort" class="form-select">
                    <option value="asc">Nama Obat (A-Z)</option>
                    <option value="desc">Nama Obat (Z-A)</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div id="activeCategory" class="active-category" hidden aria-live="polite"></div>
      </div>
    </section>

    <section class="container page-shell catalog-content-section">
      <div id="medicineGrid" class="medicine-grid" aria-live="polite"></div>

      <div id="emptyState" class="empty-state d-none" role="status"></div>

      <nav class="pagination-wrap" aria-label="Pagination daftar obat" hidden></nav>
    </section>
  </main>

  <?php include '../includes/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= versioned_asset_url('assets/js/script.js') ?>"></script>
  <script src="<?= kenalobat_url() ?>assets/js/animasi.js"></script>
    <!-- Data pipeline: konfigurasi -> repository (REST API) -> service -> renderer -> controller -->
    <script src="<?= versioned_asset_url('assets/js/config/config.js') ?>"></script>
    <script src="<?= versioned_asset_url('assets/js/repositories/dataRepository.js') ?>"></script>
    <script src="<?= versioned_asset_url('assets/js/services/apiService.js') ?>"></script>
    <script src="<?= versioned_asset_url('assets/js/components/uiComponents.js') ?>"></script>
    <script src="<?= versioned_asset_url('assets/js/app.js') ?>"></script>
</body>
</html>
