# Full Website Frontend Audit — KenalObat

Tanggal audit: 2026-12-05
Mode: audit saja
Scope: Frontend, markup PHP, CSS, JavaScript, asset reference, navigasi, UX, aksesibilitas, responsive, dan kesiapan integrasi.
Batasan: tidak mengubah database, SQL, koneksi, API, autentikasi, session, CRUD, penyimpanan gambar, atau validasi server-side.

## 1. Ringkasan kondisi website

KenalObat memiliki halaman publik dan Admin yang dapat ditemukan, struktur navigasi dasar, form utama, dan service JavaScript. JavaScript serta PHP lulus pemeriksaan syntax. Namun integrasi Frontend belum konsisten:

- Markup static PHP dan renderer JavaScript masih berjalan sebagai dua sumber tampilan pada katalog obat dan edukasi.
- `app.js` masih menyimpan initializer serta redirect untuk struktur HTML lama.
- Dashboard Admin PHP tidak memakai selector yang diharapkan renderer Dashboard pada `app.js`.
- Pagination katalog belum terhubung ke logic data.
- Metadata jumlah data Admin masih hardcoded.
- Drawer detail edukasi tidak konsisten dan kurang accessible.
- Pengujian visual penuh pada 1440px, 768px, dan 390px belum terbukti.
- Halaman Admin selain login mengembalikan `302` ketika sesi sah tidak tersedia. Audit tidak melewati autentikasi.

## 2. Daftar halaman yang diperiksa

Publik:

- `index.php`
- `pages/daftar-obat.php`
- `pages/detail-obat.php`
- `pages/edukasi.php`
- `pages/detail-edukasi.php`
- `pages/tentang.php`
- `includes/header.php`
- `includes/footer.php`

Admin:

- `admin/login.php`
- `admin/dashboard.php`
- `admin/obat.php`
- `admin/tambah-obat.php`
- `admin/edit-obat.php`
- `admin/kategori.php`
- `admin/tambah-kategori.php`
- `admin/edukasi.php`
- `admin/tambah-edukasi.php`
- `admin/edit-edukasi.php`
- `includes/admin-sidebar.php`

Asset dan logic:

- `assets/js/app.js`
- `assets/js/script.js`
- `assets/js/components/uiComponents.js`
- `assets/js/services/apiService.js`
- `assets/js/repositories/dataRepository.js`
- `assets/js/config/config.js`
- `assets/js/admin.js`
- `assets/js/animasi.js`
- `assets/css/style.css`
- `assets/css/drawer-redesign.css`
- `assets/css/animasi.css`
- `assets/css/admin.css`

## 3. Audit navigasi utama

| Komponen | Status | Bukti |
|---|---|---|
| Logo menuju Beranda | PASS | `includes/header.php`; link menuju `/KenalObat/index.php` |
| Hamburger tersedia | PASS | `includes/header.php`; `aria-controls="siteMenu"`, `aria-label="Buka navigasi"` |
| Drawer publik | PASS | Bootstrap Offcanvas dengan ID `siteMenu` |
| Footer navigasi | PASS | `includes/footer.php:18-22` |
| Link HTML lama pada PHP | PASS | Scan link aktif tidak menemukan link `.html` |
| Active state semua halaman | FAIL | Daftar Obat/Detail Obat tidak konsisten memakai `aria-current` |
| Drawer Detail Edukasi | FAIL | `pages/detail-edukasi.php:16-27`; struktur drawer berbeda, close tanpa accessible label |
| Keyboard/focus drawer | NOT VERIFIED | Browser runtime penuh tidak tersedia |
| Internal link bebas 404 | NOT VERIFIED | Static path scan tidak membuktikan response final seluruh link |

Temuan:

- `pages/detail-edukasi.php` memiliki drawer yang tidak konsisten dengan drawer publik lain.
- Tombol close drawer Detail Edukasi tidak memiliki `aria-label`.
- Drawer Detail Edukasi tidak memiliki `aria-labelledby`.
- Daftar Obat dan Detail Obat tidak konsisten dengan `aria-current="page"`.
- Fokus, focus trap, Escape, dan close behavior belum terbukti melalui runtime lengkap.

## 4. Audit halaman publik

### 4.1 Beranda — `index.php`

| Area | Status | Bukti |
|---|---|---|
| Hero | PASS | Markup hero tersedia di `index.php` |
| Search obat | PASS | Search dan tombol Cari Obat tersedia |
| Kategori | PASS | `#categoryGrid`; dirender AppController |
| Obat Populer | PASS | `#featuredMedicineGrid`; renderer dinamis tersedia |
| Empty/error state | PASS | Renderer UI membedakan response kosong dan gagal |
| Selector edukasi beranda | FAIL | `#homeEducationGrid` dicari legacy code, tetapi tidak ada pada DOM aktif |
| Error artikel beranda | FAIL | `console.warn` tanpa error state UI, `assets/js/app.js:113-121` |
| Visual responsive | NOT VERIFIED | Tidak ada matrix browser lengkap |

Temuan:

- AppController masih mencari `#homeEducationGrid`, selector yang tidak ditemukan pada Beranda aktif.
- Jika service artikel gagal, kode hanya memberi warning; pengguna tidak menerima error state yang jelas.
- Static fallback dan renderer dinamis perlu diverifikasi agar tidak menampilkan card ganda atau konten lama ketika JavaScript aktif.

### 4.2 Daftar Obat — `pages/daftar-obat.php`

| Area | Status | Bukti |
|---|---|---|
| Judul/deskripsi | PASS | Markup halaman tersedia |
| Search | PASS | `#searchMedicine` tersedia |
| Tombol Filter | PASS | `.filter-toggle`, label `Filter` |
| Accessibility Filter | PASS | `aria-controls`, `aria-expanded`, label `Buka filter kategori` |
| Panel kategori | PASS | `#categoryFilterPanel`, `#categoryFilterOptions` |
| Active category | PASS | `#activeCategory` |
| Empty/error state | PASS | `assets/js/app.js:204-227` |
| Pagination | FAIL | Markup tombol tidak dihubungkan ke logic halaman AppController |
| Static/dynamic card | FAIL | Static card PHP dan renderer `#medicineGrid` hidup bersamaan |
| Filter interaction runtime | NOT VERIFIED | Panel, selection, Escape, URL preservation, mobile belum diuji penuh |

Temuan:

- `pages/daftar-obat.php:74-132` masih memiliki static medicine card.
- `assets/js/app.js:199-224` merender ulang `#medicineGrid`; dua sumber tampilan dapat berbeda.
- Pagination pada `pages/daftar-obat.php:141-150` hanya menampilkan tombol statis. AppController hanya mengatur visibility, bukan event pagination.
- Static detail memakai parameter `medicine`; renderer juga memakai `medicine`, sedangkan Detail Obat mendukung `id` dan `medicine`. Kontrak perlu diseragamkan pada sisi Frontend tanpa mengubah database.

### 4.3 Detail Obat — `pages/detail-obat.php`

| Area | Status | Bukti |
|---|---|---|
| Breadcrumb | PASS | Markup breadcrumb tersedia |
| Detail utama | PASS | Nama, kategori, zat aktif, manfaat, aturan pakai, efek samping, peringatan tersedia |
| Empty/error handling | PASS | Guard dan error/empty path tersedia di AppController |
| Duplicate initialization protection | PASS | `data-detail-initialized`; guard legacy di `script.js` |
| Dosis/kekuatan renderer | FAIL | AppController mencari selector `medicine-dosage`, selector tidak tersedia pada markup |
| Static fallback | FAIL | Konten Paracetamol hardcoded sebelum data dinamis masuk |
| Invalid parameter runtime | NOT VERIFIED | Tidak diuji melalui browser lengkap |

Temuan:

- `assets/js/app.js:282-283` mencari `medicine-dosage`, tetapi selector tidak tersedia pada `detail-obat.php`.
- Detail memiliki fallback static yang dapat terlihat sebelum request selesai atau ketika JavaScript gagal.
- `app.js` dan `script.js` sama-sama memiliki jalur detail; guard sudah ada, tetapi legacy code tetap menambah beban maintenance.

### 4.4 Edukasi — `pages/edukasi.php`

| Area | Status | Bukti |
|---|---|---|
| Judul/deskripsi | PASS | Markup tersedia |
| Waktu Baca | PASS | Metadata waktu baca tersedia pada card/markup |
| Status Publikasi | NOT VERIFIED | Tidak ditampilkan sebagai metadata publik yang konsisten |
| Artikel Unggulan | NOT VERIFIED | Static featured markup tidak terhubung jelas ke renderer featured |
| Thumbnail | PASS | Thumbnail artikel tersedia pada markup |
| Preview thumbnail | NOT VERIFIED | Preview terutama berada pada form Admin, bukan listing publik |
| Empty/error state | FAIL | Static artikel dan renderer dinamis menjadi dua sumber tampilan |
| Detail link | PASS | Link artikel tersedia |
| Responsive | NOT VERIFIED | Browser matrix tidak selesai |

Temuan:

- Grid `#education-list` dirender AppController, tetapi static artikel tetap berada di `pages/edukasi.php:141-195`.
- Static featured card tidak memiliki ID `#featuredArticle`; renderer featured tidak memiliki target yang konsisten.
- Status publikasi dan artikel unggulan perlu definisi kontrak data yang jelas. Ini bukan alasan mengubah database pada audit ini.

### 4.5 Detail Edukasi — `pages/detail-edukasi.php`

| Area | Status | Bukti |
|---|---|---|
| Breadcrumb | PASS | Markup tersedia |
| Waktu Baca | PASS | Metadata waktu baca tersedia |
| Thumbnail | PASS | Thumbnail/detail image tersedia |
| Isi artikel | PASS | Content dan sumber/disclaimer tersedia |
| Invalid article state | FAIL | Sebagian field tetap `Loading...` atau kosong ketika artikel tidak ditemukan |
| Drawer accessibility | FAIL | Close tanpa `aria-label`, drawer tanpa `aria-labelledby` |
| Responsive | NOT VERIFIED | Browser matrix tidak selesai |

### 4.6 Tentang — `pages/tentang.php`

| Area | Status | Bukti |
|---|---|---|
| Konten utama | PASS | Heading, deskripsi, misi, nilai, CTA tersedia |
| Navigasi | PASS | Link Daftar Obat dan Edukasi tersedia; active state ada |
| Gambar | NOT VERIFIED | HTTP/runtime image rendering belum terbukti penuh |
| Responsive/kontras | NOT VERIFIED | Browser matrix dan contrast tool tidak tersedia |

## 5. Audit Login Admin

File: `admin/login.php`

| Area | Status | Bukti |
|---|---|---|
| Email field | PASS | Form email tersedia |
| Password field | PASS | `autocomplete="current-password"` |
| Toggle password | PASS | `#btnTogglePassword`, `admin/login.php:707-721` |
| Tombol submit | PASS | Form login tersedia |
| Pesan error | PASS | Area pesan tersedia |
| Loading state | NOT VERIFIED | Tidak diuji runtime |
| Responsive | NOT VERIFIED | Tidak ada browser matrix lengkap |
| Autentikasi | BLOCKED | Audit tidak melewati sesi login |

Kredensial tidak digunakan atau dicatat.

## 6. Audit Dashboard Admin

File: `admin/dashboard.php`

| Area | Status | Bukti |
|---|---|---|
| Statistik card | PASS | Query dan card statistik tersedia |
| Shortcut modul | PASS | Link modul tersedia |
| Sidebar/logout | PASS | `includes/admin-sidebar.php` |
| Grafik | FAIL | CSS bar masih hardcoded, `admin/dashboard.php:94-102` |
| Aktivitas terbaru | FAIL | Aktivitas hardcoded, `admin/dashboard.php:107-132` |
| AppController selector match | FAIL | Selector `#statTotalObat`, `#adminActivityList`, `#adminChartBars` tidak tersedia pada markup aktif |
| Runtime authenticated | BLOCKED | Halaman mengembalikan redirect tanpa sesi sah |

Statistik database termasuk tanggung jawab Backend. Temuan hardcoded chart/activity adalah masalah integrasi Frontend/data contract, bukan alasan mengubah CRUD.

## 7. Audit seluruh modul Admin

### 7.1 Kelola Obat — `admin/obat.php`

| Area | Status | Bukti |
|---|---|---|
| Search | PASS | Search GET tersedia |
| Tabel data | PASS | Nama, kategori, aksi tersedia |
| Empty state | PASS | Empty row tersedia |
| Waktu/metadata data | FAIL | Teks `Menampilkan 1 - 4 dari 67 obat` hardcoded |
| Pagination | FAIL | Tidak ada pagination aktif |
| Responsive table | FAIL | Tidak ada wrapper `.table-responsive` |
| Runtime authenticated | BLOCKED | Redirect 302 tanpa sesi sah |

### 7.2 Form Obat — `admin/tambah-obat.php`, `admin/edit-obat.php`

| Area | Status | Bukti |
|---|---|---|
| Field utama | PASS | Nama, kategori, foto, deskripsi, zat aktif, manfaat, aturan, efek, peringatan tersedia |
| Waktu Baca | NOT APPLICABLE | Field ini milik artikel edukasi, bukan obat |
| Preview thumbnail | FAIL | Tidak ada preview gambar produk yang konsisten |
| Validasi UI | PASS | `required`/maxlength tersedia; file validation UI belum lengkap |
| Simpan/Batal | PASS | Tombol tersedia |
| Edit menampilkan data sebelumnya | PASS | Mode edit memuat data lama |
| Dosis/kekuatan | FAIL | Field Frontend tidak tersedia; backend menulis nilai kosong |
| Loading submit | NOT VERIFIED | Tidak diuji runtime |

Dosis/kekuatan dicatat sebagai kebutuhan koordinasi Frontend/Backend. Tidak ada kontrak database atau CRUD yang diubah.

### 7.3 Kelola Kategori — `admin/kategori.php`

| Area | Status | Bukti |
|---|---|---|
| Daftar kategori | PASS | Tabel dan empty state tersedia |
| Tambah/edit/delete action | PASS | Link/action tersedia secara markup |
| Jumlah data | FAIL | `Menampilkan 1 - 4 dari 8 Kategori` hardcoded |
| Responsive table | FAIL | Tidak ada `.table-responsive` |
| Search/filter | NOT VERIFIED | Tidak tersedia jelas pada markup |
| Runtime authenticated | BLOCKED | Redirect 302 tanpa sesi sah |

### 7.4 Form Kategori — `admin/tambah-kategori.php`

| Area | Status | Bukti |
|---|---|---|
| Nama kategori | PASS | Field required dan maxlength tersedia |
| Tombol Simpan/Batal | PASS | Tombol tersedia |
| Edit data sebelumnya | PASS | Mode edit memakai data lama |
| Slug/deskripsi | NOT VERIFIED | Tidak tersedia sebagai field UI |
| Validasi UI | PASS | Browser validation tersedia; runtime belum diuji |

### 7.5 Kelola Edukasi — `admin/edukasi.php`

| Area | Status | Bukti |
|---|---|---|
| Judul artikel | PASS | Tabel menampilkan judul |
| Tanggal | PASS | Tanggal tersedia |
| Sumber | PASS | Sumber tersedia |
| Waktu Baca | NOT VERIFIED | Tidak ditampilkan konsisten pada listing Admin |
| Status Publikasi | FAIL | Tidak ditampilkan pada tabel |
| Artikel Unggulan | FAIL | Tidak ditampilkan pada tabel |
| Thumbnail | FAIL | Thumbnail tidak ditampilkan pada listing |
| Jumlah data | FAIL | `Menampilkan 1 - 3 dari 12 Artikel` hardcoded |
| Responsive table | FAIL | Tidak ada `.table-responsive` |
| Runtime authenticated | BLOCKED | Redirect 302 tanpa sesi sah |

### 7.6 Form Edukasi — `admin/tambah-edukasi.php`, `admin/edit-edukasi.php`

| Area | Status | Bukti |
|---|---|---|
| Waktu Baca | PASS | Field/metadata waktu baca tersedia pada form/data artikel |
| Status Publikasi | NOT VERIFIED | Tidak ada kontrol status publikasi yang jelas |
| Artikel Unggulan | NOT VERIFIED | Tidak ada kontrol featured yang jelas |
| Preview thumbnail | PASS | Preview dan tombol hapus preview tersedia |
| Validasi UI | FAIL | Ukuran file diperiksa; MIME dan rasio 16:9 tidak diverifikasi penuh |
| Simpan/Batal | PASS | Tombol tersedia |
| Edit data sebelumnya | PASS | Mode edit memuat data lama |
| Preview object URL cleanup | FAIL | `URL.createObjectURL()` tidak terlihat di-revoke ketika preview diganti |
| Loading submit | NOT VERIFIED | Runtime tidak diuji |

Validasi ukuran file, MIME, rasio, serta penyimpanan file server tetap memiliki ketergantungan Backend/server-side. Audit hanya mencatat kekurangan UI.

## 8. Audit JavaScript

### 8.1 Syntax dan struktur

| Pemeriksaan | Status | Bukti |
|---|---|---|
| `node --check` seluruh JS tracked | PASS | Semua file `.js` lulus; output `JS_CHECK_DONE` |
| `git diff --check` | PASS | Exit code 0 |
| `app.js` | PASS | AppController, service calls, state renderers tersedia |
| `script.js` | FAIL | Legacy initializer tetap ada dan berpotensi konflik maintenance |
| `uiComponents.js` | PASS | Renderer card, skeleton, empty/error tersedia |
| `apiService.js` | NOT VERIFIED | API production belum diuji |
| `dataRepository.js` | PASS | Repository ditemukan dan dapat dibaca secara statis |
| `config.js` | FAIL | `USE_MOCK: true`; production API belum aktif |
| `admin.js` | NOT VERIFIED | File kosong 0 byte; tidak ada behavior Admin dari file ini |

### 8.2 Temuan selector dan initializer

- `#homeEducationGrid` dicari tetapi tidak ditemukan pada Beranda aktif.
- `#medicine-dosage` dicari AppController tetapi tidak tersedia pada Detail Obat.
- Selector Dashboard lama tidak cocok dengan markup Dashboard PHP.
- `app.js` dan `script.js` memiliki jalur Detail/Education legacy yang berpotensi duplicate. Guard sudah tersedia, tetapi dua implementasi tetap menyulitkan maintenance.
- `app.js` memiliki initializer untuk file HTML lama dan redirect `.html` pada beberapa handler. Tidak boleh dihapus sebelum seluruh dependensi ditelusuri.
- `AppController.init()` tidak dipanggil dari PHP secara langsung; initialization terjadi melalui script loading/DOM lifecycle.
- Duplicate listener runtime tidak dapat dinyatakan PASS tanpa browser console/runtime trace.

### 8.3 Mock dan renderer

- `USE_MOCK` masih `true` di `assets/js/config/config.js`.
- Mock data dapat menampilkan hasil berbeda dari database production.
- Static PHP card/artikel dapat menutupi masalah service atau menampilkan data stale.
- Status production API: BLOCKED/NOT VERIFIED.

## 9. Audit CSS dan aset

File CSS ditemukan:

- `assets/css/style.css` — 24.397 bytes
- `assets/css/drawer-redesign.css` — 2.946 bytes
- `assets/css/animasi.css` — 4.494 bytes
- `assets/css/admin.css` — 0 bytes

File JavaScript ditemukan:

- `assets/js/app.js` — 29.321 bytes
- `assets/js/script.js` — 9.600 bytes
- `assets/js/components/uiComponents.js` — 6.404 bytes
- `assets/js/services/apiService.js` — 12.556 bytes
- `assets/js/repositories/dataRepository.js` — 1.515 bytes
- `assets/js/config/config.js` — 734 bytes
- `assets/js/animasi.js` — 5.493 bytes
- `assets/js/admin.js` — 0 bytes

Temuan:

- `assets/css/admin.css` kosong; layout Admin bergantung pada inline style dan style shared/halaman.
- `assets/js/admin.js` kosong; behavior Admin tersebar pada inline script dan `app.js` legacy.
- CSS public memiliki aturan drawer dan filter di beberapa file; konflik runtime belum terbukti.
- Konsistensi font, warna, button, input, card, radius, shadow, spacing, icon, dan breakpoint belum bisa diberi PASS tanpa inspeksi visual di tiga viewport.
- Asset HTTP runtime probe menunjukkan endpoint publik merespons `200` pada percobaan lokal, tetapi output curl tercampur `ERR`; asset load final, MIME, dan browser Network belum terverifikasi.
- CDN GSAP/ScrollTrigger pada halaman yang menggunakannya belum diverifikasi melalui Network.

## 10. Audit responsive

Viewport target:

- Desktop: 1440px — NOT VERIFIED
- Tablet: 768px — NOT VERIFIED
- Mobile: 390px — NOT VERIFIED

Alasan: browser automation tidak berhasil menyelesaikan matrix halaman XAMPP dan Admin dengan sesi sah. Tidak ada klaim visual yang dibuat dari static inspection.

Risiko statis yang perlu diuji:

- Tabel Admin tanpa `.table-responsive`.
- Sidebar Admin berubah menjadi blok pada mobile dan belum memiliki drawer/collapsible control.
- Form Admin berpotensi terlalu lebar.
- Panel Filter harus diuji terhadap batas viewport; CSS memakai `width:min(260px,calc(100vw - 40px))`.
- Drawer Detail Edukasi harus diuji close behavior dan overflow.
- Card edukasi/obat perlu diuji terhadap teks panjang dan gambar.

## 11. Audit aksesibilitas dan konsistensi UX

PASS:

- Header hamburger memiliki accessible label.
- Filter memiliki label dan `aria-controls`/`aria-expanded`.
- Form utama memakai label dan atribut required pada banyak field.
- Password memakai autocomplete yang sesuai.
- Empty/error renderer tersedia.

FAIL:

- `aria-current` tidak konsisten antar halaman.
- Drawer Detail Edukasi tidak memiliki `aria-labelledby`.
- Tombol close Drawer Detail Edukasi tidak memiliki accessible name.
- Pesan invalid article tidak mengosongkan semua metadata loading.
- Bahasa tombol dan istilah masih bercampur pada sebagian area: `Filter`, `Dashboard`, `Preview`, `Edit`, `Cancel/Batal` perlu konsistensi UX.
- Status publikasi dan artikel unggulan belum terlihat pada modul Edukasi Admin.

NOT VERIFIED:

- Kontras WCAG.
- Focus state.
- Keyboard navigation penuh.
- Ukuran area klik mobile.
- Screen reader announcement untuk error/empty state.
- Browser console.

## 12. Daftar bug berdasarkan prioritas

### P0

Tidak ditemukan bukti cukup untuk menyatakan halaman utama tidak dapat digunakan. Tidak ada P0 terverifikasi.

### P1

1. Static card dan dynamic renderer bercampur pada Daftar Obat. Bukti: `pages/daftar-obat.php:74-132`, `assets/js/app.js:199-224`.
2. Static artikel dan dynamic renderer bercampur pada Edukasi. Bukti: `pages/edukasi.php:141-195`, `assets/js/app.js:357-362`.
3. Pagination Daftar Obat tidak terhubung ke data/logic. Bukti: `pages/daftar-obat.php:141-150`, `assets/js/app.js:221-224`.
4. Dashboard renderer JavaScript tidak cocok dengan markup Dashboard PHP. Bukti: selector `#statTotalObat`, `#adminActivityList`, `#adminChartBars` tidak ditemukan pada `admin/dashboard.php`.
5. Redirect dan initializer `.html` lama masih berada di `assets/js/app.js`.
6. Detail Obat memiliki kontrak parameter dan fallback static yang tidak seragam.

### P2

1. Listing Admin memakai jumlah data hardcoded.
2. Tabel Admin tidak memiliki responsive wrapper.
3. Sidebar Admin mobile belum memiliki control collapsible/drawer.
4. Drawer Detail Edukasi kurang accessible.
5. Form Obat tidak memiliki preview gambar dan field dosis/kekuatan.
6. Listing Edukasi tidak menampilkan status publikasi, artikel unggulan, thumbnail, dan waktu baca secara lengkap.
7. Form Edukasi belum memvalidasi MIME/rasio pada UI dan tidak me-revoke object URL.
8. Error artikel beranda hanya muncul di console.
9. `admin.css` dan `admin.js` kosong; style/behavior Admin tersebar.

### P3

1. Konsistensi label Indonesia/Inggris.
2. Konsistensi active state dan accessible name.
3. Penyatuan style button, radius, shadow, dan spacing setelah baseline visual ditentukan.
4. Penghapusan legacy code hanya setelah dependency map selesai.

## 13. Ketergantungan Backend

Tidak diubah dan tidak boleh diubah dalam scope Frontend:

- Database dan schema.
- SQL/query.
- Koneksi.
- CRUD.
- API production.
- Session dan autentikasi.
- CSRF/server validation.
- Penyimpanan gambar server.

Perlu disepakati lintas tim:

1. Kontrak Detail Obat: pilih satu parameter (`id` atau `medicine`) tanpa mengubah schema.
2. Field `dosis_atau_kekuatan`: Frontend memerlukan keputusan kontrak dan mapping backend.
3. Status publikasi artikel: nama field, nilai, dan aturan render.
4. Artikel unggulan: nama field, nilai, dan aturan maksimal artikel.
5. Waktu baca: sumber nilai dan format display.
6. Thumbnail: URL/path response, MIME, ukuran, dan fallback.
7. Dashboard: endpoint/data untuk aktivitas dan chart.
8. Format error API yang konsisten dengan `success`, `data`, dan `message`.
9. Pagination: total item, current page, page size, dan response contract.

## 14. Rekomendasi urutan perbaikan

1. Bekukan kontrak tampilan/data: Detail Obat, Edukasi, status publikasi, featured, waktu baca, thumbnail, pagination.
2. Pilih satu owner renderer untuk tiap halaman; hilangkan ketergantungan static/dynamic secara bertahap setelah behavior lama dipetakan.
3. Selaraskan selector Dashboard PHP dengan renderer yang benar atau tetapkan Dashboard sebagai server-rendered tanpa renderer legacy.
4. Hubungkan pagination dan Filter ke satu sumber data.
5. Rapikan legacy `.html` initializer/redirect setelah seluruh usage ditelusuri.
6. Tambahkan UI state form: preview gambar, validasi MIME/ukuran/rasio, loading, error, dan success tanpa mengubah CRUD.
7. Perbaiki responsive Admin: wrapper tabel, form width, sidebar mobile.
8. Perbaiki accessibility drawer, active state, focus, keyboard, dan error announcement.
9. Jalankan browser regression matrix pada 1440px, 768px, dan 390px.
10. Baru setelah kontrak stabil, aktifkan/validasi API production dan hapus ketergantungan mock sesuai keputusan tim.

## 15. Hasil pengujian

### Static checks

| Pemeriksaan | Hasil | Bukti |
|---|---|---|
| `node --check` seluruh JavaScript tracked | PASS | Semua file lulus; output `JS_CHECK_DONE` |
| `git diff --check` | PASS | Exit code 0 |
| PHP lint | PASS | `D:/xampp/php/php.exe -l`; 28 file PHP, 0 failure |
| Link `.html` pada PHP | PASS | Tidak ditemukan pada scan link aktif |
| Asset/reference audit | NOT VERIFIED | URL/template dinamis dan browser Network belum seluruhnya diuji |
| Production API | BLOCKED | `USE_MOCK: true`; API production belum digunakan |

### Runtime

| Pengujian | Status | Bukti/keterbatasan |
|---|---|---|
| Halaman publik via XAMPP | PASS | Probe lokal merespons HTTP 200 pada halaman publik |
| Login Admin | PASS | Endpoint login dapat diakses |
| Halaman Admin dengan sesi sah | BLOCKED | Endpoint mengembalikan 302 tanpa sesi sah; autentikasi tidak dilewati |
| Drawer | NOT VERIFIED | Browser automation tidak menyelesaikan halaman XAMPP |
| Filter/pencarian | NOT VERIFIED | Static implementation ada; interaction matrix belum terbukti |
| Detail Obat | NOT VERIFIED | Static path ada; runtime data/invalid state belum diuji penuh |
| Detail Edukasi | NOT VERIFIED | Static path ada; invalid article state belum diuji penuh |
| Form interaction | BLOCKED | Admin memerlukan sesi sah |
| Browser console | NOT VERIFIED | Tidak ada capture console lengkap pada halaman target |
| Network asset | NOT VERIFIED | Tidak ada capture Network lengkap |
| Responsive 1440/768/390 | NOT VERIFIED | Matrix viewport belum selesai |

## Status akhir

Audit selesai secara static dan sebagian runtime. Tidak ada perubahan kode, database, CRUD, API, autentikasi, session, atau kontrak database dilakukan. Perbaikan belum dilakukan. Menunggu persetujuan terpisah untuk tahap implementasi.
