# Panduan GitHub Kelompok KenalObat

## 1. Tentang Project

KenalObat adalah website informasi dan edukasi obat yang dikembangkan untuk memenuhi tugas UAS Pemrograman Web Dasar.

**Teknologi yang digunakan:**
- Frontend: HTML, CSS, JavaScript, Bootstrap 5
- Backend: PHP Native (tanpa framework backend)
- Database: MySQL / MariaDB
- Server lokal: XAMPP
- Editor: Visual Studio Code
- Version Control: GitHub Desktop

## 2. Pembagian Branch

| Branch | Tanggung Jawab |
|---|---|
| main | Kode utama project |
| frontend-home | Halaman beranda |
| frontend-obat | Halaman informasi dan detail obat |
| frontend-edukasi-admin | Halaman edukasi dan tampilan admin |
| backend-auth | Login, session, dan logout admin |
| backend-obat | CRUD data obat |
| backend-edukasi | Backend kategori dan edukasi |
| database-schema | Struktur database MySQL |
| integrasi-project | Pengelolaan dan integrasi project |

Tim UI/UX mengelola desain melalui Figma.

## 3. Cara Mengambil Project

Bagi anggota yang baru bergabung:

1. Terima undangan repository GitHub.
2. Buka GitHub Desktop.
3. Pilih File → Clone Repository.
4. Pilih repository KenalObat.
5. Tentukan lokasi penyimpanan project.
6. Klik Clone.

Disarankan menyimpan project di folder `htdocs` XAMPP masing-masing agar dapat dijalankan melalui localhost.

Jangan melakukan Clone ke dalam folder project KenalObat lain yang sudah ada.

## 4. Cara Memulai Pekerjaan

1. Buka GitHub Desktop.
2. Pilih repository KenalObat.
3. Klik Fetch origin.
4. Pilih Current Branch.
5. Pilih branch sesuai pembagian tugas.
6. Klik Pull origin jika tersedia.
7. Buka project di VS Code.
8. Mulai mengerjakan file sesuai tanggung jawab.

Jangan langsung mengerjakan kode pada branch `main`.

## 5. Cara Menyimpan Pekerjaan

Setelah selesai mengerjakan fitur:

1. Simpan seluruh file di VS Code.
2. Buka GitHub Desktop.
3. Periksa file pada tab Changes.
4. Isi Summary dengan penjelasan perubahan.
5. Klik Commit to nama-branch.
6. Klik Push origin.

Contoh pesan commit:

- `feat: membuat tampilan beranda`
- `feat: menambahkan login admin`
- `feat: membuat CRUD obat`
- `fix: memperbaiki error pencarian`
- `docs: memperbarui dokumentasi`

## 6. Cara Mengirim Hasil Pekerjaan

Setelah kode berhasil di-Push:

1. Buka GitHub Desktop.
2. Pilih Branch → Create Pull Request.
3. Pastikan base adalah `main`.
4. Pastikan compare adalah branch pekerjaan.
5. Isi judul dan deskripsi perubahan.
6. Klik Create Pull Request.
7. Beri tahu pengelola GitHub untuk pemeriksaan.

Anggota tidak boleh langsung melakukan Merge tanpa koordinasi.

## 7. Aturan Kolaborasi

1. Jangan langsung mengubah branch `main`.
2. Gunakan branch sesuai tugas masing-masing.
3. Jangan menghapus file milik anggota lain tanpa koordinasi.
4. Jangan mengunggah password, file `.env`, atau konfigurasi rahasia.
5. Jangan menggunakan Force Push tanpa persetujuan pengelola GitHub.
6. Periksa perubahan sebelum Commit.
7. Jika mengedit file yang sama, lakukan koordinasi terlebih dahulu.
8. Selalu melakukan Fetch dan Pull sebelum melanjutkan pekerjaan pada branch yang sama.
9. Gunakan Pull Request untuk mengirim perubahan ke `main`.
10. Seluruh anggota wajib mengikuti perkembangan project.

## 8. Tugas Pengelola GitHub

Pengelola GitHub bertanggung jawab untuk:

- Mengatur struktur folder dan file project.
- Membuat serta mengelola branch.
- Memeriksa Pull Request.
- Memastikan perubahan sesuai pembagian tugas.
- Mengoordinasikan penyelesaian konflik kode.
- Melakukan Merge setelah perubahan diperiksa.
- Menjaga repository tetap rapi dan terorganisir.

## 9. Pengujian Website

Seluruh anggota kelompok bertanggung jawab melakukan pengujian sesuai fitur yang dikembangkan.

Jika ditemukan error, laporkan kepada anggota yang bertanggung jawab atau buat GitHub Issue agar dapat ditindaklanjuti.

## 10. Catatan Penting

- Selalu berkoordinasi sebelum mengubah file bersama.
- Jangan melakukan Merge jika masih terdapat konflik.
- Branch utama harus tetap stabil.
- Semua fitur yang telah digabungkan ke `main` harus diuji kembali.
- Ikuti desain Figma dan pembagian tugas yang sudah disepakati.