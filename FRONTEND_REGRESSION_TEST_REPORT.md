# Frontend Regression Test Report

Plan: PLAN-9B42E7
Persetujuan: APPROVE PLAN PLAN-FRT-8D31C2
Scope: pemeriksaan frontend saja
Tanggal pemeriksaan: 2026-12-04

## Ringkasan

Pemeriksaan statis dan validasi syntax selesai. Uji browser, visual, PHP runtime, dan integrasi Backend belum tersedia. Integrasi produksi tidak diklaim berhasil karena `CONFIG.USE_MOCK` masih `true` dan kontrak Backend/API belum tersedia.

Ditemukan 1 masalah fungsional utama: `script.js` tetap menjalankan `initDetail()` pada halaman Detail Obat ketika `AppController` juga menjalankan `initDetail()`. Kondisi ini berisiko menggandakan atau menimpa hasil renderer. `script.js` juga hanya membaca parameter `medicine`, sedangkan controller utama membaca `id` atau `medicine`.

## PASS

### 1. Struktur Beranda tidak lagi memakai data obat/kategori hardcoded

Status: PASS

Bukti:

- `index.php` memiliki container `#categoryGrid`.
- `index.php` memiliki container `#featuredMedicineGrid`.
- Pencarian hardcoded `paracetamol|Amoxicillin|Ibuprofen|Analgesik|Antibiotik` pada `index.php` menghasilkan 0 temuan.

Catatan: kesesuaian visual dengan desain sebelumnya belum dapat dibuktikan tanpa browser.

### 2. Alur kategori dinamis tersedia

Status: PASS

Bukti kode:

- `AppController.initHome()` memanggil `CategoryService.getAll()`.
- Data kategori dirender melalui `UIComponents.renderCategoryCard()`.
- Link kategori mempertahankan format `?category=slug`.
- Loading, empty, dan error state tersedia pada controller.

Runtime browser belum diuji.

### 3. Obat Populer memakai flag featured dari sumber aktif

Status: PASS untuk alur kode mock/sumber aktif

Bukti kode:

- `AppController.initHome()` memanggil service obat dengan filter `featured: true`.
- `MedicineService.getAll(params)` menerapkan filter `is_featured` ketika sumber mock aktif.
- `data/mockData.js` memiliki field `is_featured`.

Status integrasi produksi: BLOCKED. `CONFIG.USE_MOCK` masih `true`; kontrak Backend/API belum tersedia.

### 4. Empty state tersedia pada renderer utama

Status: PASS untuk keberadaan alur kode

Bukti kode:

- Beranda memakai `UIComponents.renderEmptyState()` ketika kategori kosong.
- Beranda memakai `UIComponents.renderEmptyState()` ketika obat featured kosong.
- Daftar Obat merender empty state ketika hasil pencarian/filter kosong.
- Error state terpisah dari empty state.

Uji dengan mock data benar-benar kosong belum dijalankan melalui browser.

### 5. Daftar Obat mempertahankan pencarian dan filter kategori

Status: PASS untuk alur kode

Bukti kode:

- `AppController.initCatalog()` membaca `URLSearchParams`.
- Parameter `category` dipakai saat memanggil `MedicineService.getAll({ search, category })`.
- Parameter `q` mengisi input pencarian.
- Pagination dan empty state tetap memiliki alur render.

Runtime interaksi browser belum diuji.

### 6. Detail Obat controller utama membaca ID

Status: PASS untuk alur kode controller utama

Bukti kode:

- `AppController.initDetail()` membaca `id` terlebih dahulu.
- Kompatibilitas parameter `medicine` tetap tersedia.
- `MedicineService.getById(identifier)` digunakan untuk mengambil data.
- Link kartu obat mengarah ke `/KenalObat/pages/detail-obat.php?id=...`.

Runtime browser belum diuji.

### 7. JavaScript syntax dan whitespace valid

Status: PASS

Perintah yang dijalankan:

`git diff --check && node --check assets/js/app.js && node --check assets/js/script.js && node --check assets/js/components/uiComponents.js && node --check assets/js/services/apiService.js && node --check assets/js/repositories/dataRepository.js && node --check data/mockData.js`

Hasil: exit code 0, tanpa error.

### 8. Frontend JavaScript tidak berisi query MySQL langsung

Status: PASS untuk scope yang diperiksa

Pencarian pola `query|mysqli|PDO|koneksi|INSERT|UPDATE|DELETE` pada JavaScript frontend tidak menemukan query database frontend.

## FAIL

### 1. Renderer Detail Obat legacy tetap berjalan bersama AppController

Status: FAIL

Bukti:

- `assets/js/app.js` mendaftarkan `AppController.initDetail()` melalui `AppController.init()`.
- `assets/js/script.js` mendaftarkan `initDetail()` pada `DOMContentLoaded` tanpa guard `window.AppController`.
- Guard `if(window.AppController)return;` hanya ada pada `initCatalog()`, bukan `initDetail()`.

Dampak:

- Dua renderer dapat menulis `.detail-summary`, breadcrumb, gambar, dan informasi detail.
- Renderer legacy hanya membaca parameter `medicine`, sehingga URL berbasis `?id=...` dapat diproses berbeda oleh dua renderer.
- Konten controller utama berpotensi ditimpa renderer legacy.

Status perbaikan: belum dilakukan. Temuan dilaporkan lebih dahulu sesuai batasan task.

## NOT VERIFIED

### 1. Kesesuaian visual Beranda

Tidak ada browser screenshot/DOM runtime. CSS statis masih memiliki grid desktop, tablet, dan mobile, tetapi tidak cukup untuk menyatakan visual tidak berubah.

### 2. Rendering kategori runtime

Alur kode tersedia. Belum diuji pada browser dengan data mock aktif.

### 3. Rendering Obat Populer runtime

Filter `featured` tersedia pada alur mock. Belum diuji pada browser.

### 4. Empty state dengan mock kosong

Belum dilakukan manipulasi fixture/runtime mock dan belum ada hasil browser.

### 5. Pencarian dan filter `?category=slug` runtime

Alur kode tersedia. Belum dilakukan navigasi dan interaksi browser.

### 6. Detail Obat dengan parameter ID runtime

Controller utama membaca ID secara statis. Belum diuji melalui URL browser.

### 7. CSS responsive

Breakpoint CSS ditemukan pada `991.98px` dan `767.98px`. Tidak ada uji viewport browser, sehingga tidak ada klaim PASS visual responsive.

### 8. PHP lint

NOT VERIFIED. PHP executable tidak tersedia pada environment pemeriksaan:

`XAMPP PHP executable not found`

### 9. Script scope lintas halaman

`script.js` dimuat pada beberapa halaman, sedangkan `app.js` juga dimuat luas. Handler memiliki selector guard untuk banyak halaman, tetapi tidak ada uji runtime lintas halaman untuk memastikan tidak ada efek samping.

## BLOCKED

### 1. Verifikasi integrasi Backend/API produksi

BLOCKED karena:

- `CONFIG.USE_MOCK` masih `true`.
- Kontrak Backend/API belum tersedia.
- Endpoint produksi tidak boleh diasumsikan.
- Runtime produksi tidak dapat dibuktikan dari pemeriksaan frontend statis.

### 2. Verifikasi data Obat Populer produksi

BLOCKED oleh kontrak Backend/API. Bukti yang tersedia hanya alur service mock dengan field `is_featured`.

### 3. Verifikasi data kosong produksi

BLOCKED oleh sumber data Backend dan runtime produksi yang belum tersedia.

## Batasan perubahan

- Tidak ada perubahan Database, SQL, koneksi, CRUD, autentikasi, session, atau API.
- Perubahan kode hanya pada guard inisialisasi `assets/js/script.js`.
- Mock data tidak dihapus dan `USE_MOCK` tidak diubah.
- Database, SQL, koneksi, CRUD, autentikasi, session, dan API tidak diubah.

## Verifikasi Perbaikan PLAN-6E4A91

Status: PASS untuk pemeriksaan statis.

Perubahan:

- `script.js` tetap memanggil `initCatalog()`, navigasi sidebar, dan fallback drawer.
- `script.js` hanya memanggil renderer legacy `initDetail()` ketika `window.AppController` tidak tersedia.
- Pada halaman yang memuat `app.js`, `AppController.initDetail()` menjadi satu-satunya pemilik render Detail Obat.

Bukti:

- Pencarian jalur eksekusi menemukan `AppController.initDetail()` dan satu pemanggilan legacy yang dijaga `if(!window.AppController)`.
- `git diff --check`: exit code 0.
- `node --check assets/js/script.js`: exit code 0.
- `node --check assets/js/app.js`: exit code 0.
- `node --check assets/js/components/uiComponents.js`: exit code 0.
- `node --check assets/js/services/apiService.js`: exit code 0.
- `node --check assets/js/repositories/dataRepository.js`: exit code 0.
- `node --check data/mockData.js`: exit code 0.

Browser runtime, duplicate event listener, navigasi end-to-end, dan console belum diuji karena browser runtime tidak tersedia pada pemeriksaan ini. Status: NOT VERIFIED.

## Kesimpulan

Status pemeriksaan duplicate init Detail Obat: PASS secara statis.

Status integrasi produksi: BLOCKED, bukan PASS.

Uji browser tetap diperlukan untuk menutup verifikasi runtime.
