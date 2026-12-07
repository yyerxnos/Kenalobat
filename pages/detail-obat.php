<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Informasi edukatif obat — KenalObat.">
  <title>Detail Obat — KenalObat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= versioned_asset_url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= kenalobat_url() ?>assets/css/animasi.css">
</head>
<body class="detail-page">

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

  <main class="container page-shell detail-main">
    <nav class="breadcrumb small-breadcrumb" aria-label="breadcrumb">
      <a href="<?= kenalobat_url() ?>pages/daftar-obat.php">Daftar Obat</a>
      <i class="bi bi-chevron-right" aria-hidden="true"></i>
      <span aria-current="page">Memuat obat...</span>
    </nav>

    <section class="detail-hero">
      <div class="product-visual">
        <div class="product-placeholder d-flex flex-column align-items-center justify-content-center h-100" role="status"><i class="bi bi-hourglass-split fs-1 text-muted"></i><span>Memuat data obat...</span></div>
      </div>
      <div class="detail-summary">
        <span class="category-pill">Memuat...</span>
        <h1>Memuat obat...</h1>
        <p>Informasi obat sedang dimuat.</p>
        <div class="active-substance">
          <span>Zat aktif</span>
          <strong>-</strong>
        </div>
      </div>
    </section>

    <aside class="important-note" aria-label="Catatan Penting">
      <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
      <div>
        <h2>Catatan Penting</h2>
        <p>Informasi obat di KenalObat bertujuan untuk edukasi dan tidak menggantikan saran dokter atau apoteker.</p>
      </div>
    </aside>


    <section class="info-panel">
  <h2>Informasi Lengkap Obat</h2>

  <div class="info-list">
    <article class="info-full">
      <h3>Deskripsi Obat</h3>
      <p id="detailDeskripsiObat">-</p>
    </article>

    <article>
      <h3>Manfaat Obat</h3>
      <p id="detailManfaatObat">-</p>
    </article>

    <article>
      <h3>Aturan Pakai</h3>
      <p id="detailAturanPakai">-</p>
    </article>

    <article>
      <h3>Efek Samping</h3>
      <p id="detailEfekSamping">-</p>
    </article>

    <article>
      <h3>Peringatan Obat</h3>
      <p id="detailPeringatanObat">-</p>
    </article>

    <article id="pregnancyWarning" class="info-full" hidden>
      <h3>Peringatan untuk Ibu Hamil</h3>
      <p>Jika sedang hamil atau merencanakan kehamilan, konsultasikan penggunaan obat ini dengan dokter atau apoteker. Konsultasikan dengan dokter sebelum menghentikan obat yang diresepkan.</p>
    </article>
  </div>
</section>

    <p class="full-disclaimer">Website ini hanya bertujuan sebagai sarana informasi dan edukasi mengenai obat-obatan secara umum. Seluruh konten tidak dimaksudkan sebagai pengganti nasihat, diagnosis, atau pengobatan medis profesional. Selalu konsultasikan dengan dokter atau apoteker yang berwenang untuk setiap pertanyaan yang berkaitan dengan kondisi medis atau pengobatan Anda.</p>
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
