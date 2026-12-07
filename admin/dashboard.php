<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/admin-crud.php';

if (($_GET['data'] ?? '') === 'live') {
    session_write_close();
    header('Content-Type: application/json; charset=utf-8');

    $tanggal = $koneksi->query('SELECT CURRENT_DATE() AS hari_ini')
        ->fetch_assoc()['hari_ini'];

    // Tujuh hari kalender termasuk hari ini.
    $hariIni = new DateTimeImmutable($tanggal);
    $awal = $hariIni->modify('-6 days');
    $akhir = $hariIni->modify('+1 day');

    $hasil = dbAdmin(
        'SELECT DATE(created_at) AS tanggal, COUNT(*) AS jumlah
         FROM obat
         WHERE created_at >= ? AND created_at < ?
         GROUP BY DATE(created_at)',
        'ss', $awal->format('Y-m-d'), $akhir->format('Y-m-d')
    )->get_result();

    $jumlahPerTanggal = [];
    while ($baris = $hasil->fetch_assoc()) {
        $jumlahPerTanggal[$baris['tanggal']] = (int) $baris['jumlah'];
    }

$namaHari = [
    1 => 'Senin',
    2 => 'Selasa',
    3 => 'Rabu',
    4 => 'Kamis',
    5 => 'Jumat',
    6 => 'Sabtu',
];

$label = [];
$jumlah = [];

for ($hari = $awal; $hari < $akhir; $hari = $hari->modify('+1 day')) {
    $nomorHari = (int) $hari->format('N');

    if ($nomorHari === 7) {
        continue;
    }

    $label[] = $namaHari[$nomorHari];
    $jumlah[] = $jumlahPerTanggal[$hari->format('Y-m-d')] ?? 0;
}

    $aktivitas = $koneksi->query(
        "SELECT tipe, judul, deskripsi, UNIX_TIMESTAMP(created_at) AS waktu
         FROM aktivitas_admin
         WHERE tipe IN ('obat_baru', 'kategori_baru', 'artikel_baru')
         ORDER BY created_at DESC, id DESC
         LIMIT 5"
    )->fetch_all(MYSQLI_ASSOC);

    $waktuServer = $koneksi->query('SELECT UNIX_TIMESTAMP() AS sekarang')
        ->fetch_assoc()['sekarang'];

    echo json_encode(compact('label', 'jumlah', 'aktivitas', 'waktuServer'));
    exit;
}

$total = $koneksi->query(
    'SELECT (SELECT COUNT(*) FROM obat) AS obat,
            (SELECT COUNT(*) FROM kategori_obat) AS kategori,
            (SELECT COUNT(*) FROM artikel_edukasi) AS artikel'
)->fetch_assoc();
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin — KenalObat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


  <style>
    :root {
      --ko-primary: #14B8A6;
      --ko-deep-teal: #0F9E9A;
      --ko-navy: #142338;
      --ko-secondary: #64748B;
      --ko-border: #E2E8F0;
      --ko-bg: #F4F8FA;
    }
    body { background: var(--ko-bg); font-family: 'Inter', sans-serif; color: var(--ko-navy); }
    .nav-link { color: var(--ko-secondary); font-weight: 500; border-radius: 10px; padding: 0.6rem 1rem; margin-bottom: 0.2rem; }
    .nav-link:hover { background: #f8fafc; color: var(--ko-navy); }
    .nav-link.active { background: #E7F4F3; color: var(--ko-primary); font-weight: 600; }
    .stat-card { background: white; border: 1px solid var(--ko-border); border-radius: 12px; padding: 1.25rem; }
    .stat-icon { width: 42px; height: 42px; background: #E7F4F3; color: var(--ko-primary); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    .card-custom { background: white; border: 1px solid var(--ko-border); border-radius: 12px; padding: 1.5rem; }
  </style>
</head>
<body>

<?php require __DIR__ . '/../includes/admin-sidebar.php'; ?>

<div id="main-content">
  <!-- Page Heading -->
  <div class="mb-4">
    <h2 class="fw-bold fs-3 mb-1">Dashboard Admin</h2>
    <p class="text-secondary mb-0">Selamat datang! Kelola informasi obat dan kategori melalui dashboard KenalObat.</p>
  </div>

  <!-- Stats Grid -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="stat-card d-flex justify-content-between align-items-center">
        <div>
          <div class="text-secondary small fw-medium">Total Obat</div>
          <div class="fs-2 fw-bold my-1"><?= (int) $total['obat'] ?></div>
          <div class="text-secondary small">Obat Terdaftar</div>
        </div>
        <div class="stat-icon"><i class="bi bi-capsule"></i></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card d-flex justify-content-between align-items-center">
        <div>
          <div class="text-secondary small fw-medium">Total Kategori</div>
          <div class="fs-2 fw-bold my-1"><?= (int) $total['kategori'] ?></div>
          <div class="text-secondary small">Kategori tersedia</div>
        </div>
        <div class="stat-icon"><i class="bi bi-layers"></i></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card d-flex justify-content-between align-items-center">
        <div>
          <div class="text-secondary small fw-medium">Total Edukasi</div>
          <div class="fs-2 fw-bold my-1"><?= (int) $total['artikel'] ?></div>
          <div class="text-secondary small">Artikel edukasi</div>
        </div>
        <div class="stat-icon"><i class="bi bi-book"></i></div>
      </div>
    </div>
  </div>

  <!-- Chart & Activity Row -->
<div class="row g-4 mb-4">
  <div class="col-md-7">
    <div class="card-custom h-100">
      <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h5 class="fw-bold mb-0 fs-6">Grafik Data Obat</h5>
        <span class="small text-secondary bg-light rounded px-2 py-1">
          7 Hari Terakhir
        </span>
      </div>

      <div class="position-relative" style="height: 200px;">
        <canvas id="grafik-obat" role="img"
                aria-label="Jumlah obat baru per hari kerja"></canvas>
      </div>
    </div>
  </div>

  <div class="col-md-5">
    <div class="card-custom h-100">
      <h5 class="fw-bold mb-3 fs-6">Aktivitas Terbaru</h5>

      <p id="status-aktivitas" class="small text-secondary" role="status">
        Memuat aktivitas…
      </p>

      <ul id="daftar-aktivitas" class="list-unstyled mb-0"
    style="max-height: 200px; overflow-y: auto; padding-right: 8px;"
    tabindex="0" aria-label="Daftar aktivitas terbaru">
</ul>

      <template id="template-aktivitas">
        <li class="d-flex gap-3 mb-3">
          <span class="stat-icon flex-shrink-0"><i aria-hidden="true"></i></span>
          <div class="small text-break">
            <div class="fw-semibold"></div>
            <div class="text-secondary"></div>
            <time class="text-secondary"></time>
          </div>
        </li>
      </template>
    </div>
  </div>
</div>

  <!-- Quick Access Row -->
  <h5 class="fw-bold mb-3 fs-6">Akses Cepat</h5>
  <div class="row g-3">
    <div class="col-md-4">
      <div class="card-custom">
        <h6 class="fw-bold">Kelola Obat</h6>
        <p class="text-secondary small mb-3">Tambah, edit, dan hapus informasi obat yang tersedia di KenalObat.</p>
        <a href="<?= kenalobat_url() ?>admin/obat.php" class="text-decoration-none fw-semibold small" style="color: var(--ko-primary);">Buka Halaman &rarr;</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-custom">
        <h6 class="fw-bold">Kelola Kategori</h6>
        <p class="text-secondary small mb-3">Tambah, edit, dan hapus kategori obat yang tersedia di KenalObat.</p>
        <a href="<?= kenalobat_url() ?>admin/kategori.php" class="text-decoration-none fw-semibold small" style="color: var(--ko-primary);">Buka Halaman &rarr;</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-custom">
        <h6 class="fw-bold">Kelola Edukasi</h6>
        <p class="text-secondary small mb-3">Tambah, edit, dan hapus artikel edukasi yang tersedia di KenalObat.</p>
        <a href="<?= kenalobat_url() ?>admin/edukasi.php" class="text-decoration-none fw-semibold small" style="color: var(--ko-primary);">Buka Halaman &rarr;</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Data Architecture Scripts -->
  <script src="<?= kenalobat_url() ?>assets/js/config/config.js"></script>
  <script src="<?= kenalobat_url() ?>data/mockData.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/repositories/dataRepository.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/services/apiService.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/components/uiComponents.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/app.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"></script>

<script>
(() => {
    const kanvas = document.getElementById('grafik-obat');
    const daftar = document.getElementById('daftar-aktivitas');
    const status = document.getElementById('status-aktivitas');
    const template = document.getElementById('template-aktivitas');

    const ikon = {
        obat_baru: 'bi-capsule',
        kategori_baru: 'bi-layers',
        artikel_baru: 'bi-file-earmark-text',
    };

    let waktuServer = 0;
    let sinkronTerakhir = 0;

    const grafik = typeof Chart === 'undefined' ? null : new Chart(kanvas, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Obat ditambahkan',
                data: [],
                borderColor: '#14B8A6',
                backgroundColor: '#14B8A6',
                pointRadius: 4,
                tension: 0.25,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { grid: { display: false } },
            },
        },
    });

    function teksWaktu(detik) {
        if (detik < 60) return 'Baru saja';
        if (detik < 3600) return Math.floor(detik / 60) + ' menit yang lalu';
        if (detik < 86400) return Math.floor(detik / 3600) + ' jam yang lalu';
        return Math.floor(detik / 86400) + ' hari yang lalu';
    }

    function perbaruiWaktu() {
        const sekarang = waktuServer + (performance.now() - sinkronTerakhir) / 1000;

        daftar.querySelectorAll('time').forEach(waktu => {
            const teks = teksWaktu(sekarang - Number(waktu.dataset.waktu));
            if (waktu.textContent !== teks) waktu.textContent = teks;
        });
    }

    async function muatDashboard() {
        try {
            const respons = await fetch('dashboard.php?data=live', { cache: 'no-store' });

            if (!respons.ok || respons.redirected) {
                throw new Error('Dashboard gagal dimuat');
            }

            const data = await respons.json();
            waktuServer = Number(data.waktuServer);
            sinkronTerakhir = performance.now();

            daftar.replaceChildren(...data.aktivitas.map(aktivitas => {
                const item = template.content.cloneNode(true);

                item.querySelector('i').className = 'bi ' + ikon[aktivitas.tipe];
                item.querySelector('.fw-semibold').textContent = aktivitas.judul;
                item.querySelector('div.text-secondary').textContent = aktivitas.deskripsi;

                const waktu = item.querySelector('time');
                waktu.dataset.waktu = aktivitas.waktu;
                waktu.dateTime = new Date(Number(aktivitas.waktu) * 1000).toISOString();

                return item;
            }));

            status.textContent = data.aktivitas.length ? '' : 'Belum ada aktivitas baru.';
            perbaruiWaktu();

            if (grafik) {
                grafik.data.labels = data.label;
                grafik.data.datasets[0].data = data.jumlah;
                grafik.update('none');
            }
        } catch (error) {
            status.textContent = 'Data gagal dimuat. Mencoba lagi…';
        } finally {
            setTimeout(muatDashboard, 5000);
        }
    }

    muatDashboard();
    setInterval(perbaruiWaktu, 1000);
})();
</script>
</body>
</html>
