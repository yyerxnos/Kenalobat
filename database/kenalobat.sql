
-- =========================================================
-- DATABASE PROJECT KELOMPOK KENALOBAT
-- Website Informasi dan Edukasi Obat
-- Teknologi: PHP Native, MySQL, HTML, CSS, JavaScript
-- =========================================================

CREATE DATABASE IF NOT EXISTS kenalobat_demo
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE kenalobat_demo;


-- =========================================================
-- 1. TABEL ADMINS
-- Menyimpan akun administrator website
-- =========================================================

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_admin VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- =========================================================
-- 2. TABEL KATEGORI OBAT
-- Mengelompokkan informasi obat
-- =========================================================

CREATE TABLE IF NOT EXISTS kategori_obat (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(110) NOT NULL UNIQUE,
    deskripsi TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- =========================================================
-- 3. TABEL OBAT
-- Menyimpan informasi lengkap obat
-- =========================================================

CREATE TABLE IF NOT EXISTS obat (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT UNSIGNED NOT NULL,
    nama_obat VARCHAR(150) NOT NULL,
    slug VARCHAR(170) NOT NULL UNIQUE,
    deskripsi_singkat VARCHAR(500) NOT NULL,
    deskripsi_obat TEXT DEFAULT NULL,
    gambar_obat VARCHAR(255) DEFAULT NULL,
    foto_blob MEDIUMBLOB DEFAULT NULL,
    zat_aktif VARCHAR(150) NOT NULL,
    dosis_atau_kekuatan VARCHAR(150) NOT NULL,
    manfaat_obat TEXT NOT NULL,
    aturan_pakai TEXT NOT NULL,
    efek_samping TEXT NOT NULL,
    peringatan_obat TEXT NOT NULL,
    peringatan_ibu_hamil TEXT DEFAULT NULL,
    sumber_informasi TEXT DEFAULT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    jumlah_dilihat INT UNSIGNED NOT NULL DEFAULT 0,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_obat_nama (nama_obat),
    INDEX idx_obat_kategori (kategori_id),
    INDEX idx_obat_created (created_at),
    INDEX idx_obat_featured (is_featured),

    CONSTRAINT fk_obat_kategori
        FOREIGN KEY (kategori_id)
        REFERENCES kategori_obat(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;


-- =========================================================
-- 4. TABEL KATEGORI ARTIKEL
-- Mengelompokkan artikel edukasi
-- =========================================================

CREATE TABLE IF NOT EXISTS kategori_artikel (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(110) NOT NULL UNIQUE,
    deskripsi TEXT DEFAULT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- =========================================================
-- 5. TABEL ARTIKEL EDUKASI
-- Menyimpan artikel informasi dan edukasi obat
-- =========================================================

CREATE TABLE IF NOT EXISTS artikel_edukasi (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kategori_artikel_id INT UNSIGNED NOT NULL,
    judul_artikel VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    deskripsi_singkat VARCHAR(500) NOT NULL,
    isi_artikel MEDIUMTEXT NOT NULL,
    sumber_informasi TEXT DEFAULT NULL,
    gambar_thumbnail VARCHAR(255) DEFAULT NULL,
    foto_blob MEDIUMBLOB DEFAULT NULL,
    tanggal_publikasi DATE NOT NULL,
    published_at DATETIME DEFAULT NULL,
    waktu_baca TINYINT UNSIGNED NOT NULL DEFAULT 1,
    status_publikasi ENUM('draft', 'published')
        NOT NULL DEFAULT 'draft',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_artikel_judul (judul_artikel),
    INDEX idx_artikel_kategori (kategori_artikel_id),
    INDEX idx_artikel_publikasi (
        status_publikasi,
        tanggal_publikasi
    ),
    INDEX idx_artikel_featured (is_featured),

    CONSTRAINT fk_artikel_kategori
        FOREIGN KEY (kategori_artikel_id)
        REFERENCES kategori_artikel(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;


-- =========================================================
-- 6. TABEL AKTIVITAS ADMIN
-- Menyimpan aktivitas pengelolaan website
-- Untuk kebutuhan dashboard admin
-- =========================================================

CREATE TABLE IF NOT EXISTS aktivitas_admin (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT UNSIGNED DEFAULT NULL,
    tipe VARCHAR(50) NOT NULL,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_aktivitas_created (created_at),
    INDEX idx_aktivitas_tipe (tipe),

    CONSTRAINT fk_aktivitas_admin
        FOREIGN KEY (admin_id)
        REFERENCES admins(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;


-- =========================================================
-- 7. DATA AWAL KATEGORI OBAT
-- Mengikuti kategori pada mockData.js
-- =========================================================

INSERT IGNORE INTO kategori_obat
(nama_kategori, slug, deskripsi)
VALUES
(
    'Analgesik',
    'analgesik',
    'Kategori obat pereda nyeri dan demam.'
),
(
    'Antibiotik',
    'antibiotik',
    'Kategori obat untuk mengatasi infeksi bakteri.'
),
(
    'Antihistamin',
    'antihistamin',
    'Kategori obat untuk membantu meredakan gejala alergi.'
),
(
    'Rehidrasi',
    'rehidrasi',
    'Kategori produk untuk membantu mengganti cairan dan elektrolit tubuh.'
);


-- =========================================================
-- 8. DATA AWAL KATEGORI ARTIKEL
-- Mengikuti kategori pada mockData.js
-- =========================================================

INSERT IGNORE INTO kategori_artikel
(nama_kategori, slug, deskripsi)
VALUES
(
    'Edukasi Obat',
    'edukasi-obat',
    'Artikel mengenai penggunaan dan pemahaman obat.'
),
(
    'Keamanan Obat',
    'keamanan-obat',
    'Artikel mengenai keamanan penggunaan obat.'
),
(
    'Tips Sehat',
    'tips-sehat',
    'Artikel mengenai tips dan informasi kesehatan.'
);

CREATE TABLE IF NOT EXISTS masukan_pengunjung (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) DEFAULT NULL,
    email VARCHAR(254) DEFAULT NULL,
    kategori ENUM('kritik', 'saran', 'pengalaman') NOT NULL,
    pesan TEXT NOT NULL,
    status ENUM('Baru', 'Dibaca', 'Ditindaklanjuti', 'Selesai', 'Diarsipkan')
        NOT NULL DEFAULT 'Baru',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TRIGGER IF NOT EXISTS ko_aktivitas_obat_baru
AFTER INSERT ON obat
FOR EACH ROW
INSERT INTO aktivitas_admin (tipe, judul, deskripsi)
VALUES ('obat_baru', 'Obat baru ditambahkan', NEW.nama_obat);

CREATE TRIGGER IF NOT EXISTS ko_aktivitas_kategori_baru
AFTER INSERT ON kategori_obat
FOR EACH ROW
INSERT INTO aktivitas_admin (tipe, judul, deskripsi)
VALUES ('kategori_baru', 'Kategori baru ditambahkan', NEW.nama_kategori);

CREATE TRIGGER IF NOT EXISTS ko_aktivitas_artikel_baru
AFTER INSERT ON artikel_edukasi
FOR EACH ROW
INSERT INTO aktivitas_admin (tipe, judul, deskripsi)
VALUES ('artikel_baru', 'Artikel edukasi ditambahkan', NEW.judul_artikel);


-- =========================================================
-- SELESAI
-- DATABASE KENALOBAT SIAP UNTUK INTEGRASI BACKEND
-- =========================================================
