-- Migrasi pencatatan aktivitas admin dari MySQL Trigger ke PHP.
-- Jalankan pada database lama setelah backup dan update kode PHP.
-- Hentikan penambahan data selama proses migrasi.

DROP TRIGGER IF EXISTS ko_aktivitas_obat_baru;
DROP TRIGGER IF EXISTS ko_aktivitas_kategori_baru;
DROP TRIGGER IF EXISTS ko_aktivitas_artikel_baru;
