<?php
require_once __DIR__ . '/../includes/auth.php';
wajibLoginAdmin();
$obatId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 1;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Obat — KenalObat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root { --ko-primary:#14B8A6; --ko-navy:#142338; --ko-secondary:#64748B; --ko-border:#E2E8F0; --ko-bg:#F4F8FA; }
    body { background:var(--ko-bg); font-family:'Inter',sans-serif; color:var(--ko-navy); }
    #sidebar { width:250px; background:white; min-height:100vh; position:fixed; border-right:1px solid var(--ko-border); padding:1.5rem 1rem; }
    .nav-link { color:var(--ko-secondary); font-weight:500; border-radius:10px; padding:.6rem 1rem; margin-bottom:.2rem; }
    .nav-link.active { background:#E7F4F3; color:var(--ko-primary); font-weight:600; }
    #main-content { margin-left:250px; padding:2rem; }
    .card-custom { background:white; border:1px solid var(--ko-border); border-radius:12px; padding:2rem; }
    .btn-teal { background:var(--ko-primary); color:white; }
    @media (max-width:767.98px) { #sidebar { width:100%; min-height:auto; position:relative; border-right:0; border-bottom:1px solid var(--ko-border); } #main-content { margin-left:0; padding:1rem; } }
  </style>
</head>
<body>
<?php require __DIR__ . '/../includes/admin-sidebar.php'; ?>
<div id="main-content">
  <div class="mb-4"><h2 class="fw-bold fs-3 mb-1">Edit Obat</h2><p class="text-secondary mb-0">Perbarui Informasi Obat Dibawah Ini</p></div>
  <div class="card-custom">
    <form id="obat-form" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= (int) $obatId ?>">
      <div class="row g-3">
        <div class="col-md-6"><label for="nama-obat" class="form-label small fw-semibold">Nama Obat</label><input id="nama-obat" name="nama_obat" type="text" class="form-control" placeholder="Masukkan nama obat." required></div>
        <div class="col-md-6"><label for="kategori-obat" class="form-label small fw-semibold">Kategori Obat</label><select id="kategori-obat" name="kategori_id" class="form-select" required><option value="">Pilih kategori obat.</option></select></div>
        <div class="col-12"><label for="image-upload" class="form-label small fw-semibold">Foto Produk Obat</label><input id="image-upload" name="gambar_obat" type="file" class="form-control" accept="image/jpeg,image/png,image/webp"></div>
        <div class="col-12"><label for="deskripsi-obat" class="form-label small fw-semibold">Deskripsi Obat</label><textarea id="deskripsi-obat" name="deskripsi_singkat" class="form-control" rows="3" placeholder="Masukkan deskripsi obat"></textarea></div>
        <div class="col-md-6"><label for="manfaat-obat" class="form-label small fw-semibold">Manfaat Obat</label><textarea id="manfaat-obat" name="manfaat_obat" class="form-control" rows="3" placeholder="Masukkan manfaat obat"></textarea></div>
        <div class="col-md-6"><label for="aturan-pakai" class="form-label small fw-semibold">Aturan Pakai</label><textarea id="aturan-pakai" name="aturan_pakai" class="form-control" rows="3" placeholder="Masukkan aturan pakai obat"></textarea></div>
        <div class="col-md-6"><label for="efek-samping" class="form-label small fw-semibold">Efek Samping Obat</label><textarea id="efek-samping" name="efek_samping" class="form-control" rows="3" placeholder="Masukkan efek samping obat"></textarea></div>
        <div class="col-md-6"><label for="peringatan-obat" class="form-label small fw-semibold">Peringatan Obat</label><textarea id="peringatan-obat" name="peringatan_obat" class="form-control" rows="3" placeholder="Masukkan peringatan obat"></textarea></div>
        <div class="col-12"><label for="peringatan-ibu-hamil" class="form-label small fw-semibold">Peringatan untuk Ibu Hamil</label><textarea id="peringatan-ibu-hamil" name="peringatan_ibu_hamil" class="form-control" rows="3" placeholder="Masukkan informasi atau peringatan penggunaan obat bagi ibu hamil."></textarea></div>
      </div>
      <div class="d-flex gap-2 mt-4"><a href="/KenalObat/admin/obat.php" class="btn btn-outline-secondary px-4">Batal</a><button type="submit" class="btn btn-teal px-4">Simpan Perubahan</button></div>
    </form>
  </div>
</div>
<script src="/KenalObat/data/mockData.js"></script>
<script>
  const medicineId = <?= (int) $obatId ?>;
  const medicines = typeof MOCK_MEDICINES !== 'undefined' ? MOCK_MEDICINES : [];
  const categories = typeof MOCK_CATEGORIES !== 'undefined' ? MOCK_CATEGORIES : [];
  const medicine = medicines.find(item => Number(item.id) === medicineId);
  const categorySelect = document.getElementById('kategori-obat');
  categories.forEach(category => categorySelect.add(new Option(category.nama_kategori, category.id)));
  if (medicine) {
    document.getElementById('nama-obat').value = medicine.nama_obat || '';
    categorySelect.value = medicine.kategori_id || '';
    document.getElementById('deskripsi-obat').value = medicine.deskripsi_singkat || '';
    document.getElementById('manfaat-obat').value = medicine.manfaat_obat || '';
    document.getElementById('aturan-pakai').value = medicine.aturan_pakai || '';
    document.getElementById('efek-samping').value = medicine.efek_samping || '';
    document.getElementById('peringatan-obat').value = medicine.peringatan_obat || '';
    document.getElementById('peringatan-ibu-hamil').value = medicine.peringatan_ibu_hamil || '';
  }
</script>
</body>
</html>
