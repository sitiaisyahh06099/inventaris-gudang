-- =====================================================
-- Database Sistem Inventaris Gudang
-- Cara import: buka phpMyAdmin -> Import -> pilih file ini
-- =====================================================

CREATE DATABASE IF NOT EXISTS db_web_inventaris;
USE db_web_inventaris;

-- hapus tabel lama dulu kalau ada, biar aman di-import ulang
DROP TABLE IF EXISTS transaksi_keluar;
DROP TABLE IF EXISTS transaksi_masuk;
DROP TABLE IF EXISTS barang;
DROP TABLE IF EXISTS supplier;
DROP TABLE IF EXISTS users;

-- Tabel users (admin & staff)
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(100),
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255),
  role ENUM('admin', 'staff'),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel barang
CREATE TABLE barang (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kode_barang VARCHAR(20) UNIQUE,
  nama_barang VARCHAR(100),
  kategori VARCHAR(50),
  satuan VARCHAR(20),
  stok INT DEFAULT 0,
  harga DECIMAL(12,2),
  foto VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel supplier (buat dropdown di form barang masuk)
CREATE TABLE supplier (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama_supplier VARCHAR(100),
  kontak VARCHAR(50),
  alamat TEXT
);

-- Tabel transaksi masuk
CREATE TABLE transaksi_masuk (
  id INT PRIMARY KEY AUTO_INCREMENT,
  barang_id INT,
  supplier_id INT,
  user_id INT,
  jumlah INT,
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (barang_id) REFERENCES barang(id),
  FOREIGN KEY (supplier_id) REFERENCES supplier(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tabel transaksi keluar
CREATE TABLE transaksi_keluar (
  id INT PRIMARY KEY AUTO_INCREMENT,
  barang_id INT,
  user_id INT,
  jumlah INT,
  keterangan VARCHAR(255),
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (barang_id) REFERENCES barang(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- =====================================================
-- Data awal
-- =====================================================

-- Akun login (password admin: admin123, password staff: staff123)
INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$6F0NtaCALb4Q6X/UrYNzfOVp4lwmeBmWiA5atONfMHvu9ypYPMcja', 'admin'),
('Budi Santoso', 'budi', '$2y$10$HKcWUVjdhDlu4JEna/nbIuzvnf2dS7k31lVRh2oeT0g6YglBxIlBW', 'staff');

-- Supplier dummy biar dropdown barang masuk ada isinya
INSERT INTO supplier (nama_supplier, kontak, alamat) VALUES
('PT Sumber Makmur', '081234567890', 'Jl. Raya Industri No. 12, Jakarta'),
('CV Berkah Jaya', '082198765432', 'Jl. Melati No. 5, Bandung'),
('UD Maju Bersama', '085712345678', 'Jl. Pahlawan No. 88, Surabaya');

-- Contoh data barang biar tabel nggak kosong
INSERT INTO barang (kode_barang, nama_barang, kategori, satuan, stok, harga, foto) VALUES
('BRG001', 'Kertas A4 70gsm', 'ATK', 'rim', 25, 45000, 'kertas_a4.png'),
('BRG002', 'Pulpen Standard AE7', 'ATK', 'pcs', 100, 2500, 'pulpen_ae7.png'),
('BRG003', 'Lakban Coklat 2 inch', 'Packing', 'pcs', 8, 12000, 'lakban_coklat.png'),
('BRG004', 'Kardus Box Sedang', 'Packing', 'pcs', 50, 5000, 'kardus_box.png'),
('BRG005', 'Tinta Printer Epson 664 Hitam', 'ATK', 'botol', 5, 95000, 'tinta_epson.png');
