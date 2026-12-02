-- database.sql : skema dan data contoh Praktikum 10 (PHP OOP dan Framework Modular)
-- Jalankan lewat phpMyAdmin (tab SQL) atau: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS latihan_oop
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

-- Tabel untuk Latihan 3 (class Database) dan bagian 6 (integrasi Form + Database)
CREATE TABLE IF NOT EXISTS users (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nama  VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Tabel untuk Tugas Integrasi Utama (module/artikel) dan Pengayaan D (module/kategori)
CREATE TABLE IF NOT EXISTS kategori (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS artikel (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    judul       VARCHAR(150) NOT NULL,
    kategori_id INT NULL,
    status      ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    tag         VARCHAR(255) NOT NULL DEFAULT '',
    isi         TEXT NOT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id)
        REFERENCES kategori(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Data contoh (opsional)
INSERT IGNORE INTO users (nama, email) VALUES
  ('Alice', 'alice@example.com'),
  ('Budi',  'budi@example.com');

INSERT IGNORE INTO kategori (nama) VALUES
  ('Pemrograman'), ('Basis Data'), ('Jaringan');

INSERT INTO artikel (judul, kategori_id, status, tag, isi)
SELECT 'Mengenal OOP pada PHP', k.id, 'publish', 'PHP,OOP',
       'OOP menyusun program berdasarkan object yang memiliki property dan method.'
FROM kategori k WHERE k.nama = 'Pemrograman'
  AND NOT EXISTS (SELECT 1 FROM artikel WHERE judul = 'Mengenal OOP pada PHP');
