-- ============================================
-- Database Posyandu Kita - Sistem Antrean Digital
-- ============================================

CREATE DATABASE IF NOT EXISTS `posyandu_kita` 
  DEFAULT CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci;

USE `posyandu_kita`;

-- --------------------------------------------
-- Tabel Users (Admin Login)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Tabel Antrian
-- Status: menunggu, dilayani, selesai, dilewati
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS `antrian` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nomor_antrian` INT NOT NULL,
    `nama_peserta` VARCHAR(100) DEFAULT NULL,
    `is_prioritas` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('menunggu', 'dilayani', 'selesai', 'dilewati') NOT NULL DEFAULT 'menunggu',
    `waktu_daftar` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `waktu_panggil` TIMESTAMP NULL DEFAULT NULL,
    `waktu_selesai` TIMESTAMP NULL DEFAULT NULL,
    `tanggal` DATE NOT NULL,
    INDEX `idx_status` (`status`),
    INDEX `idx_tanggal` (`tanggal`),
    UNIQUE KEY `unik_nomor_per_hari` (`nomor_antrian`, `tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Tabel Pengaturan (Key-Value)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS `pengaturan` (
    `kunci` VARCHAR(50) PRIMARY KEY,
    `nilai` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Data Awal
-- --------------------------------------------

-- Admin default (password: admin123)
INSERT INTO `users` (`username`, `password`, `nama_lengkap`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Posyandu');

-- Pengaturan default
INSERT INTO `pengaturan` (`kunci`, `nilai`) VALUES
('estimasi_waktu_per_orang', '3'),
('nama_posyandu', 'Posyandu Kita'),
('nama_klinik', 'Klinik Kesehatan Utama'),
('jam_operasional', '08.00 - 16.00 WIB');
