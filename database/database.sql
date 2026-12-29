-- Skema database Aplikasi Catatan Keuangan Pribadi
CREATE DATABASE IF NOT EXISTS dompetku;
USE dompetku;

-- Hapus tabel lama jika ada agar struktur database bersih
DROP TABLE IF EXISTS praktikan;
DROP TABLE IF EXISTS anggaran;
DROP TABLE IF EXISTS tabungan;

-- Tabel akun pengguna untuk login dan pemisahan data per akun
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Tabel transaksi keuangan pribadi (kode transaksi unik per masing-masing user)
CREATE TABLE IF NOT EXISTS transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  kode_transaksi VARCHAR(30) NOT NULL,
  tanggal DATE NOT NULL,
  keterangan VARCHAR(150) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  jenis ENUM('Pemasukan', 'Pengeluaran') NOT NULL,
  nominal BIGINT UNSIGNED NOT NULL,
  UNIQUE KEY unik_user_kode (user_id, kode_transaksi),
  CONSTRAINT fk_transaksi_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel daftar kategori per akun (agar kategori baru tersimpan di dropdown)
CREATE TABLE IF NOT EXISTS kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  nama_kategori VARCHAR(50) NOT NULL,
  UNIQUE KEY unik_user_nama_kat (user_id, nama_kategori),
  CONSTRAINT fk_kategori_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Akun contoh (username: admin, password: admin123)
INSERT IGNORE INTO users (id, username, password) VALUES
(1, 'admin', '$2y$10$Vjfd50HfxdfAas0uotJHXeKGHl5s0Ivs539RJNc84nsw1IqdxwT1S');

-- Data contoh transaksi awal untuk akun admin (6 bulan terakhir s/d Desember 2026)
INSERT IGNORE INTO transaksi (user_id, kode_transaksi, tanggal, keterangan, kategori, jenis, nominal) VALUES
(1, 'TRX-001', '2026-07-02', 'Uang Saku Bulanan', 'Uang Saku', 'Pemasukan', 1500000),
(1, 'TRX-002', '2026-07-06', 'Top Up Kartu KRL Commuter Line', 'Transportasi', 'Pengeluaran', 100000),
(1, 'TRX-003', '2026-07-14', 'Makan Harian Warteg & Kopi Kos', 'Makan & Minum', 'Pengeluaran', 340000),
(1, 'TRX-004', '2026-07-22', 'Paket Kuota Internet & Listrik Kos', 'Tagihan', 'Pengeluaran', 195000),
(1, 'TRX-005', '2026-08-01', 'Uang Saku Bulanan', 'Uang Saku', 'Pemasukan', 1500000),
(1, 'TRX-006', '2026-08-08', 'Tiket Kereta KRL & Ojol Kampus', 'Transportasi', 'Pengeluaran', 135000),
(1, 'TRX-007', '2026-08-17', 'Makan Kantin & Jajan Kampus', 'Makan & Minum', 'Pengeluaran', 385000),
(1, 'TRX-008', '2026-08-25', 'Beli Buku Catatan & Alat Tulis Kuliah', 'Kuliah & Praktikum', 'Pengeluaran', 95000),
(1, 'TRX-009', '2026-09-01', 'Uang Saku Bulanan', 'Uang Saku', 'Pemasukan', 1500000),
(1, 'TRX-010', '2026-09-05', 'Isi Saldo KMT Kereta Commuter Line', 'Transportasi', 'Pengeluaran', 150000),
(1, 'TRX-011', '2026-09-15', 'Makan Siang Kantin & Stok Kos', 'Makan & Minum', 'Pengeluaran', 410000),
(1, 'TRX-012', '2026-09-21', 'Print Modul Praktikum & Fotokopi', 'Kuliah & Praktikum', 'Pengeluaran', 85000),
(1, 'TRX-013', '2026-10-01', 'Uang Saku Bulanan', 'Uang Saku', 'Pemasukan', 1500000),
(1, 'TRX-014', '2026-10-10', 'Bonus Proyek Desain Web Kecil', 'Gaji / Bonus', 'Pemasukan', 350000),
(1, 'TRX-015', '2026-10-14', 'Makan Siang & Minum Kopi Kampus', 'Makan & Minum', 'Pengeluaran', 405000),
(1, 'TRX-016', '2026-10-19', 'Top Up Kartu Kereta KRL Bulanan', 'Transportasi', 'Pengeluaran', 140000),
(1, 'TRX-017', '2026-10-26', 'Beli Kaos & Perlengkapan Kos', 'Belanja', 'Pengeluaran', 145000),
(1, 'TRX-018', '2026-11-01', 'Uang Saku Bulanan', 'Uang Saku', 'Pemasukan', 1600000),
(1, 'TRX-019', '2026-11-07', 'Top Up KMT Kereta Commuter Line', 'Transportasi', 'Pengeluaran', 130000),
(1, 'TRX-020', '2026-11-16', 'Makan Harian & Ngopi Bareng Teman', 'Makan & Minum', 'Pengeluaran', 370000),
(1, 'TRX-021', '2026-11-24', 'Kuota Internet & Iuran Listrik Kos', 'Tagihan', 'Pengeluaran', 185000),
(1, 'TRX-022', '2026-11-27', 'Print Laporan UTS & Jilid Tugas', 'Kuliah & Praktikum', 'Pengeluaran', 55000),
(1, 'TRX-023', '2026-12-01', 'Uang Saku Bulanan', 'Uang Saku', 'Pemasukan', 1600000),
(1, 'TRX-024', '2026-12-02', 'Top Up Kartu Kereta Commuter Line', 'Transportasi', 'Pengeluaran', 100000),
(1, 'TRX-025', '2026-12-04', 'Makan Siang Warteg & Es Teh', 'Makan & Minum', 'Pengeluaran', 25000),
(1, 'TRX-026', '2026-12-06', 'Paket Kuota Internet Bulanan', 'Tagihan', 'Pengeluaran', 110000),
(1, 'TRX-027', '2026-12-09', 'Print Modul & Tugas Praktikum', 'Kuliah & Praktikum', 'Pengeluaran', 35000),
(1, 'TRX-028', '2026-12-11', 'Makan Bareng Kelompok Kuliah', 'Makan & Minum', 'Pengeluaran', 65000),
(1, 'TRX-029', '2026-12-14', 'Bonus Bantu Website Teman', 'Gaji / Bonus', 'Pemasukan', 400000),
(1, 'TRX-030', '2026-12-16', 'Tiket Kereta KRL & Ojol Stasiun', 'Transportasi', 'Pengeluaran', 35000),
(1, 'TRX-031', '2026-12-18', 'Stok Mie, Telur & Kopi Sachet Kos', 'Makan & Minum', 'Pengeluaran', 85000),
(1, 'TRX-032', '2026-12-20', 'Nonton Bioskop & Camilan Weekend', 'Hiburan', 'Pengeluaran', 75000),
(1, 'TRX-033', '2026-12-21', 'Iuran Listrik & Galon Air Kos', 'Tagihan', 'Pengeluaran', 90000),
(1, 'TRX-034', '2026-12-23', 'Makan Ayam Geprek & Minum Kantin', 'Makan & Minum', 'Pengeluaran', 32000),
(1, 'TRX-035', '2026-12-25', 'Beli Flashdisk & Kertas Print Laporan', 'Kuliah & Praktikum', 'Pengeluaran', 85000),
(1, 'TRX-036', '2026-12-26', 'Makan Siang Nasi Padang & Kopi', 'Makan & Minum', 'Pengeluaran', 43000),
(1, 'TRX-037', '2026-12-27', 'Isi Saldo KRL Commuter Line', 'Transportasi', 'Pengeluaran', 50000);

-- Data contoh kategori default untuk akun admin
INSERT IGNORE INTO kategori (user_id, nama_kategori) VALUES
(1, 'Makan & Minum'),
(1, 'Transportasi'),
(1, 'Kuliah & Praktikum'),
(1, 'Belanja'),
(1, 'Hiburan'),
(1, 'Tagihan'),
(1, 'Uang Saku'),
(1, 'Gaji / Bonus');
