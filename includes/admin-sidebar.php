<?php
$adminPage = basename($_SERVER['PHP_SELF']);
?>
<link rel="stylesheet" href="/KenalObat/assets/css/admin.css">
<script src="/KenalObat/assets/js/admin.js" defer></script>
<div id="sidebar" class="admin-sidebar">
  <div class="d-flex align-items-center mb-4 px-2">
    <img src="/KenalObat/assets/logo.png" width="36" height="36" class="me-2" alt="Logo KenalObat">
    <span class="fw-bold fs-5">Kenal<span style="color: var(--ko-primary);">Obat</span></span>
  </div>
  <nav class="nav flex-column admin-sidebar-nav">
    <a href="/KenalObat/admin/dashboard.php" class="nav-link<?= $adminPage === 'dashboard.php' ? ' active' : '' ?>"><i class="bi bi-grid-fill me-2"></i>Dashboard</a>
    <a href="/KenalObat/admin/obat.php" class="nav-link<?= in_array($adminPage, ['obat.php', 'tambah-obat.php', 'edit-obat.php'], true) ? ' active' : '' ?>"><i class="bi bi-capsule me-2"></i>Kelola Obat</a>
    <a href="/KenalObat/admin/kategori.php" class="nav-link<?= in_array($adminPage, ['kategori.php', 'tambah-kategori.php'], true) ? ' active' : '' ?>"><i class="bi bi-layers me-2"></i>Kelola Kategori</a>
    <a href="/KenalObat/admin/edukasi.php" class="nav-link<?= in_array($adminPage, ['edukasi.php', 'tambah-edukasi.php', 'edit-edukasi.php'], true) ? ' active' : '' ?>"><i class="bi bi-book me-2"></i>Kelola Edukasi</a>
  </nav>
  <div class="admin-logout">
    <form action="/KenalObat/admin/logout.php" method="post" class="m-0">
      <input type="hidden" name="token_form" value="<?= htmlspecialchars($_SESSION['token_form'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
      <button type="submit" class="nav-link text-danger border-0 bg-transparent">
        <i class="bi bi-box-arrow-right me-2"></i>Keluar
      </button>
    </form>
  </div>
</div>
