# Audit Alur Data KenalObat

Tanggal audit: 2026-12-03
Mode: inspeksi saja; tidak ada implementasi, migrasi, server, atau perubahan data.
Status bukti: PASS = terbukti dari kode/file; FAIL = terdapat ketidaksesuaian; NOT VERIFIED = tidak dapat dibuktikan tanpa runtime.

## A. Ringkasan kondisi project

1. Project memakai dua jalur data yang terpisah.
   - Jalur Admin PHP memakai `config/koneksi.php`, `includes/admin-crud.php`, query MySQL, dan form POST.
   - Jalur frontend publik memakai markup hardcoded PHP/HTML serta arsitektur JavaScript mock/localStorage.
2. `assets/js/config/config.js:5` menetapkan `USE_MOCK: true`.
3. `assets/js/repositories/dataRepository.js:22-43` mengambil data dari localStorage dengan fallback ke `window.MOCK_*`.
4. `assets/js/services/apiService.js:31-279` menyediakan service mock dan rancangan REST API, tetapi tidak membuktikan bahwa halaman publik atau Admin PHP memakainya.
5. `data/mockData.js:3-172` berisi data kategori, obat, dan artikel statis.
6. Halaman publik yang diperiksa masih berisi kartu obat/artikel hardcoded. Contoh: `pages/daftar-obat.php:72-132` dan `pages/edukasi.php:106-195`.
7. Admin PHP memang memiliki query CRUD. Contoh: `admin/tambah-obat.php:19-21,27-35,73-93`, `admin/tambah-kategori.php:9-11,29-38`, `admin/tambah-edukasi.php:7-9,19-26,59-75`.
8. Koneksi runtime belum terbukti berhasil karena audit tidak menjalankan server, login Admin, atau koneksi DB.

Kesimpulan utama: perubahan Admin belum terbukti tercermin ke website publik. Bukti kode menunjukkan Admin PHP menulis ke MySQL, sedangkan publik menampilkan hardcoded data atau arsitektur mock/localStorage yang terpisah.

## B. Matriks status entitas

| Entitas | Form Admin | CRUD Admin | Struktur SQL | Sumber publik aktual | Sinkron Admin → publik |
|---|---|---|---|---|---|
| Obat | Ada | Ada secara kode | Ada, tetapi tidak lengkap terhadap query Admin | Hardcoded di `pages/daftar-obat.php`; mock JS tersedia | FAIL; belum terbukti tersambung |
| Kategori obat | Ada | Ada secara kode | Ada | Option filter hardcoded di `pages/daftar-obat.php:60-65`; mock JS tersedia | FAIL; perubahan kategori tidak terbukti mengubah filter |
| Edukasi/artikel | Ada | Ada secara kode | Ada, tetapi tidak lengkap terhadap query Admin | Hardcoded di `pages/edukasi.php`; mock JS tersedia | FAIL; perubahan edukasi tidak terbukti mengubah daftar/detail |
| Detail obat | Tidak menjadi render publik dinamis yang terbukti | Tidak ada jalur publik terbukti | Ada rancangan tabel obat | Parameter `medicine=Nama` di link publik; detail perlu sumber data runtime | NOT VERIFIED; file detail dibaca, tetapi runtime tidak dijalankan |
| Detail edukasi | Tidak menjadi render publik dinamis yang terbukti | Tidak ada jalur publik terbukti | Ada rancangan tabel artikel | Parameter `id` di link publik | NOT VERIFIED; runtime tidak dijalankan |

## C. Pemetaan file dan tanggung jawab

### Admin

- `admin/obat.php`: daftar obat Admin dan aksi edit/hapus.
- `admin/tambah-obat.php`: form tambah/edit obat; mengambil kategori dari `kategori_obat`; menulis ke `obat`.
- `admin/edit-obat.php`: wrapper yang menetapkan `$modeEdit = true`, lalu me-require `tambah-obat.php`.
- `admin/kategori.php`: daftar kategori obat Admin.
- `admin/tambah-kategori.php`: form tambah/edit kategori obat; menulis ke `kategori_obat`.
- `admin/edit-kategori.php`: halaman edit kategori.
- `admin/edukasi.php`: daftar artikel edukasi Admin.
- `admin/tambah-edukasi.php`: form tambah/edit artikel; mengambil kategori dari `kategori_artikel`; menulis ke `artikel_edukasi`.
- `admin/edit-edukasi.php`: wrapper yang menetapkan `$modeEdit = true`, lalu me-require `tambah-edukasi.php`.
- `includes/admin-crud.php:9-29`: prepared statement dan eksekusi query.
- `includes/admin-crud.php:92-107`: hapus data berdasarkan tabel dan ID dari halaman daftar.
- `config/koneksi.php`: konfigurasi koneksi MySQL; nilai credential tidak disalin ke laporan.

### Database

- `database/kenalobat.sql:38-46`: tabel `kategori_obat`.
- `database/kenalobat.sql:54-84`: tabel `obat` dan foreign key ke `kategori_obat`.
- `database/kenalobat.sql:92-101`: tabel `kategori_artikel`.
- `database/kenalobat.sql:109-141`: tabel `artikel_edukasi` dan foreign key ke `kategori_artikel`.
- `database/kenalobat.sql:150-166`: tabel `aktivitas_admin`.
- `database/kenalobat.sql:174-221`: seed kategori obat dan kategori artikel.

### Frontend JavaScript

- `data/mockData.js:3-172`: mock kategori, obat, artikel, aktivitas.
- `assets/js/config/config.js:3-19`: mode mock, base URL rancangan, key localStorage.
- `assets/js/repositories/dataRepository.js:3-53`: baca/tulis localStorage.
- `assets/js/services/apiService.js:31-142`: `MedicineService`.
- `assets/js/services/apiService.js:148-203`: `CategoryService`.
- `assets/js/services/apiService.js:208-279`: `EducationService`.
- `assets/js/services/apiService.js:284-330`: dashboard dan aktivitas mock.
- `assets/js/admin.js`: kosong; tidak menjadi penghubung CRUD Admin PHP.
- `includes/database.php`: kosong; tidak menjadi koneksi database yang dipakai Admin.

### Website publik

- `pages/daftar-obat.php:72-132`: empat kartu obat hardcoded, filter kategori hardcoded.
- `pages/detail-obat.php`: halaman detail dengan parameter URL publik.
- `pages/edukasi.php:106-195`: kartu edukasi hardcoded dan link detail berbasis ID.
- `pages/detail-edukasi.php`: halaman detail edukasi dengan parameter URL.
- `index.php`: halaman utama publik.

## D. Diagram alur data Admin → website publik

```text
[Admin login]
      |
      v
[Form PHP Admin]
  | obat: admin/tambah-obat.php
  | kategori: admin/tambah-kategori.php
  | edukasi: admin/tambah-edukasi.php
      |
      | POST + token_form + upload foto
      v
[includes/admin-crud.php]
      |
      v
[config/koneksi.php]
      |
      v
[MySQL yang dituju oleh query PHP]
  | kategori_obat
  | obat
  | kategori_artikel
  | artikel_edukasi
      |
      | jalur publik yang seharusnya diperlukan
      v
[Query PHP publik atau API backend]
      |
      v
[Halaman publik dinamis]
```

### Jalur yang benar-benar terbukti dari kode saat audit

```text
Admin PHP form
   -> query MySQL melalui dbAdmin()
   -> redirect kembali ke halaman Admin

Halaman publik
   -> markup hardcoded di file PHP
   -> atau script JS dengan USE_MOCK=true
   -> LocalStorageRepository
   -> MOCK_* sebagai fallback

Hubungan MySQL Admin -> halaman publik: TIDAK TERBUKTI.
```

Tidak ditemukan bukti endpoint backend aktif yang dipanggil oleh halaman publik. `apiService.js` hanya menyediakan rancangan pemanggilan endpoint seperti `/medicines`, `/categories`, dan `/education`; `config.js` tetap memilih mock mode.

## E. Field dan kontrak data

### E1. Obat

#### Form Obat

Terbaca dari `admin/tambah-obat.php:8-17,43-70`:

- `kategori_id`
- `nama_obat`
- `deskripsi_singkat`
- `zat_aktif`
- `manfaat_obat`
- `aturan_pakai`
- `efek_samping`
- `peringatan_obat`
- `peringatan_ibu_hamil`
- `gambar_obat`
- token form

Catatan: form tidak terlihat mengisi `dosis_atau_kekuatan`; insert Admin justru mengirim nilai kosong untuk kolom tersebut pada `admin/tambah-obat.php:86-92`.

#### Data Obat mock/frontend

Terbaca dari `data/mockData.js:10-113`:

- `id`
- `nama_obat`
- `kategori_id`
- `nama_kategori`
- `deskripsi_singkat`
- `gambar_obat`
- `zat_aktif`
- `dosis_atau_kekuatan`
- `manfaat_obat`
- `aturan_pakai`
- `efek_samping`
- `peringatan_obat`
- `is_featured`
- `created_at`
- `updated_at`

Field form tambahan `peringatan_ibu_hamil` tidak ada di mock obat.

#### Database Obat

Terbaca dari `database/kenalobat.sql:54-84`:

- `id`
- `kategori_id`
- `nama_obat`
- `slug`
- `deskripsi_singkat`
- `gambar_obat`
- `zat_aktif`
- `dosis_atau_kekuatan`
- `manfaat_obat`
- `aturan_pakai`
- `efek_samping`
- `peringatan_obat`
- `sumber_informasi`
- `is_featured`
- `created_at`
- `updated_at`

#### Ketidaksinkronan Obat

- FAIL: Form/query Admin memakai `peringatan_ibu_hamil` dan `foto_blob` (`admin/tambah-obat.php:16,31,79,89`), tetapi struktur SQL yang diaudit tidak mendefinisikan kedua kolom tersebut.
- FAIL: Database mewajibkan `dosis_atau_kekuatan` (`database/kenalobat.sql:62`), tetapi form tidak menyediakan fieldnya dan insert Admin memberi nilai kosong (`admin/tambah-obat.php:89-90`).
- FAIL: Database memiliki `slug` dan `sumber_informasi`; form dan mock obat tidak memiliki kontrak input yang jelas untuk keduanya.
- FAIL: Form memakai upload binary `foto_blob` dalam query, sedangkan mock/frontend memakai path `gambar_obat`.
- FAIL: Mock memakai `nama_kategori` sebagai denormalisasi; database memakai relasi `kategori_id` ke `kategori_obat`.
- NOT VERIFIED: apakah database runtime berbeda dari file SQL karena query Admin mengacu kolom tambahan yang tidak ada di SQL yang diperiksa.

### E2. Kategori obat

#### Form Kategori

Terbaca dari `admin/tambah-kategori.php:21-38,85-96`:

- `nama_kategori`
- token form
- `id` dari query URL untuk edit
- `slug` dibuat server melalui `slugAdmin()` saat insert

Form edit hanya mengubah `nama_kategori`; query update tidak memperbarui `slug` (`admin/tambah-kategori.php:29-33`).

#### Data Kategori mock/frontend

Terbaca dari `data/mockData.js:3-8`:

- `id`
- `nama_kategori`
- `slug`
- `total_obat`
- `created_at`
- `updated_at`

`deskripsi` ada di database seed/struktur, tetapi tidak ada pada mock kategori.

#### Database Kategori Obat

Terbaca dari `database/kenalobat.sql:38-46`:

- `id`
- `nama_kategori`
- `slug`
- `deskripsi`
- `created_at`
- `updated_at`

#### Ketidaksinkronan Kategori

- FAIL: Form hanya menerima `nama_kategori`; `slug` dibuat otomatis; `deskripsi` tidak tersedia di form.
- FAIL: Mock memiliki `total_obat`; database tidak menyimpan field tersebut sebagai kolom. Service menghitungnya di frontend (`apiService.js:154-157`).
- FAIL: `pages/daftar-obat.php:60-65` memakai daftar option kategori hardcoded, bukan hasil query `kategori_obat` atau `CategoryService`.
- FAIL: `admin/tambah-kategori.php:29-33` mengubah nama tanpa memperbarui slug; kontrak slug dapat tidak mencerminkan nama terbaru.
- NOT VERIFIED: perubahan kategori Admin benar-benar memengaruhi filter publik.

### E3. Edukasi/artikel

#### Form Edukasi

Terbaca dari `admin/tambah-edukasi.php:11-17,34-56,123-147` dan bagian form lanjutan:

- `kategori_artikel_id`
- `judul_artikel`
- `deskripsi_singkat`
- `isi_artikel`
- `sumber_informasi`
- `gambar_thumbnail`
- token form
- ID edit dari query URL

Saat insert, server mengisi otomatis `slug`, `tanggal_publikasi`, `published_at`, dan `status_publikasi='published'` (`admin/tambah-edukasi.php:69-75`).

#### Data Edukasi mock/frontend

Terbaca dari `data/mockData.js:115-172`:

- `id`
- `judul_artikel`
- `deskripsi_singkat`
- `isi_artikel`
- `kategori_artikel`
- `gambar_thumbnail`
- `tanggal_publikasi`
- `waktu_baca` sebagai string, contoh `4 menit`
- `status_publikasi`
- `is_featured`
- `created_at`
- `updated_at`

Mock memakai nama kategori string `kategori_artikel`, bukan `kategori_artikel_id`.

#### Database Edukasi

Terbaca dari `database/kenalobat.sql:109-141`:

- `id`
- `kategori_artikel_id`
- `judul_artikel`
- `slug`
- `deskripsi_singkat`
- `isi_artikel`
- `gambar_thumbnail`
- `tanggal_publikasi`
- `published_at`
- `waktu_baca` sebagai integer
- `status_publikasi`
- `is_featured`
- `created_at`
- `updated_at`

#### Ketidaksinkronan Edukasi

- FAIL: Admin memakai `sumber_informasi` dan `foto_blob` (`admin/tambah-edukasi.php:21-24,63,70`), tetapi kolom tersebut tidak terlihat pada tabel `artikel_edukasi` di SQL.
- FAIL: Admin memakai relasi `kategori_artikel_id`; mock memakai string `kategori_artikel`.
- FAIL: Database menyimpan `waktu_baca` integer; mock menyimpan string dengan satuan menit.
- FAIL: Form tidak terlihat menyediakan kontrak lengkap untuk `waktu_baca`, `status_publikasi`, dan `is_featured`; server menetapkan sebagian nilai otomatis.
- FAIL: Halaman publik memakai kategori, judul, tanggal, dan gambar hardcoded (`pages/edukasi.php:115-190`).
- NOT VERIFIED: perubahan artikel Admin tercermin pada `pages/edukasi.php` atau `pages/detail-edukasi.php`.

## F. Daftar masalah berdasarkan area

### Frontend

1. `pages/daftar-obat.php` menampilkan empat kartu obat hardcoded, sehingga obat baru dari database tidak otomatis muncul.
2. Filter kategori di `pages/daftar-obat.php:60-65` hardcoded.
3. `pages/edukasi.php` menampilkan kartu artikel hardcoded.
4. Link detail obat memakai nama obat melalui `?medicine=Paracetamol`, bukan kontrak ID/slug database yang konsisten.
5. Link detail edukasi memakai ID statis, tetapi daftar publik tidak dibangun dari query/API.
6. Mock frontend memiliki enam obat dan empat artikel, sedangkan halaman publik hardcoded menampilkan subset berbeda.
7. `USE_MOCK: true` membuat service frontend tidak memakai API live.
8. `admin.js` kosong; tidak ada bukti JavaScript Admin sebagai penghubung service frontend ke form PHP.

### Backend

1. CRUD Admin PHP memang ada, tetapi belum ada bukti API publik yang mengeluarkan data untuk frontend.
2. Query Admin mengacu `foto_blob` dan `peringatan_ibu_hamil` untuk obat, serta `foto_blob` dan `sumber_informasi` untuk artikel; kolom tersebut tidak tampak dalam SQL yang diperiksa.
3. Insert obat mengisi `dosis_atau_kekuatan` dengan string kosong walau kolom database `NOT NULL`.
4. `admin/tambah-kategori.php` tidak memperbarui slug ketika nama kategori diedit.
5. Insert artikel otomatis menetapkan status published; belum ada kontrak workflow draft/publish dari form.
6. `apiService.js` hanya rancangan client-side; keberadaan class service bukan bukti endpoint backend tersedia.

### Database

1. Ada dua kontrak media yang berbeda: path file (`gambar_obat`/`gambar_thumbnail`) dan binary (`foto_blob`).
2. SQL menyediakan `gambar_obat` dan `gambar_thumbnail`, tetapi query Admin memakai `foto_blob`.
3. Kolom form/database/frontend tidak seragam untuk `sumber_informasi`, `peringatan_ibu_hamil`, `dosis_atau_kekuatan`, dan `waktu_baca`.
4. Relasi kategori database memakai foreign key ID, sedangkan mock edukasi memakai nama kategori.
5. File SQL hanya mendefinisikan skema dan seed; tidak membuktikan database tersebut sudah diimpor atau sedang dipakai runtime.
6. `includes/database.php` kosong; koneksi yang dipakai Admin berasal dari `config/koneksi.php` melalui `admin-crud.php`.

### Integrasi

1. Tidak ada jalur terbukti dari query MySQL Admin menuju render halaman publik.
2. Frontend mock/localStorage dan Admin MySQL dapat memiliki ID, data, dan perubahan yang berbeda.
3. Data yang tampil publik dapat tetap lama walau Admin berhasil menyimpan data baru.
4. Migrasi dari mock ke API berisiko kehilangan field karena bentuk payload berbeda dari tabel SQL.
5. Perubahan kategori dapat memutus filter atau relasi bila frontend memakai nama/slug sementara database memakai ID.
6. Pengelolaan gambar belum memiliki kontrak tunggal antara upload binary, kolom path, URL publik, dan mock asset.
7. Status API, autentikasi API, CORS, format error, pagination, dan kontrak response belum tersedia sebagai bukti.

## G. Rekomendasi tahapan integrasi

1. Bekukan kontrak data bersama.
   - Tetapkan nama field, tipe, wajib/opsional, ID, slug, status, format tanggal, dan format gambar.
   - Putuskan apakah media memakai URL/path atau binary; jangan memakai dua jalur tanpa adaptor resmi.
2. Cocokkan schema runtime dengan file SQL.
   - Verifikasi tabel dan kolom aktual melalui DB yang dipakai.
   - Selesaikan perbedaan `foto_blob`, `gambar_obat`, `gambar_thumbnail`, `peringatan_ibu_hamil`, `sumber_informasi`, dan `dosis_atau_kekuatan`.
3. Tetapkan kontrak API read-only terlebih dahulu.
   - Definisikan list/detail obat, kategori, edukasi, response sukses, error, filter, pagination, dan relasi kategori.
4. Uji endpoint read-only memakai data database.
   - Pastikan ID/slug, kategori, status publik, tanggal, dan media dapat dibaca konsisten.
5. Ganti halaman publik satu entitas per tahap.
   - Tahap pertama obat: daftar, filter, detail.
   - Tahap kedua kategori: pilihan filter dan relasi kategori.
   - Tahap ketiga edukasi: daftar, featured, detail.
   - Pertahankan fallback hanya selama masa transisi dan beri penanda jelas.
6. Pisahkan Admin PHP dari service frontend.
   - Pilih satu sumber kebenaran untuk write: Admin PHP atau API backend.
   - Jangan membuat dua implementasi CRUD yang menulis dataset berbeda.
7. Integrasikan write setelah read stabil.
   - Uji tambah, edit, hapus Admin lalu refresh halaman publik.
   - Verifikasi hasil berdasarkan response/API atau query database, bukan hanya redirect Admin.
8. Migrasikan mock secara bertahap.
   - Bandingkan jumlah record, field, kategori, media, status, dan detail sebelum menghapus mock.
9. Tambahkan pengujian integrasi.
   - Uji relasi kategori, ID detail, delete restriction, upload gambar, status publik, dan data kosong.
10. Hapus/arsipkan hardcoded data hanya setelah seluruh jalur API dan regression test PASS.

Urutan aman: kontrak → schema runtime → API read → publik obat → kategori → edukasi → write Admin/API → migrasi mock → pengujian penuh.

## H. Hal yang perlu dikonfirmasi kepada anggota Backend

### Sumber dan runtime

1. Database mana yang aktif untuk environment development?
2. Apakah `database/kenalobat.sql` sudah diimpor? Jika ya, kapan dan pada environment mana?
3. Apakah schema runtime memiliki `foto_blob`, `peringatan_ibu_hamil`, dan `sumber_informasi`?
4. Apakah `config/koneksi.php` menunjuk database yang sama dengan schema tersebut?
5. Apakah database dapat diakses oleh halaman publik, atau hanya oleh Admin?

### API

6. Apakah endpoint REST sudah tersedia? Minta base URL non-rahasia dan dokumentasi endpoint.
7. Endpoint apa untuk list/detail/create/update/delete obat, kategori, dan edukasi?
8. Apa format response sukses dan error?
9. Apakah response memakai `id`, `slug`, atau keduanya untuk detail?
10. Apakah kategori dikirim sebagai object relasi, `kategori_id`, atau nama string?
11. Apakah API menyediakan filter search/category, pagination, featured, dan status publik?
12. Bagaimana autentikasi write Admin, CORS, rate limit, dan CSRF ditangani?
13. Apakah API dapat mengembalikan URL publik gambar yang stabil?

### Kontrak field

14. Apakah `dosis_atau_kekuatan` wajib? Nilai default apa yang sah?
15. Apakah `peringatan_ibu_hamil` menjadi field resmi obat?
16. Apakah `sumber_informasi` menjadi field resmi obat dan artikel?
17. `waktu_baca` disimpan sebagai integer atau string berunit?
18. Field mana yang wajib pada create/update setiap entitas?
19. Apakah edit nama kategori harus mengubah slug?
20. Bagaimana status artikel `draft` dan `published` diproses?
21. Apakah `tanggal_publikasi` dan `published_at` diisi Admin, API, atau database?

### Media dan operasional

22. Gambar disimpan sebagai binary DB, file storage, atau object storage?
23. Apa batas ukuran, tipe MIME, URL, dan aturan penggantian gambar?
24. Apa perilaku saat gambar dihapus atau upload gagal?
25. Apakah delete kategori diblokir saat masih memiliki relasi obat/artikel?
26. Apakah aktivitas Admin disimpan ke `aktivitas_admin` atau hanya localStorage mock?
27. Siapa pemilik migrasi data mock ke database?
28. Siapa yang melakukan acceptance test setelah integrasi dan menyediakan bukti runtime?

## Status bukti akhir

- Seluruh entitas obat, kategori, dan edukasi: PASS untuk inspeksi file; runtime NOT VERIFIED.
- Halaman Admin dan publik terkait: PASS untuk file yang ditelusuri.
- Sumber data aktual dari kode: PASS; Admin mengarah ke query MySQL, publik masih hardcoded/mock.
- Hubungan form Admin → halaman publik: FAIL; tidak ada jalur tersambung yang terbukti.
- Status database/API: NOT VERIFIED untuk runtime; struktur dan rancangan kode tersedia, koneksi/endpoint aktif belum dibuktikan.
- Laporan audit: PASS; file ini dibuat.
- File project selain laporan: tidak diubah berdasarkan `git status` setelah pembuatan laporan.
