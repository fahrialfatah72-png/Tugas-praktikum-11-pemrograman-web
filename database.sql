-- Database untuk Lab10Web (Praktikum 10 + 11)
-- Jalankan di phpMyAdmin atau MySQL CLI

CREATE DATABASE IF NOT EXISTS lab10web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab10web;

-- Tabel users (sudah termasuk password_hash & role untuk Praktikum 11)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel artikel (dari Praktikum 10)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh data artikel
INSERT INTO artikel (judul, isi) VALUES
('Selamat Datang di Lab10Web', 'Ini adalah artikel contoh. Silakan login untuk menambah, mengubah, atau menghapus artikel.'),
('Tentang Praktikum 11', 'Praktikum 11 membahas autentikasi, session, password hashing, dan pembatasan akses berdasarkan role.');

-- Catatan:
-- Setelah register, password akan tersimpan sebagai hash.
-- Untuk membuat user jadi admin (opsional):
-- UPDATE users SET role = 'admin' WHERE email = 'emailkamu@example.com';
