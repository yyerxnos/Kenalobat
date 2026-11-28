<?php require_once __DIR__ . '/includes/functions.php'; ?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta
      name="description"
      content="KenalObat — edukasi obat dan zat aktif dengan bahasa mudah dipahami."
    />
    <title>KenalObat — Pahami Obat Lebih Mudah</title>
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
  </head>
  <body class="home-page">
    <!-- Header dan tombol pembuka sidebar navigasi. -->
    <header class="site-header">
      <nav class="navbar navbar-expand-lg" aria-label="Navigasi utama">
        <div class="container-fluid page-shell">
          <a class="brand" href="index.php"
            ><img src="/KenalObat/assets/logo.png" alt="" width="42" height="42" /><span
              >Kenal<span>Obat</span></span
            ></a
          >
          <button
            class="menu-button"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#siteMenu"
            aria-controls="siteMenu"
            aria-label="Buka navigasi"
          >
            <i class="bi bi-list"></i>
          </button>
        </div>
      </nav>
    </header>
    <!-- Sidebar Bootstrap Offcanvas berisi semua tautan halaman. -->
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
          <a href="index.php"
            ><i class="bi bi-house-door" aria-hidden="true"></i
            ><span>Beranda</span></a
          ><a href="/KenalObat/pages/daftar-obat.php"
            ><i class="bi bi-capsule" aria-hidden="true"></i
            ><span>Daftar Obat</span></a
          ><a href="/KenalObat/pages/edukasi.php"
            ><i class="bi bi-book" aria-hidden="true"></i
            ><span>Edukasi</span></a
          ><a href="/KenalObat/pages/tentang.php"
            ><i class="bi bi-info-circle" aria-hidden="true"></i
            ><span>Tentang</span></a
          >
        </nav>
        <a class="drawer-login" href="admin/login.php"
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
      <section class="hero-section" id="home">
        <div
          class="hero-photo"
          role="img"
          aria-label="Botol obat, kapsul, buku, dan tanaman herbal"
        ></div>
        <div class="hero-overlay"></div>
        <div class="container page-shell hero-content">
          <div class="hero-copy">
            <p class="eyebrow">Informasi obat yang mudah dipahami</p>
            <h1>Kenali Obat,<br />Jaga <span>Kesehatan</span></h1>
            <p class="hero-lead">
              Temukan informasi obat, manfaat, dosis, dan efek samping dengan
              mudah untuk menambah pengetahuan tentang penggunaan obat yang
              tepat.
            </p>
            <form class="hero-search" action="/KenalObat/pages/daftar-obat.php" method="get">
              <i class="bi bi-search" aria-hidden="true"></i>
              <label class="visually-hidden" for="home-search"
                >Cari nama obat</label
              >
              <input
                id="home-search"
                name="q"
                type="search"
                placeholder="Cari Nama Obat..."
              />
              <button type="submit">Cari Obat</button>
            </form>
          </div>
        </div>
      </section>
      <section class="popular-section" id="edukasi">
        <div class="container page-shell">
          <p class="section-kicker">Pilihan informasi</p>
          <h2>Obat Populer</h2>
          <p class="section-copy">
            Temukan informasi obat yang sering dicari dan kenali kegunaannya.
          </p>
          <div class="medicine-grid home-medicine-grid">
            <article class="medicine-card">
              <img
                src="/KenalObat/assets/obat/paracetamol.png"
                alt="Paracetamol"
                loading="lazy"
              />
              <h3>Paracetamol</h3>
              <p>Meredakan demam dan nyeri ringan.</p>
              <a href="/KenalObat/pages/detail-obat.php?medicine=Paracetamol"
                >Lihat Detail <i class="bi bi-arrow-right"></i
              ></a>
            </article>
            <article class="medicine-card">
              <img
                src="/KenalObat/assets/obat/cetirezine.jpg"
                alt="Cetirizine"
                loading="lazy"
              />
              <h3>Cetirizine</h3>
              <p>Membantu meredakan gejala alergi.</p>
              <a href="/KenalObat/pages/detail-obat.php?medicine=Cetirizine"
                >Lihat Detail <i class="bi bi-arrow-right"></i
              ></a>
            </article>
            <article class="medicine-card">
              <img
                src="/KenalObat/assets/obat/amoxcillin.jpg"
                alt="Amoxicillin"
                loading="lazy"
              />
              <h3>Amoxicillin</h3>
              <p>Antibiotik untuk infeksi bakteri tertentu.</p>
              <a href="/KenalObat/pages/detail-obat.php?medicine=Amoxicillin"
                >Lihat Detail <i class="bi bi-arrow-right"></i
              ></a>
            </article>
            <article class="medicine-card">
              <img src="/KenalObat/assets/obat/oralit.jpg" alt="Oralit" loading="lazy" />
              <h3>Oralit</h3>
              <p>Mengganti cairan dan elektrolit tubuh.</p>
              <a href="/KenalObat/pages/detail-obat.php?medicine=Oralit"
                >Lihat Detail <i class="bi bi-arrow-right"></i
              ></a>
            </article>
          </div>
        </div>
      </section>
      <section class="category-section" id="tentang">
        <div class="container page-shell">
          <p class="section-kicker">Jelajahi berdasarkan kebutuhan</p>
          <h2>Kategori Obat</h2>
          <div class="category-grid">
            <a class="category-item" href="/KenalObat/pages/daftar-obat.php?category=analgesik"
              ><i class="bi bi-thermometer-half"></i><span>Demam</span></a
            >
            <a class="category-item" href="/KenalObat/pages/daftar-obat.php?category=antibiotik"
              ><i class="bi bi-prescription2"></i><span>Antibiotik</span></a
            >
            <a
              class="category-item"
              href="/KenalObat/pages/daftar-obat.php?category=antihistamin"
              ><i class="bi bi-flower1"></i><span>Alergi</span></a
            >
            <a class="category-item all" href="/KenalObat/pages/daftar-obat.php"
              ><i class="bi bi-grid-3x3-gap"></i><span>Semua Kategori</span></a
            >
          </div>
        </div>
      </section>
    </main>
    <footer class="site-footer">
      <div class="container page-shell">
        <div class="footer-main">
          <div>
            <a class="footer-mark" href="index.php"
              ><img
                src="/KenalObat/assets/logo.png"
                alt="Logo KenalObat"
                width="56"
                height="52"
            /></a>
            <p>
              KenalObat merupakan informasi dan edukasi obat yang membantu
              masyarakat mengenali obat secara mudah dan praktis.
            </p>
          </div>
          <div>
            <h2>Navigasi</h2>
            <a href="index.php">Beranda</a
            ><a href="/KenalObat/pages/daftar-obat.php">Daftar Obat</a
            ><a href="/KenalObat/pages/edukasi.php">Edukasi</a><a href="/KenalObat/pages/tentang.php">Tentang</a>
          </div>
        </div>
        <div class="footer-bottom">
          <span>© 2026 KenalObat. All rights reserved.</span
          ><span>Untuk edukasi, bukan diagnosis.</span>
        </div>
      </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= versioned_asset_url('assets/js/script.js') ?>"></script>
    <script src="/KenalObat/assets/js/animasi.js"></script>
    <!-- Data Architecture Scripts -->
  <script src="/KenalObat/assets/js/config/config.js"></script>
  <script src="data/mockData.js"></script>
  <script src="/KenalObat/assets/js/repositories/dataRepository.js"></script>
  <script src="/KenalObat/assets/js/services/apiService.js"></script>
  <script src="/KenalObat/assets/js/components/uiComponents.js"></script>
  <script src="/KenalObat/assets/js/app.js"></script>
</body>
</html>
