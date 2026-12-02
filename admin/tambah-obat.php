<?php
require_once __DIR__ . '/../includes/auth.php';
wajibLoginAdmin();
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
    :root {
      --ko-primary: #14B8A6;
      --ko-navy: #142338;
      --ko-secondary: #64748B;
      --ko-border: #E2E8F0;
      --ko-bg: #F4F8FA;
    }
    body { background: var(--ko-bg); font-family: 'Inter', sans-serif; color: var(--ko-navy); }
    #sidebar { width: 250px; background: white; min-height: 100vh; position: fixed; border-right: 1px solid var(--ko-border); padding: 1.5rem 1rem; }
    .nav-link { color: var(--ko-secondary); font-weight: 500; border-radius: 10px; padding: 0.6rem 1rem; margin-bottom: 0.2rem; }
    .nav-link.active { background: #E7F4F3; color: var(--ko-primary); font-weight: 600; }
    #main-content { margin-left: 250px; padding: 2rem; }
    .card-custom { background: white; border: 1px solid var(--ko-border); border-radius: 12px; padding: 2rem; }
    .btn-teal { background: var(--ko-primary); color: white; }
  </style>
</head>
<body>

<div id="sidebar">
  <div class="d-flex align-items-center mb-4 px-2">
    <img src="/KenalObat/assets/logo.png" width="36" height="36" class="me-2">
    <span class="fw-bold fs-5">Kenal<span style="color: var(--ko-primary);">Obat</span></span>
  </div>
  <nav class="nav flex-column">
    <a href="/KenalObat/admin/dashboard.php" class="nav-link"><i class="bi bi-grid-fill me-2"></i>Dashboard</a>
    <a href="/KenalObat/admin/obat.php" class="nav-link active"><i class="bi bi-capsule me-2"></i>Kelola Obat</a>
    <a href="/KenalObat/admin/kategori.php" class="nav-link"><i class="bi bi-layers me-2"></i>Kelola Kategori</a>
    <a href="/KenalObat/admin/edukasi.php" class="nav-link"><i class="bi bi-book me-2"></i>Kelola Edukasi</a>
  </nav>
</div>

<div id="main-content">
  <div class="mb-4">
    <h2 class="fw-bold fs-3 mb-1">Tambah Obat</h2>
    <p class="text-secondary mb-0">Lengkapi Informasi Obat Dibawah Ini</p>
  </div>

  <div class="card-custom">
    <form>
      <div class="mb-4">
        <label class="form-label small fw-semibold">Foto Produk Obat</label>
        <div class="border rounded-4 p-4 text-center bg-white" style="border: 2px dashed #14B8A6;" id="drop-zone">
          <input type="file" id="image-upload" class="d-none" accept="image/jpeg,image/png,image/webp">
          <div id="upload-placeholder">
            <i class="bi bi-cloud-upload text-teal fs-1"></i>
            <p class="text-secondary mt-2">Klik atau drag & drop file ke sini</p>
            <p class="small text-muted">Format: JPG, PNG, WEBP (Max 5MB)</p>
          </div>
          <div id="preview-container" class="d-none">
            <img id="image-preview" class="img-fluid rounded-3 mb-2" style="max-height: 200px;">
            <p id="file-name" class="small text-dark mb-2"></p>
            <button type="button" class="btn btn-outline-danger btn-sm" id="btn-remove">Hapus</button>
          </div>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label small fw-semibold">Deskripsi Obat</label>
        <textarea class="form-control" rows="3" placeholder="Masukkan deskripsi obat"></textarea>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Manfaat Obat</label>
          <textarea class="form-control" rows="3" placeholder="Masukkan manfaat obat"></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Aturan Pakai</label>
          <textarea class="form-control" rows="3" placeholder="Masukkan aturan pakai obat"></textarea>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Efek Samping Obat</label>
          <textarea class="form-control" rows="3" placeholder="Masukkan efek samping obat"></textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Peringatan Obat</label>
          <textarea class="form-control" rows="3" placeholder="Masukkan peringatan obat"></textarea>
        </div>
      </div>

      <div class="d-flex gap-2">
        <a href="/KenalObat/admin/obat.php" class="btn btn-outline-secondary px-4">Batal</a>
        <button type="submit" class="btn btn-teal px-4">Simpan Obat</button>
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
      dropZone.ondrop = e => { e.preventDefault(); handleFile(e.dataTransfer.files[0]); };

      function handleFile(file) {
        if (!file || file.size > 5 * 1024 * 1024) return alert('File terlalu besar atau invalid');
        fileName.textContent = file.name;
        previewImg.src = URL.createObjectURL(file);
        placeholder.classList.add('d-none');
        previewCont.classList.remove('d-none');
      }
      function clearPreview() {
        fileInput.value = '';
        placeholder.classList.remove('d-none');
        previewCont.classList.add('d-none');
      }
    </script>

  <!-- Data Architecture Scripts -->
  <script src="/KenalObat/assets/js/config/config.js"></script>
  <script src="/KenalObat/data/mockData.js"></script>
  <script src="/KenalObat/assets/js/repositories/dataRepository.js"></script>
  <script src="/KenalObat/assets/js/services/apiService.js"></script>
  <script src="/KenalObat/assets/js/components/uiComponents.js"></script>
  <script src="/KenalObat/assets/js/app.js"></script>
</body>
</html>
