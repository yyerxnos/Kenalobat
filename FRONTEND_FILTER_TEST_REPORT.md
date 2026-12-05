# Frontend Filter Test Report

Plan: PLAN-FLT-7C2A91
Scope: Frontend halaman Daftar Obat

## Perubahan

- `pages/daftar-obat.php`
  - Menambahkan tombol Filter dengan ikon Bootstrap Sliders dan teks `Filter`.
  - Menambahkan panel kategori tersembunyi dengan pilihan `Semua Kategori`.
  - Tidak mengembalikan dropdown kategori permanen.
- `assets/js/app.js`
  - Mengambil kategori melalui `CategoryService.getAll()`.
  - Merender pilihan memakai `slug` dari sumber kategori aktif.
  - Mempertahankan `q` dan `category` saat URL berubah.
  - Menampilkan kategori aktif setelah reload.
  - Menjaga satu kali inisialisasi katalog memakai `data-catalog-initialized`.
  - Menambahkan akses keyboard Escape dan atribut ARIA.
- `assets/css/style.css`
  - Menata tombol, panel, status aktif, focus state, dan layout mobile.
  - Tidak mengubah desain kartu, header, atau hero.

## Verifikasi

- PASS — `node --check assets/js/app.js`
- PASS — `node --check assets/js/script.js`
- PASS — `git diff --check`
- PASS — kategori diambil melalui `CategoryService.getAll()`, bukan daftar kategori baru.
- PASS — opsi kategori memakai field `slug`.
- PASS — `Semua Kategori` menghapus `category` dan mempertahankan `q`.
- PASS — pemilihan kategori mempertahankan query pencarian melalui `URLSearchParams`.
- PASS — guard mencegah inisialisasi katalog ganda.
- PASS — tombol memiliki `aria-label`, `aria-expanded`, dan `aria-controls`.
- PASS — CSS mobile membatasi lebar panel agar tidak melewati viewport.
- NOT VERIFIED — browser runtime, console browser, klik aktual, reload aktual, dan visual desktop/mobile.
- NOT VERIFIED — PHP lint; PHP CLI/XAMPP executable tidak tersedia pada environment.
- BLOCKED — integrasi Backend/API produksi; konfigurasi proyek masih `USE_MOCK: true` dan kontrak Backend belum tersedia.

## Batasan Tidak Berubah

Tidak mengubah Database, SQL, koneksi, CRUD, autentikasi, session, API, atau `USE_MOCK`.
