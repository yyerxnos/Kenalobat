<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta
      name="description"
      content="Pusat Edukasi KenalObat — Artikel dan panduan penggunaan obat."
    />
    <title>Edukasi — KenalObat</title>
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
  <body class="edukasi-page">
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
          ><a class="is-current" href="/KenalObat/pages/edukasi.php" aria-current="page"
            ><i class="bi bi-book" aria-hidden="true"></i
            ><span>Edukasi</span></a
          ><a href="/KenalObat/pages/tentang.php"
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
                <i class="bi bi-journal-medical"></i> PUSAT EDUKASI KENALOBAT
              </span>
              <h1 class="display-5 fw-bold text-dark-navy">Artikel dan Panduan Penggunaan Obat</h1>
              <p class="lead text-secondary">
                Temukan berbagai informasi dan pengetahuan seputar penggunaan obat untuk membantu meningkatkan pemahaman kesehatan secara bijak dan aman.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section class="py-5 bg-white border-top border-light">
        <div class="container page-shell py-lg-4">
          <div class="mb-4 mb-lg-5">
            <span class="section-kicker text-teal">REKOMENDASI UTAMA</span>
            <h2 class="h2 font-bold text-dark-navy mb-2">Artikel Unggulan</h2>
            <p class="text-secondary mb-0">Artikel pilihan yang paling relevan dan bermanfaat untuk menambah wawasanmu.</p>
          </div>

          <div class="editorial-featured-card border rounded-4 overflow-hidden shadow-sm bg-white">
            <div class="row g-0 align-items-center">
              <div class="col-lg-6">
                <div class="featured-img-wrap h-100">
                  <img src="/KenalObat/assets/edukasi-hero.webp" alt="Panduan Membaca Label Obat dengan Benar dan Aman" class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 350px;">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="p-4 p-md-5">
                  <span class="category-tag badge bg-light text-teal mb-3">PANDUAN UTAMA</span>
                  <h3 class="h2 text-dark-navy fw-bold mb-3">Panduan Membaca Label Obat dengan Benar dan Aman</h3>
                  <p class="text-secondary mb-4">
                    Pahami simbol, aturan dosis, serta tanggal kadaluarsa sebelum mengonsumsi obat apa pun.
                  </p>
                  <div class="editorial-meta pt-3 border-top border-light d-flex align-items-center justify-content-between">
                    <span class="small text-muted"><i class="bi bi-clock me-1"></i> 18 Feb 2026 • 4 menit baca</span>
                    <a href="/KenalObat/pages/detail-edukasi.php?id=1" class="text-teal fw-bold text-decoration-none">
                      Baca Artikel <i class="bi bi-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="py-5 bg-soft-neutral">
        <div class="container page-shell py-lg-4">
          <div class="mb-4 mb-lg-5">
            <span class="section-kicker text-teal">KOLEKSI EDISI HEALTHCARE</span>
            <h2 class="h2 font-bold text-dark-navy mb-2">Artikel Edukasi Lainnya</h2>
            <p class="text-secondary mb-0">Jelajahi berbagai artikel edukasi untuk menambah pengetahuanmu tentang obat.</p>
          </div>

          <div class="row g-4" id="education-list">
            <!-- Article Card 1 -->
            <div class="col-lg-4 col-md-6">
              <article class="article-card h-100 bg-white border rounded-4 overflow-hidden shadow-sm p-3">
                <div class="article-thumb mb-3">
                  <img src="/KenalObat/assets/edukasi-1.webp" alt="Bahaya Penggunaan Antibiotik Tanpa Resep Dokter" class="img-fluid rounded-3 w-100" style="height: 200px; object-fit: cover;">
                </div>
                <div class="article-body d-flex flex-column h-100">
                  <span class="category-tag text-teal small fw-bold mb-2">KEAMANAN OBAT</span>
                  <h3 class="h5 fw-bold text-dark-navy mb-2">Bahaya Penggunaan Antibiotik Tanpa Resep Dokter</h3>
                  <p class="small text-secondary mb-4">Penggunaan antibiotik yang tidak tepat memicu resistensi bakteri berbahaya bagi kesehatan.</p>
                  <div class="editorial-meta pt-3 border-top border-light d-flex align-items-center justify-content-between mt-auto">
                    <span class="small text-muted"><i class="bi bi-clock me-1"></i> 15 Feb 2026</span>
                    <a href="/KenalObat/pages/detail-edukasi.php?id=2" class="text-teal small fw-bold text-decoration-none">Baca <i class="bi bi-arrow-right"></i></a>
                  </div>
                </div>
              </article>
            </div>

            <!-- Article Card 2 -->
            <div class="col-lg-4 col-md-6">
              <article class="article-card h-100 bg-white border rounded-4 overflow-hidden shadow-sm p-3">
                <div class="article-thumb mb-3">
                  <img src="/KenalObat/assets/edukasi-2.webp" alt="Tips Menyimpan Obat di Rumah Agar Efektivitas Terjaga" class="img-fluid rounded-3 w-100" style="height: 200px; object-fit: cover;">
                </div>
                <div class="article-body d-flex flex-column h-100">
                  <span class="category-tag text-teal small fw-bold mb-2">PENYIMPANAN</span>
                  <h3 class="h5 fw-bold text-dark-navy mb-2">Tips Menyimpan Obat di Rumah Agar Efektivitas Terjaga</h3>
                  <p class="small text-secondary mb-4">Hindari tempat lembap dan paparan sinar matahari langsung yang dapat merusak zat aktif obat.</p>
                  <div class="editorial-meta pt-3 border-top border-light d-flex align-items-center justify-content-between mt-auto">
                    <span class="small text-muted"><i class="bi bi-clock me-1"></i> 12 Feb 2026</span>
                    <a href="/KenalObat/pages/detail-edukasi.php?id=3" class="text-teal small fw-bold text-decoration-none">Baca <i class="bi bi-arrow-right"></i></a>
                  </div>
                </div>
              </article>
            </div>

            <!-- Article Card 3 -->
            <div class="col-lg-4 col-md-6">
              <article class="article-card h-100 bg-white border rounded-4 overflow-hidden shadow-sm p-3">
                <div class="article-thumb mb-3">
                  <img src="/KenalObat/assets/edukasi-3.webp" alt="Mengenal Efek Samping Obat dan Cara Mengatasinya" class="img-fluid rounded-3 w-100" style="height: 200px; object-fit: cover;">
                </div>
                <div class="article-body d-flex flex-column h-100">
                  <span class="category-tag text-teal small fw-bold mb-2">EDUKASI OBAT</span>
                  <h3 class="h5 fw-bold text-dark-navy mb-2">Mengenal Efek Samping Obat dan Cara Mengatasinya</h3>
                  <p class="small text-secondary mb-4">Setiap obat memiliki potensi efek samping. Pelajari kapan harus berkonsultasi dengan apoteker.</p>
                  <div class="editorial-meta pt-3 border-top border-light d-flex align-items-center justify-content-between mt-auto">
                    <span class="small text-muted"><i class="bi bi-clock me-1"></i> 10 Feb 2026</span>
                    <a href="/KenalObat/pages/detail-edukasi.php?id=4" class="text-teal small fw-bold text-decoration-none">Baca <i class="bi bi-arrow-right"></i></a>
                  </div>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section class="py-5 bg-white">
        <div class="container page-shell py-lg-4">
          <div class="reminder-card bg-soft-sage p-4 p-md-5 rounded-4">
            <div class="row g-4 align-items-center">
              <div class="col-lg-5">
                <img src="/KenalObat/assets/edukasi-reminder.webp" alt="Ilustrasi Edukasi Penggunaan Obat" class="img-fluid rounded-4 shadow-sm" style="width: 100%; height: auto; object-fit: cover;">
              </div>
              <div class="col-lg-7">
                <span class="section-kicker text-teal">INFORMASI PENTING</span>
                <h2 class="h2 text-dark-navy fw-bold mb-3">Pahami Sebelum Menggunakan</h2>
                <p class="text-secondary mb-4">
                  Informasi yang baik membantu kita lebih bijak dalam memahami penggunaan obat. Selalu perhatikan panduan berikut sebelum Anda meminum obat.
                </p>
                <div class="d-flex flex-column gap-3">
                  <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-check-circle-fill text-teal fs-5 mt-1"></i>
                    <div>
                      <h4 class="h6 text-dark-navy fw-bold mb-1">Periksa Tanggal Kadaluarsa</h4>
                      <p class="small text-secondary mb-0">Pastikan kemasan obat masih utuh dan tanggal kadaluarsa belum terlewati.</p>
                    </div>
                  </div>
                  <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-check-circle-fill text-teal fs-5 mt-1"></i>
                    <div>
                      <h4 class="h6 text-dark-navy fw-bold mb-1">Baca Indikasi & Aturan Pakai</h4>
                      <p class="small text-secondary mb-0">Sesuaikan dosis dengan petunjuk dokter atau instruksi resmi pada etiket obat.</p>
                    </div>
                  </div>
                  <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-check-circle-fill text-teal fs-5 mt-1"></i>
                    <div>
                      <h4 class="h6 text-dark-navy fw-bold mb-1">Konsultasikan Bila Perlu</h4>
                      <p class="small text-secondary mb-0">Jika timbul gejala tidak biasa atau efek samping, segera hubungi apoteker atau dokter.</p>
                    </div>
                  </div>
                </div>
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
    <!-- Data Architecture Scripts -->
    <script src="/KenalObat/assets/js/config/config.js"></script>
    <script src="/KenalObat/data/mockData.js"></script>
    <script src="/KenalObat/assets/js/repositories/dataRepository.js"></script>
    <script src="/KenalObat/assets/js/services/apiService.js"></script>
    <script src="/KenalObat/assets/js/components/uiComponents.js"></script>
    <script src="/KenalObat/assets/js/app.js"></script>
  </body>
</html>
