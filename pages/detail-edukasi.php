<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Edukasi — KenalObat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?= versioned_asset_url('assets/css/style.css') ?>" />
    <link rel="stylesheet" href="/KenalObat/assets/css/drawer-redesign.css" />
  </head>
  <body>
    <?php include '../includes/header.php'; ?>

    <div class="offcanvas offcanvas-end site-drawer" tabindex="-1" id="siteMenu">
      <!-- Offcanvas content same as edukasi.html -->
      <div class="offcanvas-header"><h2 id="siteMenuLabel">Kenal<span>Obat</span></h2><button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button></div>
      <div class="offcanvas-body">
        <nav class="drawer-nav">
          <a href="../index.php">Beranda</a>
          <a href="/KenalObat/pages/daftar-obat.php">Daftar Obat</a>
          <a class="is-current" href="/KenalObat/pages/edukasi.php">Edukasi</a>
          <a href="/KenalObat/pages/tentang.php">Tentang</a>
        </nav>
      </div>
    </div>

    <main class="py-5">
      <div class="container" style="max-width: 800px;">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
            <li class="breadcrumb-item"><a href="/KenalObat/pages/edukasi.php">Edukasi</a></li>
            <li class="breadcrumb-item active" id="article-title-breadcrumb" aria-current="page">Loading...</li>
          </ol>
        </nav>
        
        <article class="mt-4">
          <span class="badge bg-light text-teal mb-3" id="article-category">Loading...</span>
          <h1 class="display-5 fw-bold text-dark-navy mb-3" id="article-title">Loading...</h1>
          <p class="lead text-secondary mb-4" id="article-desc">Loading...</p>
          <div class="mb-4">
            <small class="text-muted"><i class="bi bi-calendar3"></i> <span id="article-date"></span> • <i class="bi bi-clock"></i> <span id="article-time"></span></small>
          </div>
          <img src="" alt="" class="img-fluid rounded-4 mb-4 w-100" id="article-image" style="height: 400px; object-fit: cover;">
          <div class="article-content text-dark-navy" style="line-height: 1.7; font-size: 1.1rem;" id="article-content">
            Loading...
          </div>
          
          <div class="mt-5 pt-4 border-top">
            <a href="/KenalObat/pages/edukasi.php" class="btn btn-outline-teal"><i class="bi bi-arrow-left"></i> Kembali ke Edukasi</a>
          </div>
          
          <div class="mt-5 p-3 bg-light rounded border small text-secondary">
            <strong>Disclaimer:</strong> Informasi ini bertujuan untuk edukasi dan bukan pengganti diagnosis atau konsultasi tenaga medis.
          </div>
        </article>
      </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= versioned_asset_url('data/mockData.js') ?>"></script>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        const id = parseInt(params.get('id'));
        const article = MOCK_ARTICLES.find(a => a.id === id);
        
        if (article) {
          document.getElementById('article-title').textContent = article.judul_artikel;
          document.getElementById('article-title-breadcrumb').textContent = article.judul_artikel;
          document.getElementById('article-category').textContent = article.kategori_artikel;
          document.getElementById('article-desc').textContent = article.deskripsi_singkat;
          document.getElementById('article-date').textContent = article.tanggal_publikasi;
          document.getElementById('article-time').textContent = article.waktu_baca;
          const image = document.getElementById('article-image');
          image.src = article.gambar_thumbnail;
          image.alt = article.judul_artikel;
          document.getElementById('article-content').innerText = article.isi_artikel;
        } else {
          document.getElementById('article-content').innerHTML = '<p>Konten tidak tersedia.</p>';
        }
      });
    </script>
  </body>
</html>
