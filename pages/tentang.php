<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta
      name="description"
      content="KenalObat — Platform informasi dan edukasi obat terpercaya."
    />
    <title>Tentang Kami — KenalObat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="<?= versioned_asset_url('assets/css/style.css') ?>" />
    <link rel="stylesheet" href="/KenalObat/assets/css/animasi.css" />
    <link rel="stylesheet" href="/KenalObat/assets/css/drawer-redesign.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  </head>
  <body class="tentang-page">
    <?php include '../includes/header.php'; ?>

    <div
      class="offcanvas offcanvas-end site-drawer"
      tabindex="-1"
      id="siteMenu"
      aria-labelledby="siteMenuLabel"
    >
      <div class="offcanvas-header">
        <div class="drawer-brand">
          <img src="/KenalObat/assets/logo.png" alt="" width="42" height="42" />
          <h2 id="siteMenuLabel">Kenal<span>Obat</span></h2>
        </div>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="offcanvas"
          aria-label="Tutup"
        ></button>
      </div>
      <div class="offcanvas-body">
        <p class="drawer-caption">Menu utama</p>
        <nav class="drawer-nav">
          <a href="../index.php"
            ><i class="bi bi-house-door" aria-hidden="true"></i
            ><span>Beranda</span></a
          ><a href="/KenalObat/pages/daftar-obat.php"
            ><i class="bi bi-capsule" aria-hidden="true"></i
            ><span>Daftar Obat</span></a
          ><a href="/KenalObat/pages/edukasi.php"
            ><i class="bi bi-book" aria-hidden="true"></i
            ><span>Edukasi</span></a
          ><a class="is-current" href="/KenalObat/pages/tentang.php" aria-current="page"
            ><i class="bi bi-info-circle" aria-hidden="true"></i
            ><span>Tentang</span></a
          >
        </nav>
        <a class="drawer-login" href="/KenalObat/admin/login.php"
          ><i class="bi bi-person" aria-hidden="true"></i
          ><span>Login Admin</span></a
        >
        <div class="drawer-note">
          <i class="bi bi-shield-check" aria-hidden="true"></i
          ><span>Informasi untuk edukasi, bukan diagnosis.</span>
        </div>
      </div>
    </div>

    <main>
      <section class="page-intro-header py-5 mt-4">
        <div class="container page-shell">
          <div class="row">
            <div class="col-lg-8">
              <span class="page-badge mb-3 d-inline-block">
                <i class="bi bi-info-circle"></i> TENTANG KENALOBAT
              </span>
              <h1 class="display-5 fw-bold text-dark-navy">Solusi Informasi Obat Praktis untuk Masyarakat</h1>
              <p class="lead text-secondary">
                KenalObat berkomitmen memberikan edukasi kesehatan yang terpercaya, memudahkan Anda mengenali dan memahami obat dengan benar.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section class="py-5 bg-white border-top border-light">
        <div class="container page-shell py-lg-4">
          <div class="row g-5 align-items-center">
            <div class="col-lg-6">
              <span class="section-kicker text-teal">MISI KAMI</span>
              <h2 class="h2 text-dark-navy fw-bold mb-4">Membangun Kesadaran Kesehatan Melalui Edukasi</h2>
              <p class="text-secondary mb-4 leading-relaxed">
                KenalObat lahir dari kebutuhan akan informasi obat yang mudah diakses dan dipahami. Kami percaya bahwa pemahaman yang benar tentang obat adalah langkah awal menuju penggunaan obat yang aman dan rasional.
              </p>
              <div class="row g-4 pt-3">
                <div class="col-sm-6">
                  <div class="feature-small d-flex gap-3">
                    <div class="icon-circle bg-soft-sage text-teal flex-shrink-0">
                      <i class="bi bi-search"></i>
                    </div>
                    <div>
                      <h4 class="h6 fw-bold text-dark-navy mb-1">Akses Mudah</h4>
                      <p class="small text-secondary mb-0">Informasi obat dapat dicari kapan saja dan di mana saja.</p>
                    </div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="feature-small d-flex gap-3">
                    <div class="icon-circle bg-soft-sage text-teal flex-shrink-0">
                      <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                      <h4 class="h6 fw-bold text-dark-navy mb-1">Terpercaya</h4>
                      <p class="small text-secondary mb-0">Konten disusun berdasarkan referensi medis yang valid.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="about-img-frame position-relative">
                <img src="/KenalObat/assets/edukasi-hero.webp" alt="Edukasi Kesehatan" class="img-fluid rounded-4 shadow-sm" style="height: 350px; width: 100%; object-fit: cover;">
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="py-5 bg-soft-neutral">
        <div class="container page-shell py-lg-4 text-center">
          <div class="max-w-700 mx-auto mb-5">
            <span class="section-kicker text-teal">STANDAR KAMI</span>
            <h2 class="h2 text-dark-navy fw-bold mb-3">Nilai yang Kami Pegang</h2>
            <p class="text-secondary">Kami menjunjung tinggi integritas informasi untuk memastikan setiap pengguna mendapatkan edukasi terbaik.</p>
          </div>
          <div class="row g-4 text-start">
            <div class="col-md-4">
              <div class="value-card bg-white p-4 rounded-4 shadow-sm border h-100">
                <i class="bi bi-journal-check text-teal fs-2 mb-3 d-block"></i>
                <h3 class="h5 fw-bold text-dark-navy mb-3">Kejelasan Informasi</h3>
                <p class="small text-secondary mb-0">Menyajikan data obat dalam bahasa yang sederhana namun tetap akurat secara medis agar mudah dipahami semua kalangan.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="value-card bg-white p-4 rounded-4 shadow-sm border h-100">
                <i class="bi bi-heart-pulse text-teal fs-2 mb-3 d-block"></i>
                <h3 class="h5 fw-bold text-dark-navy mb-3">Fokus Pengguna</h3>
                <p class="small text-secondary mb-0">Mendesain platform yang intuitif dan responsif untuk memberikan pengalaman pencarian informasi yang cepat dan efisien.</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="value-card bg-white p-4 rounded-4 shadow-sm border h-100">
                <i class="bi bi-patch-check text-teal fs-2 mb-3 d-block"></i>
                <h3 class="h5 fw-bold text-dark-navy mb-3">Keamanan Data</h3>
                <p class="small text-secondary mb-0">Menjaga kerahasiaan dan privasi pengguna sebagai prioritas utama dalam operasional platform digital kami.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="py-5 bg-white">
        <div class="container page-shell py-lg-4">
          <div class="cta-card bg-dark-navy text-white p-5 rounded-4 text-center overflow-hidden position-relative">
            <div class="position-relative z-1">
              <h2 class="h2 fw-bold mb-3">Mari Bijak Mengenal Obat</h2>
              <p class="opacity-75 mb-4 max-w-600 mx-auto">
                Dapatkan informasi obat yang Anda butuhkan sekarang. Mulailah perjalanan kesehatan Anda dengan pengetahuan yang benar bersama KenalObat.
              </p>
              <div class="d-flex justify-content-center gap-3">
                <a href="/KenalObat/pages/daftar-obat.php" class="btn btn-brand px-4 py-2 border-0">Cari Obat <i class="bi bi-search ms-2"></i></a>
                <a href="/KenalObat/pages/edukasi.php" class="btn btn-outline-light px-4 py-2">Lihat Edukasi</a>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= versioned_asset_url('assets/js/script.js') ?>"></script>
    <script src="/KenalObat/assets/js/animasi.js"></script>
    <!-- Data pipeline: konfigurasi -> repository (REST API) -> service -> renderer -> controller -->
    <script src="<?= versioned_asset_url('assets/js/config/config.js') ?>"></script>
    <script src="<?= versioned_asset_url('assets/js/repositories/dataRepository.js') ?>"></script>
    <script src="<?= versioned_asset_url('assets/js/services/apiService.js') ?>"></script>
    <script src="<?= versioned_asset_url('assets/js/components/uiComponents.js') ?>"></script>
    <script src="<?= versioned_asset_url('assets/js/app.js') ?>"></script>
  </body>
</html>
