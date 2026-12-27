-- Aman diimpor di database kosong maupun database Tugas 2 (data lama tidak dihapus)
CREATE DATABASE IF NOT EXISTS db_sparepart CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_sparepart;

CREATE TABLE IF NOT EXISTS owner (
  id_owner INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(30) NOT NULL,
  email VARCHAR(50) NOT NULL UNIQUE,
  google_id VARCHAR(50) DEFAULT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sparepart (
  id_sparepart VARCHAR(50) PRIMARY KEY,
  id_kategori INT NOT NULL,
  nama_sparepart VARCHAR(100) NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  stok_minimum INT NOT NULL DEFAULT 0,
  harga DECIMAL(15,2) NOT NULL,
  FOREIGN KEY (id_kategori) REFERENCES kategori (id_kategori)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS faktur (
  no_faktur VARCHAR(30) PRIMARY KEY,
  id_owner INT NOT NULL,
  tanggal DATE NOT NULL,
  nama_toko_pembeli VARCHAR(100) NOT NULL,
  subtotal DECIMAL(15,2) NOT NULL DEFAULT 0,
  diskon DECIMAL(15,2) NOT NULL DEFAULT 0,
  total DECIMAL(15,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_owner) REFERENCES owner (id_owner)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_faktur (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  no_faktur VARCHAR(30) NOT NULL,
  id_sparepart VARCHAR(50) NOT NULL,
  jumlah INT NOT NULL,
  harga_satuan DECIMAL(15,2) NOT NULL,
  FOREIGN KEY (no_faktur) REFERENCES faktur (no_faktur) ON DELETE CASCADE,
  FOREIGN KEY (id_sparepart) REFERENCES sparepart (id_sparepart)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS mutasi_stok (
  id_mutasi INT AUTO_INCREMENT PRIMARY KEY,
  id_sparepart VARCHAR(50) NOT NULL,
  id_owner INT NOT NULL,
  jenis_mutasi ENUM('masuk','keluar','penyesuaian') NOT NULL,
  jumlah INT NOT NULL,
  keterangan VARCHAR(255) DEFAULT NULL,
  tanggal DATE NOT NULL,
  FOREIGN KEY (id_sparepart) REFERENCES sparepart (id_sparepart),
  FOREIGN KEY (id_owner) REFERENCES owner (id_owner)
) ENGINE=InnoDB;
