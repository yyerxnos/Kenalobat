<?php require_once __DIR__ . '/functions.php'; ?>
<header class="site-header">
      <nav class="navbar navbar-expand-lg" aria-label="Navigasi utama">
        <div class="container-fluid page-shell">
          <a class="brand" href="<?= kenalobat_url() ?>index.php"
            ><img src="<?= kenalobat_url() ?>assets/logo.png" alt="" width="42" height="42" /><span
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