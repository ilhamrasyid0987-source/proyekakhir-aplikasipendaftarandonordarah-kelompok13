CREATE DATABASE IF NOT EXISTS db_donor_darah;
USE db_donor_darah;

-- 1. Tabel Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) NOT NULL,
    PASSWORD VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user' NOT NULL
);

-- 2. Tabel Stok Darah
CREATE TABLE stok_darah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    golongan_darah VARCHAR(3) UNIQUE NOT NULL,
    jumlah_kantong INT DEFAULT 0 NOT NULL
);

-- 3. Tabel Pendaftaran
CREATE TABLE pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nik VARCHAR(16) NOT NULL
    nama_lengkap VARCHAR(100) NOT NULL,
    nomor_hp VARCHAR(15) NOT NULL,
    golongan_darah_id INT NOT NULL,
    tanggal_donor DATE NOT NULL,
    status_konfirmasi ENUM('Pending', 'Disetujui', 'Ditolak') DEFAULT 'Pending' NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (golongan_darah_id) REFERENCES stok_darah(id) ON DELETE RESTRICT
);

INSERT INTO stok_darah (golongan_darah, jumlah_kantong) VALUES 
('A', 0), ('B', 0), ('AB', 0), ('O', 0);

INSERT INTO users (username, email, PASSWORD, role) VALUES
('admin', 'admin@pedulidarah.com', '$2y$10$E2zP3A.m9MhX5LzK1b4Ie.jA7Vz1P9eXg6e7Cgq9Z1aWbC5dEeFeG', 'admin');
('ilham', 'ilham@gmail.com', '$2y$12$ieVN/Dn8WLYOy0DmizDaEuxN9CuFXKzWrlmXB4Uqd1Adu/we0dYHO', 'user'),