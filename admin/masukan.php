<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/admin-crud.php';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="<?= h($_SESSION['token_form']) ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masukan Pengunjung — KenalObat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --ko-primary: #14B8A6;
      --ko-navy: #142338;
      --ko-secondary: #64748B;
      --ko-border: #E2E8F0;
      --ko-bg: #F4F8FA;
    }
    body { background: var(--ko-bg); font-family: 'Inter', sans-serif; color: var(--ko-navy); }
    .table-container { background: white; border: 1px solid var(--ko-border); border-radius: 12px; overflow: hidden; }
    .table thead { background: #E7F4F3; }
    .table th { padding: 1rem; border: none; font-weight: 600; }
    .table td { padding: 1rem; vertical-align: middle; border-bottom: 1px solid var(--ko-border); }
    .stat-card { background: white; border: 1px solid var(--ko-border); border-radius: 12px; padding: 1.5rem; height: 100%; }
    .stat-label { font-size: 0.875rem; color: var(--ko-secondary); font-weight: 500; }
    .stat-value { font-size: 1.5rem; font-weight: 700; color: var(--ko-navy); }
    .badge-status { font-weight: 500; padding: 0.35rem 0.65rem; border-radius: 6px; font-size: 0.75rem; }
    .status-baru { background: #E0F2FE; color: #0369A1; }
    .status-dibaca { background: #F1F5F9; color: #475569; }
    .status-ditindaklanjuti { background: #FEF3C7; color: #B45309; }
    .status-selesai { background: #DCFCE7; color: #15803D; }
    .status-diarsipkan { background: #FEE2E2; color: #B91C1C; }
    .blocked-badge { background: #FFEDD5; color: #9A3412; font-weight: 600; font-size: 0.7rem; padding: 2px 8px; border-radius: 4px; border: 1px solid #FED7AA; }
  </style>
</head>
<body>

<?php require __DIR__ . '/../includes/admin-sidebar.php'; ?>

<div id="main-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold fs-3 mb-1">Masukan Pengunjung</h2>
      <p class="text-secondary mb-0">Kelola kritik, saran, dan pengalaman dari pengunjung KenalObat.</p>
    </div>
    <div class="blocked-badge"><i class="bi bi-exclamation-triangle-fill me-1"></i>BLOCKED: BACKEND DEPENDENCY</div>
  </div>

  <!-- Summary Cards -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-label">Total Masukan</div>
        <div class="stat-value" id="stat-total">-</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-label">Belum Dibaca</div>
        <div class="stat-value" id="stat-baru">-</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-label">Ditindaklanjuti</div>
        <div class="stat-value" id="stat-proses">-</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-label">Selesai</div>
        <div class="stat-value" id="stat-selesai">-</div>
      </div>
    </div>
  </div>

  <div class="table-container p-3 mb-4">
    <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
      <div class="d-flex gap-2">
        <select class="form-select form-select-sm w-auto" id="filter-jenis">
          <option value="">Semua Jenis</option>
          <option value="Kritik">Kritik</option>
          <option value="Saran">Saran</option>
          <option value="Pengalaman">Pengalaman</option>
        </select>
        <select class="form-select form-select-sm w-auto" id="filter-status">
          <option value="">Semua Status</option>
          <option value="Baru">Baru</option>
          <option value="Dibaca">Dibaca</option>
          <option value="Ditindaklanjuti">Ditindaklanjuti</option>
          <option value="Selesai">Selesai</option>
          <option value="Diarsipkan">Diarsipkan</option>
        </select>
      </div>
      <div class="search-box">
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
          <input type="text" class="form-control border-start-0" id="search-input" placeholder="Cari nama atau pesan...">
        </div>
      </div>
    </div>

    <div class="admin-table-scroll">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pengirim</th>
            <th>Jenis</th>
            <th>Ringkasan Pesan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="inbox-table-body">
          <tr>
            <td colspan="7" class="text-center py-5 text-secondary">
              <div class="spinner-border spinner-border-sm text-teal mb-2" role="status"></div>
              <p class="mb-0 small">Memuat data masukan...</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="text-secondary small" id="pagination-info">Menampilkan - masukan</div>
      <nav aria-label="Navigasi inbox" id="pagination-nav">
        <!-- Pagination injected by JS -->
      </nav>
    </div>
  </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
      <div class="modal-header border-bottom-0 pt-4 px-4">
        <h5 class="fw-bold mb-0">Detail Masukan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4" id="detail-body">
        <!-- Detail injected by JS -->
      </div>
      <div class="modal-footer border-top-0 pb-4 px-4 gap-2" id="detail-footer">
        <!-- Buttons injected by JS -->
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= kenalobat_url() ?>assets/js/config/config.js"></script>
<script src="<?= kenalobat_url() ?>assets/js/repositories/dataRepository.js"></script>
<script src="<?= kenalobat_url() ?>assets/js/services/apiService.js"></script>
<script src="<?= kenalobat_url() ?>assets/js/admin-masukan.js"></script>
</body>
</html>
