<?php

require_once __DIR__ . '/../includes/admin-crud.php';

$id = !empty($modeEdit) ? idAdmin(INPUT_GET) : 0;
$pesan = '';

$kolom = [
    'nama_obat'            => ['Nama Obat', 150, 0, true],
    'deskripsi_singkat'    => ['Deskripsi Singkat', 500, 2, true],
    'deskripsi_obat'       => ['Deskripsi Obat', 15000, 4, true],
    'zat_aktif'            => ['Zat Aktif', 150, 0, false],
    'manfaat_obat'         => ['Manfaat Obat', 15000, 3, true],
    'aturan_pakai'         => ['Aturan Pakai', 15000, 3, true],
    'efek_samping'         => ['Efek Samping Obat', 15000, 3, true],
    'peringatan_obat'      => ['Peringatan Obat', 15000, 3, true],
    'peringatan_ibu_hamil' => ['Peringatan untuk Ibu Hamil', 15000, 3, false],
];

$kategori = $koneksi->query(
    'SELECT id, nama_kategori FROM kategori_obat ORDER BY nama_kategori'
)->fetch_all(MYSQLI_ASSOC);

$data = array_fill_keys(array_keys($kolom), '');
$data['kategori_id'] = 0;

if ($id) {
    $data = dbAdmin(
                  'SELECT id, kategori_id, nama_obat, deskripsi_singkat, zat_aktif,
                COALESCE(deskripsi_obat, deskripsi_singkat) AS deskripsi_obat,
                manfaat_obat, aturan_pakai, efek_samping, peringatan_obat,
                peringatan_ibu_hamil, gambar_obat,
                foto_blob IS NOT NULL AS ada_foto
          FROM obat WHERE id = ?',
        'i',
        $id
    )->get_result()->fetch_assoc();

    if (!$data) {
        http_response_code(404);
        exit('Obat tidak ditemukan.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekFormAdmin();
    $data['kategori_id'] = idAdmin(INPUT_POST, 'kategori_id');

    foreach ($kolom as $nama => [$label, $maks, $baris, $wajib]) {
        $data[$nama] = teksAdmin($nama);
    }

    try {
        foreach ($kolom as $nama => [$label, $maks, $baris, $wajib]) {
            if (($wajib && $data[$nama] === '') || mb_strlen($data[$nama]) > $maks) {
                throw new InvalidArgumentException("Periksa isian {$label}.");
            }
        }

                $foto = uploadFotoAdmin('gambar_obat');

        $nilai = [
            (int) $data['kategori_id'],
            $data['nama_obat'],
            $data['deskripsi_singkat'],
            $data['deskripsi_obat'],
            $data['zat_aktif'],
            $data['manfaat_obat'],
            $data['aturan_pakai'],
            $data['efek_samping'],
            $data['peringatan_obat'],
            $data['peringatan_ibu_hamil'],
            $foto,
        ];

        $tipe = 'i' . str_repeat('s', 9) . 'b';

        if ($id) {
            dbAdmin(
                'UPDATE obat
                  SET kategori_id = ?, nama_obat = ?, deskripsi_singkat = ?,
                      deskripsi_obat = ?, zat_aktif = ?, manfaat_obat = ?,
                      aturan_pakai = ?, efek_samping = ?, peringatan_obat = ?,
                      peringatan_ibu_hamil = ?, foto_blob = COALESCE(?, foto_blob)
                WHERE id = ?',
                $tipe . 'i',
                ...array_merge($nilai, [$id])
            );
        } else {
    $koneksi->begin_transaction();

    try {
        dbAdmin(
            "INSERT INTO obat
            (kategori_id, nama_obat, deskripsi_singkat, deskripsi_obat,
             zat_aktif, dosis_atau_kekuatan, manfaat_obat, aturan_pakai,
             efek_samping, peringatan_obat, peringatan_ibu_hamil, foto_blob, slug)
            VALUES (?, ?, ?, ?, ?, '', ?, ?, ?, ?, ?, ?, ?)",
            $tipe . 's',
            ...array_merge($nilai, [slugAdmin($data['nama_obat'])])
        );

        catatAktivitasAdmin(
            'obat_baru',
            'Obat baru ditambahkan',
            $data['nama_obat']
        );

        $koneksi->commit();
    } catch (Throwable $error) {
        $koneksi->rollback();
        throw $error;
    }
}
        kembaliAdmin('obat.php');
    } catch (InvalidArgumentException $error) {
        $pesan = $error->getMessage();
    } catch (mysqli_sql_exception $error) {
        $pesan = pesanDatabaseAdmin($error);
    }
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Obat — KenalObat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root { --ko-primary:#14B8A6; --ko-navy:#142338; --ko-secondary:#64748B; --ko-border:#E2E8F0; --ko-bg:#F4F8FA; }
    body { background:var(--ko-bg); font-family:'Inter',sans-serif; color:var(--ko-navy); }
    .nav-link { color:var(--ko-secondary); font-weight:500; border-radius:10px; padding:.6rem 1rem; margin-bottom:.2rem; }
    .nav-link.active { background:#E7F4F3; color:var(--ko-primary); font-weight:600; }
    .card-custom { background:white; border:1px solid var(--ko-border); border-radius:12px; padding:2rem; }
    .btn-teal { background:var(--ko-primary); color:white; }
  </style>
</head>
<body>
<?php require __DIR__ . '/../includes/admin-sidebar.php'; ?>
<div id="main-content">
  <div class="mb-4"><h2 class="fw-bold fs-3 mb-1"><?= $id ? 'Edit Obat' : 'Tambah Obat' ?></h2><p class="text-secondary mb-0">Lengkapi Informasi Obat Dibawah Ini</p></div>
  <div class="card-custom">
    <?php tampilPesanAdmin($pesan); ?>
<form method="post" enctype="multipart/form-data" data-admin-submit>
  <?php tokenAdmin(); ?>

  <div class="row g-3">
    <div class="col-md-6">
      <label for="nama_obat" class="form-label fw-semibold">Nama Obat</label>
      <input id="nama_obat" name="nama_obat" type="text" class="form-control"
             maxlength="150" required value="<?= h($data['nama_obat']) ?>">
    </div>

    <div class="col-md-6">
      <?php pilihanKategoriAdmin($kategori, 'kategori_id', 'Kategori Obat', (int) $data['kategori_id']); ?>
    </div>

    <div class="col-12">
      <label for="gambar_obat" class="form-label fw-semibold">Foto Produk Obat</label>
      <?php fotoSaatIniAdmin($data, 'obat', 'gambar_obat'); ?>
      <input id="gambar_obat" name="gambar_obat" type="file" class="form-control"
             accept="image/jpeg,image/png,image/webp"
             data-admin-file-preview="gambar-obat-preview"
             data-admin-file-name="gambar-obat-name"
             data-admin-file-remove="gambar-obat-remove">
      <div class="mt-2 d-flex align-items-center gap-2">
        <img id="gambar-obat-preview" class="admin-file-preview d-none" alt="Preview foto obat">
        <span id="gambar-obat-name" class="small text-secondary"></span>
        <button type="button" id="gambar-obat-remove" class="btn btn-outline-secondary btn-sm">Batal pilih</button>
      </div>
    </div>

    <?php foreach (array_slice($kolom, 1, null, true) as $nama => [$label, $maks, $baris, $wajib]): ?>
            <div class="<?= in_array($nama, ['deskripsi_singkat', 'deskripsi_obat', 'zat_aktif', 'peringatan_ibu_hamil'], true) ? 'col-12' : 'col-md-6' ?>">
        <label for="<?= h($nama) ?>" class="form-label fw-semibold"><?= h($label) ?></label>
        <?php if ($baris): ?>
          <textarea id="<?= h($nama) ?>" name="<?= h($nama) ?>" class="form-control"
                    rows="<?= $baris ?>" maxlength="<?= $maks ?>"
                    <?= $wajib ? 'required' : '' ?>><?= h($data[$nama]) ?></textarea>
        <?php else: ?>
          <input id="<?= h($nama) ?>" name="<?= h($nama) ?>" type="text"
                 class="form-control" maxlength="<?= $maks ?>"
                 value="<?= h($data[$nama] ?? '')?>" <?= $wajib ? 'required' : '' ?>>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="d-flex gap-2 mt-4">
    <a href="obat.php" class="btn btn-outline-secondary px-4">Batal</a>
    <button type="submit" class="btn btn-teal px-4">
      <?= $id ? 'Simpan Perubahan' : 'Simpan Obat' ?>
    </button>
  </div>
</form>
  </div>
</div>
</body>
</html>
