<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/admin-crud.php';

$id = !empty($modeEdit) ? idAdmin(INPUT_GET) : 0;
$pesan = '';

$kategori = $koneksi->query(
    'SELECT id, nama_kategori FROM kategori_artikel ORDER BY nama_kategori'
)->fetch_all(MYSQLI_ASSOC);

$data = [
    'kategori_artikel_id' => 0,
    'judul_artikel' => '',
    'deskripsi_singkat' => '',
    'isi_artikel' => '',
    'sumber_informasi' => '',
];

if ($id) {
    $data = dbAdmin(
        'SELECT id, kategori_artikel_id, judul_artikel, deskripsi_singkat,
                isi_artikel, sumber_informasi, gambar_thumbnail,
                foto_blob IS NOT NULL AS ada_foto
         FROM artikel_edukasi WHERE id = ?',
        'i', $id
    )->get_result()->fetch_assoc();

    if (!$data) {
        http_response_code(404);
        exit('Artikel tidak ditemukan.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekFormAdmin();
    $data['kategori_artikel_id'] = idAdmin(INPUT_POST, 'kategori_artikel_id');
    $data['judul_artikel'] = teksAdmin('judul_artikel');
    $data['deskripsi_singkat'] = teksAdmin('deskripsi_singkat');
    $data['isi_artikel'] = teksAdmin('isi_artikel');
    $data['sumber_informasi'] = teksAdmin('sumber_informasi');

    try {
        if ($data['judul_artikel'] === '' || mb_strlen($data['judul_artikel']) > 200
            || $data['deskripsi_singkat'] === '' || mb_strlen($data['deskripsi_singkat']) > 500
            || $data['isi_artikel'] === '' || mb_strlen($data['sumber_informasi']) > 15000) {
            throw new InvalidArgumentException('Periksa judul, ringkasan, isi, dan sumber artikel.');
        }

        $foto = uploadFotoAdmin('gambar_thumbnail');
        $nilai = [
            $data['kategori_artikel_id'],
            $data['judul_artikel'],
            $data['deskripsi_singkat'],
            $data['isi_artikel'],
            $data['sumber_informasi'],
            $foto,
        ];

        if ($id) {
            dbAdmin(
                'UPDATE artikel_edukasi
                 SET kategori_artikel_id = ?, judul_artikel = ?, deskripsi_singkat = ?,
                     isi_artikel = ?, sumber_informasi = ?, foto_blob = COALESCE(?, foto_blob)
                 WHERE id = ?',
                'issssbi', ...array_merge($nilai, [$id])
            );
       } else {
    $koneksi->begin_transaction();

    try {
        dbAdmin(
            "INSERT INTO artikel_edukasi
            (kategori_artikel_id, judul_artikel, deskripsi_singkat, isi_artikel,
             sumber_informasi, foto_blob, slug, tanggal_publikasi,
             published_at, status_publikasi)
            VALUES (?, ?, ?, ?, ?, ?, ?, CURRENT_DATE(), NOW(), 'published')",
            'issssbs', ...array_merge($nilai, [slugAdmin($data['judul_artikel'])])
        );

        catatAktivitasAdmin(
            'artikel_baru',
            'Artikel edukasi ditambahkan',
            $data['judul_artikel']
        );

        $koneksi->commit();
    } catch (Throwable $error) {
        $koneksi->rollback();
        throw $error;
    }
}

        kembaliAdmin('edukasi.php');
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
  <title>Tambah Edukasi — KenalObat</title>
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
    .nav-link { color: var(--ko-secondary); font-weight: 500; border-radius: 10px; padding: 0.6rem 1rem; margin-bottom: 0.2rem; }
    .nav-link.active { background: #E7F4F3; color: var(--ko-primary); font-weight: 600; }
    .card-custom { background: white; border: 1px solid var(--ko-border); border-radius: 12px; padding: 2rem; }
    .btn-teal { background: var(--ko-primary); color: white; }
  </style>
</head>
<body>

<?php require __DIR__ . '/../includes/admin-sidebar.php'; ?>

<div id="main-content">
  <div class="mb-4">
    <h2 class="fw-bold fs-3 mb-1"><?= $id ? 'Edit Edukasi' : 'Tambah Edukasi' ?></h2>
    <p class="text-secondary mb-0">Lengkapi artikel edukasi di bawah ini</p>
  </div>

  <div class="card-custom">
    <?php tampilPesanAdmin($pesan); ?>
  <form method="post" enctype="multipart/form-data" data-admin-submit>
      <?php tokenAdmin(); ?>
      <div class="mb-4">
        <label class="form-label small fw-semibold">Thumbnail Artikel</label>

        <?php fotoSaatIniAdmin($data, 'edukasi', 'gambar_thumbnail'); ?>

        <div class="border rounded-4 p-4 text-center bg-white" style="border: 2px dashed #14B8A6;" id="drop-zone">
          <input type="file" id="image-upload" name="gambar_thumbnail" class="d-none" accept="image/jpeg,image/png,image/webp">
          <div id="upload-placeholder">
            <i class="bi bi-cloud-upload text-teal fs-1"></i>
            <p class="text-secondary mt-2">Klik atau drag & drop file ke sini</p>
            <p class="small text-muted">Rasio 16:9, Format: JPG, PNG, WEBP (Max 5MB)</p>
          </div>
          <div id="preview-container" class="d-none">
            <img id="image-preview" class="img-fluid rounded-3 mb-2" style="max-height: 200px;">
            <p id="file-name" class="small text-dark mb-2"></p>
            <button type="button" class="btn btn-outline-danger btn-sm" id="btn-remove">Hapus</button>
          </div>
        </div>
      </div>
      <div class="mb-3">
  <label for="judul_artikel" class="form-label fw-semibold">Judul Artikel</label>
  <input id="judul_artikel" name="judul_artikel" type="text" class="form-control"
         maxlength="200" required value="<?= h($data['judul_artikel']) ?>">
</div>

<div class="mb-3">
  <?php pilihanKategoriAdmin(
      $kategori, 'kategori_artikel_id', 'Kategori Artikel', (int) $data['kategori_artikel_id']
  ); ?>
</div>

<div class="mb-3">
  <label for="deskripsi_singkat" class="form-label fw-semibold">Ringkasan Artikel</label>
  <textarea id="deskripsi_singkat" name="deskripsi_singkat" class="form-control"
            rows="2" maxlength="500" required><?= h($data['deskripsi_singkat']) ?></textarea>
</div>

<div class="mb-3">
  <label for="isi_artikel" class="form-label fw-semibold">Isi Artikel</label>
  <textarea id="isi_artikel" name="isi_artikel" class="form-control"
            rows="8" required><?= h($data['isi_artikel']) ?></textarea>
</div>

<div class="mb-3">
  <label for="sumber_informasi" class="form-label fw-semibold">Sumber Artikel</label>
  <textarea id="sumber_informasi" name="sumber_informasi" class="form-control"
            rows="3" maxlength="15000"
            placeholder="Tulis judul, penulis, atau URL sumber. Satu sumber per baris."><?= h($data['sumber_informasi']) ?></textarea>
</div>
      <div class="d-flex gap-2">
        <a href="<?= kenalobat_url() ?>admin/edukasi.php" class="btn btn-outline-secondary px-4">Batal</a>
        <button type="submit" class="btn btn-teal px-4"><?= $id ? 'Simpan Perubahan' : 'Terbitkan Artikel' ?></button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const dropZone = document.getElementById('drop-zone');
      const fileInput = document.getElementById('image-upload');
      const placeholder = document.getElementById('upload-placeholder');
      const previewCont = document.getElementById('preview-container');
      const previewImg = document.getElementById('image-preview');
      const fileName = document.getElementById('file-name');
      const btnRemove = document.getElementById('btn-remove');

      dropZone.addEventListener('click', () => fileInput.click());
      fileInput.addEventListener('change', e => handleFile(e.target.files[0]));
      btnRemove.addEventListener('click', e => { e.stopPropagation(); clearPreview(); });
      
      dropZone.ondragover = e => { e.preventDefault(); dropZone.style.background = '#F7FAF8'; };
      dropZone.ondragleave = () => dropZone.style.background = 'white';
      dropZone.ondrop = (event) => {
  event.preventDefault();
      dropZone.style.background = 'white';

      const file = event.dataTransfer.files[0];
      if (!file) return;

      if (file.size > 5 * 1024 * 1024) {
        alert('Ukuran maksimal thumbnail 5 MB.');
        return;
      }

      const pilihan = new DataTransfer();
      pilihan.items.add(file);
      fileInput.files = pilihan.files;
      handleFile(file);
      };

      function handleFile(file) {
        if (!file || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) return alert('Pilih foto JPG, PNG, atau WEBP maksimal 5 MB.');
        if (previewImg.dataset.objectUrl) URL.revokeObjectURL(previewImg.dataset.objectUrl);
        previewImg.dataset.objectUrl = URL.createObjectURL(file);
        fileName.textContent = file.name;
        previewImg.src = previewImg.dataset.objectUrl;
        placeholder.classList.add('d-none');
        previewCont.classList.remove('d-none');
      }
      function clearPreview() {
        if (previewImg.dataset.objectUrl) URL.revokeObjectURL(previewImg.dataset.objectUrl);
        delete previewImg.dataset.objectUrl;
        previewImg.removeAttribute('src');
        fileInput.value = '';
        fileName.textContent = '';
        placeholder.classList.remove('d-none');
        previewCont.classList.add('d-none');
      }
      window.addEventListener('pagehide', () => {
        if (previewImg.dataset.objectUrl) URL.revokeObjectURL(previewImg.dataset.objectUrl);
        delete previewImg.dataset.objectUrl;
      });
    </script>
</body>
</html>
