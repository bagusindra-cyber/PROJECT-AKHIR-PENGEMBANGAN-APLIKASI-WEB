-- Database Sistem Pencatatan Keuangan (2 role: admin/user)
CREATE DATABASE IF NOT EXISTS db_keuangan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_keuangan;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS tb_transaksi;
DROP TABLE IF EXISTS tb_kategori;
DROP TABLE IF EXISTS tb_user;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE tb_user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;

CREATE TABLE tb_kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(50) NOT NULL,
  jenis ENUM('pemasukan','pengeluaran') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE tb_transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE NOT NULL,
  kategori_id INT NOT NULL,
  user_id INT NOT NULL,
  jenis ENUM('pemasukan','pengeluaran') NOT NULL,
  jumlah DECIMAL(12,2) NOT NULL CHECK (jumlah > 0),
  keterangan VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_transaksi_kategori FOREIGN KEY (kategori_id) REFERENCES tb_kategori(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_transaksi_user FOREIGN KEY (user_id) REFERENCES tb_user(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Akun demo: admin/admin123 dan user/user123
INSERT INTO tb_user (username,password,nama,role) VALUES
('admin','$2y$12$d3VUT9SUjahv8UBHYzCzJ.BHgQgrlNe2oIPw2OE0M3K6PCxMj.dzu','Ahmad Bagus Indra Permadi','admin'),
('user','$2y$12$912bkA4QCZFC/fNzaLiZy.58X6gg2oWih60nNHPQTlVg/6265gR3S','Anggota Demo','user');
INSERT INTO tb_kategori (nama_kategori,jenis) VALUES
('Gaji','pemasukan'),('Bonus','pemasukan'),('Makan','pengeluaran'),('Transportasi','pengeluaran'),('Tagihan','pengeluaran');
INSERT INTO tb_transaksi (tanggal,kategori_id,user_id,jenis,jumlah,keterangan) VALUES
(CURDATE(),1,1,'pemasukan',3500000,'Gaji bulan berjalan'),
(CURDATE(),3,1,'pengeluaran',50000,'Makan siang'),
(CURDATE(),4,1,'pengeluaran',20000,'Ongkos transportasi'),
(CURDATE(),1,2,'pemasukan',1500000,'Contoh pemasukan user'),
(CURDATE(),3,2,'pengeluaran',25000,'Contoh pengeluaran user');
