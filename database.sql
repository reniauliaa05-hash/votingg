-- Database Aplikasi Voting Kakang Senduk Ponorogo
-- Import file ini melalui phpMyAdmin atau MySQL.
CREATE DATABASE IF NOT EXISTS db_voting_kakang_senduk
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_voting_kakang_senduk;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    no_hp VARCHAR(25) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','pemilih') NOT NULL DEFAULT 'pemilih',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kontestan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor_peserta VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kategori ENUM('Kakang','Senduk') NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    asal_instansi VARCHAR(150) DEFAULT NULL,
    visi TEXT DEFAULT NULL,
    misi TEXT DEFAULT NULL,
    deskripsi TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_kontestan_kategori (kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS periode_voting (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_periode VARCHAR(150) NOT NULL,
    tanggal_mulai DATETIME NOT NULL,
    tanggal_selesai DATETIME NOT NULL,
    status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Nonaktif',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_periode_status (status, tanggal_mulai, tanggal_selesai)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS voting (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    kontestan_id INT UNSIGNED NOT NULL,
    kategori ENUM('Kakang','Senduk') NOT NULL,
    periode_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT unik_voting_per_pemilih
      UNIQUE (user_id, kategori, periode_id),
    CONSTRAINT fk_voting_user
      FOREIGN KEY (user_id) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_voting_kontestan
      FOREIGN KEY (kontestan_id) REFERENCES kontestan(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_voting_periode
      FOREIGN KEY (periode_id) REFERENCES periode_voting(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_voting_periode_kategori (periode_id, kategori),
    INDEX idx_voting_kontestan (kontestan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Buat periode contoh. Aktifkan dari menu Admin > Periode Voting
-- setelah tanggal mulai dan selesai disesuaikan.
INSERT INTO periode_voting
    (nama_periode, tanggal_mulai, tanggal_selesai, status)
SELECT
    'Pemilihan Kakang Senduk Ponorogo 2026',
    NOW(),
    DATE_ADD(NOW(), INTERVAL 30 DAY),
    'Aktif'
WHERE NOT EXISTS (SELECT 1 FROM periode_voting);
