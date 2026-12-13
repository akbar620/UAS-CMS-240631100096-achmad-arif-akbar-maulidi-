CREATE DATABASE IF NOT EXISTS db_dompet;
USE db_dompet;

CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    jenis ENUM('pemasukan','pengeluaran') NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    keterangan VARCHAR(150) NOT NULL,
    nominal INT UNSIGNED NOT NULL
);

INSERT INTO transaksi (tanggal, jenis, kategori, keterangan, nominal) VALUES
('2026-12-01', 'pemasukan', 'Kiriman', 'Kiriman bulanan', 1500000),
('2026-12-02', 'pengeluaran', 'Kos', 'Bayar kos', 500000),
('2026-12-03', 'pengeluaran', 'Makan', 'Makan di kantin', 15000),
('2026-12-05', 'pengeluaran', 'Kuliah', 'Cetak tugas', 12000);
