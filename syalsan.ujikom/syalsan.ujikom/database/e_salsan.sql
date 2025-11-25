-- Database E-Salsan
-- Buat database
CREATE DATABASE IF NOT EXISTS e_salsan;
USE e_salsan;

SET FOREIGN_KEY_CHECKS = 0;

-- Drop tables jika sudah ada (untuk reset)
DROP TABLE IF EXISTS notifikasi;
DROP TABLE IF EXISTS komentar;
DROP TABLE IF EXISTS log_aktivitas;
DROP TABLE IF EXISTS likes;
DROP TABLE IF EXISTS artikel;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS user;

-- Tabel user untuk menyimpan data login (Admin, Guru, Siswa)
CREATE TABLE user (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel kategori untuk tema/kategori mading
CREATE TABLE kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel artikel untuk konten artikel utama
CREATE TABLE artikel (
    id_artikel INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    tanggal DATE NOT NULL,
    id_user INT NOT NULL,
    id_kategori INT NOT NULL,
    foto VARCHAR(255),
    status ENUM('draft', 'published', 'rejected') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE CASCADE
);

-- Tabel like untuk data pengguna yang memberi suka
CREATE TABLE likes (
    id_like INT PRIMARY KEY AUTO_INCREMENT,
    id_artikel INT NOT NULL,
    id_user INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_artikel) REFERENCES artikel(id_artikel) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE,
    UNIQUE KEY unique_like (id_artikel, id_user)
);

-- Tabel log_aktivitas untuk audit aktivitas (opsional)
CREATE TABLE log_aktivitas (
    id_log INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT NOT NULL,
    aksi VARCHAR(255) NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE
);

-- Insert data default
-- Admin default
INSERT INTO user (nama, username, password, role) VALUES 
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Guru Contoh', 'guru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru'),
('Siswa Contoh', 'siswa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa');

-- Kategori default
INSERT INTO kategori (nama_kategori) VALUES 
('Prestasi'),
('Opini'),
('Kegiatan'),
('Informasi Sekolah'),
('Olahraga'),
('Seni dan Budaya');

-- Tabel komentar untuk sistem komentar artikel
CREATE TABLE komentar (
    id_komentar INT PRIMARY KEY AUTO_INCREMENT,
    id_artikel INT NOT NULL,
    id_user INT NOT NULL,
    isi_komentar TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_artikel) REFERENCES artikel(id_artikel) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE
);

-- Tabel notifikasi untuk sistem notifikasi
CREATE TABLE notifikasi (
    id_notifikasi INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT NOT NULL,
    judul VARCHAR(255) NOT NULL,
    pesan TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE
);

-- Artikel contoh
INSERT INTO artikel (judul, isi, tanggal, id_user, id_kategori, status) VALUES 
('Selamat Datang di E-Salsan SMK', 'Selamat datang di platform E-Salsan digital SMK Bakti Nusantara. Platform ini memungkinkan siswa dan guru untuk berbagi informasi, prestasi, dan kegiatan sekolah secara digital.', CURDATE(), 1, 4, 'published');

SET FOREIGN_KEY_CHECKS = 1;