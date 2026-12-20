CREATE DATABASE IF NOT EXISTS db_pmb;
USE db_pmb;

CREATE TABLE pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_pendaftaran VARCHAR(20) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    jenis_lengkap VARCHAR(15) NOT NULL,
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