-- =====================================================
-- Migrasi: tambah kolom foto ke tabel barang
-- Jalankan ini kalau database "db_web_inventaris" udah ada
-- dan nggak mau import ulang database.sql dari awal.
-- Cara pakai: buka phpMyAdmin -> pilih db_web_inventaris -> tab SQL -> paste isi file ini -> Go
-- =====================================================

USE db_web_inventaris;

ALTER TABLE barang ADD COLUMN foto VARCHAR(255) DEFAULT NULL AFTER harga;

-- pasangin foto contoh ke 5 data awal (kalau kode barangnya masih sama)
UPDATE barang SET foto = 'kertas_a4.png' WHERE kode_barang = 'BRG001';
UPDATE barang SET foto = 'pulpen_ae7.png' WHERE kode_barang = 'BRG002';
UPDATE barang SET foto = 'lakban_coklat.png' WHERE kode_barang = 'BRG003';
UPDATE barang SET foto = 'kardus_box.png' WHERE kode_barang = 'BRG004';
UPDATE barang SET foto = 'tinta_epson.png' WHERE kode_barang = 'BRG005';
