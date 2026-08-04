-- =============================================
-- FUTSAL JAYA - Database Schema
-- Sistem Reservasi Lapangan Futsal
-- =============================================

CREATE DATABASE IF NOT EXISTS futsal_jaya;
USE futsal_jaya;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id_admin INT(5) AUTO_INCREMENT PRIMARY KEY,
    nama_admin VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id_pelanggan INT(5) AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Lapangan
CREATE TABLE IF NOT EXISTS lapangan (
    id_lapangan INT(5) AUTO_INCREMENT PRIMARY KEY,
    nama_lapangan VARCHAR(50) NOT NULL,
    tipe_lapangan VARCHAR(50) NOT NULL DEFAULT 'Sintetis',
    harga_per_jam_siang DECIMAL(10,0) NOT NULL DEFAULT 100000,
    harga_per_jam_malam DECIMAL(10,0) NOT NULL DEFAULT 150000,
    status_aktif ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    deskripsi TEXT NULL,
    gambar VARCHAR(255) NULL
) ENGINE=InnoDB;

-- Tabel Reservasi
CREATE TABLE IF NOT EXISTS reservasi (
    id_reservasi INT(15) AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT(5) NOT NULL,
    id_lapangan INT(5) NOT NULL,
    id_admin INT(5) NULL,
    tanggal_main DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    total_harga DECIMAL(10,0) NOT NULL,
    status_reservasi ENUM('menunggu', 'dikonfirmasi', 'dibatalkan', 'selesai') DEFAULT 'menunggu',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE CASCADE,
    FOREIGN KEY (id_lapangan) REFERENCES lapangan(id_lapangan) ON DELETE CASCADE,
    FOREIGN KEY (id_admin) REFERENCES admin(id_admin) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel Pembayaran
CREATE TABLE IF NOT EXISTS pembayaran (
    id_pembayaran INT(12) AUTO_INCREMENT PRIMARY KEY,
    id_reservasi INT(15) NOT NULL,
    metode_pembayaran VARCHAR(30) NOT NULL DEFAULT 'Transfer Bank',
    jenis_bayar ENUM('DP', 'Lunas') DEFAULT 'Lunas',
    jumlah_bayar DECIMAL(10,2) NOT NULL,
    status_pembayaran ENUM('menunggu', 'terverifikasi', 'ditolak') DEFAULT 'menunggu',
    bukti_transfer VARCHAR(255) NULL,
    waktu_bayar DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_reservasi) REFERENCES reservasi(id_reservasi) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- DATA AWAL (SEED)
-- =============================================

-- Admin default (password: admin123)
INSERT INTO admin (nama_admin, username, password) VALUES
('Super Admin', 'admin', '$2y$10$tmgQS9L4EnGTbbvgb4CfB.NluSGGdKkdAqbyw6al6C1wrKCIZsEXe');

-- Data Lapangan
INSERT INTO lapangan (nama_lapangan, tipe_lapangan, harga_per_jam_siang, harga_per_jam_malam, status_aktif, deskripsi) VALUES
('Lapangan A', 'Vinyl Pro', 120000, 180000, 'aktif', 'Lapangan premium dengan lantai vinyl profesional. Cocok untuk turnamen dan latihan intensif.'),
('Lapangan B', 'Sintetis', 100000, 150000, 'aktif', 'Lapangan dengan rumput sintetis berkualitas tinggi. Nyaman dan aman untuk semua pemain.'),
('Lapangan C', 'Interlock', 80000, 120000, 'aktif', 'Lapangan dengan lantai interlock yang tahan lama. Pilihan ekonomis dengan kualitas baik.');

-- Data Pelanggan contoh (password: user123)
INSERT INTO pelanggan (nama, no_hp, email, password) VALUES
('Budi Santoso', '081234567890', 'budi@email.com', '$2y$10$wYdkmfQeLgjJAq5N3U7Yy.qJLVkPQUg1RocDyjbkfHVbtjzz5I8mO'),
('Andi Pratama', '081298765432', 'andi@email.com', '$2y$10$wYdkmfQeLgjJAq5N3U7Yy.qJLVkPQUg1RocDyjbkfHVbtjzz5I8mO');

-- Data Reservasi contoh
INSERT INTO reservasi (id_pelanggan, id_lapangan, tanggal_main, jam_mulai, jam_selesai, total_harga, status_reservasi) VALUES
(1, 1, CURDATE(), '18:00:00', '20:00:00', 360000, 'menunggu'),
(2, 2, CURDATE(), '20:00:00', '22:00:00', 300000, 'dikonfirmasi'),
(1, 3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00', '11:00:00', 160000, 'menunggu');

-- Data Pembayaran contoh
INSERT INTO pembayaran (id_reservasi, metode_pembayaran, jenis_bayar, jumlah_bayar, status_pembayaran) VALUES
(1, 'Transfer BCA', 'Lunas', 360000.00, 'menunggu'),
(2, 'Transfer Mandiri', 'DP', 150000.00, 'terverifikasi');
