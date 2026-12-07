<?php
require_once __DIR__ . '/functions.php';
$adminPage = basename($_SERVER['PHP_SELF']);

// Kunci identifikasi halaman aktif yang disesuaikan dengan logika pemeriksaan
$dashboardAktif = $adminPage === 'dashboard.php';
$obatAktif = in_array($adminPage, ['obat.php', 'tambah-obat.php', 'edit-obat.php'], true);
$kategoriAktif = in_array($adminPage, ['kategori.php', 'tambah-kategori.php'], true);
$edukasiAktif = in_array($adminPage, ['edukasi.php', 'tambah-edukasi.php', 'edit-edukasi.php'], true);
$masukanAktif = in_array($adminPage, ['masukan.php', 'detail-masukan.php'], true);

// Perbaikan khusus untuk halaman yang me-require tambah-*.php saat mode edit
if (isset($modeEdit) && $modeEdit === true) {
    if (strpos($_SERVER['PHP_SELF'], 'edit-obat.php') !== false) $obatAktif = true;
    if (strpos($_SERVER['PHP_SELF'], 'edit-edukasi.php') !== false) $edukasiAktif = true;
}
?>
<link rel="stylesheet" href="<?= kenalobat_url() ?>assets/css/admin.css">
<script src="<?= kenalobat_url() ?>assets/js/admin.js" defer></script>
<div id="sidebar" class="admin-sidebar">
  <div class="d-flex align-items-center mb-4 px-2">
    <img src="<?= kenalobat_url() ?>assets/logo.png" width="36" height="36" class="me-2" alt="Logo KenalObat">
    <span class="fw-bold fs-5">Kenal<span style="color: var(--ko-admin-primary);">Obat</span></span>
  </div>
  <nav class="nav flex-column admin-sidebar-nav">
    <a href="<?= kenalobat_url() ?>admin/dashboard.php" class="nav-link<?= $dashboardAktif ? ' active' : '' ?>"<?= $dashboardAktif ? ' aria-current="page"' : '' ?>><i class="bi bi-grid-fill me-2"></i>Dashboard</a>
    <a href="<?= kenalobat_url() ?>admin/obat.php" class="nav-link<?= $obatAktif ? ' active' : '' ?>"<?= $obatAktif ? ' aria-current="page"' : '' ?>><i class="bi bi-capsule me-2"></i>Kelola Obat</a>
    <a href="<?= kenalobat_url() ?>admin/kategori.php" class="nav-link<?= $kategoriAktif ? ' active' : '' ?>"<?= $kategoriAktif ? ' aria-current="page"' : '' ?>><i class="bi bi-layers me-2"></i>Kelola Kategori</a>
    <a href="<?= kenalobat_url() ?>admin/edukasi.php" class="nav-link<?= $edukasiAktif ? ' active' : '' ?>"<?= $edukasiAktif ? ' aria-current="page"' : '' ?>><i class="bi bi-book me-2"></i>Kelola Edukasi</a>
    <a href="<?= kenalobat_url() ?>admin/masukan.php" class="nav-link<?= $masukanAktif ? ' active' : '' ?>"<?= $masukanAktif ? ' aria-current="page"' : '' ?>><i class="bi bi-chat-left-text me-2"></i>Masukan Pengunjung</a>
  </nav>
  <div class="admin-logout">
    <form action="<?= kenalobat_url() ?>admin/logout.php" method="post" class="m-0">
      <input type="hidden" name="token_form" value="<?= htmlspecialchars($_SESSION['token_form'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
      <button type="submit" class="nav-link text-danger border-0 bg-transparent">
        <i class="bi bi-box-arrow-right me-2"></i>Keluar
      </button>
    </form>
  </div>
</div>
