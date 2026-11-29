-- Database dari Praktikum 8 (jalankan hanya jika belum punya)
CREATE DATABASE IF NOT EXISTS latihan1 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE latihan1;

CREATE TABLE IF NOT EXISTS data_barang (
    id_barang  INT(11) NOT NULL AUTO_INCREMENT,
    kategori   VARCHAR(30) NOT NULL,
    nama       VARCHAR(30) NOT NULL,
    gambar     VARCHAR(100) DEFAULT NULL,
    harga_beli DECIMAL(10,0) NOT NULL,
    harga_jual DECIMAL(10,0) NOT NULL,
    stok       INT(4) DEFAULT NULL,
    PRIMARY KEY (id_barang)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data contoh (opsional)
INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok) VALUES
('Elektronik', 'Mouse Wireless', NULL, 85000, 120000, 25),
('Elektronik', 'Keyboard Mekanik', NULL, 250000, 350000, 12),
('Alat Tulis', 'Buku Tulis A5', NULL, 5000, 8000, 100);
