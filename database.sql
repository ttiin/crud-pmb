CREATE DATABASE IF NOT EXISTS db_pmb;
USE db_pmb;

CREATE TABLE pendaftar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_pendaftaran VARCHAR(20) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    jenis_kelamin VARCHAR(15) NOT NULL,
    tempat_lahir VARCHAR(50) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    asal_sekolah VARCHAR(100) NOT NULL,
    pilihan_prodi VARCHAR(50) NOT NULL,
    status VARCHAR(15) NOT NULL DEFAULT 'menunggu',
    tanggal_daftar DATE NOT NULL
);

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$QwcWfcQ6KJtPNSGAynmJxuiFmYixit0MURhGboHaSwnG52FUB1xQq');