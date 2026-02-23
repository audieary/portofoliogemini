-- Skema Database Portfolio Tanpa Foto Profil
DROP DATABASE IF EXISTS portofolio_db;
CREATE DATABASE portofolio_db;
USE portofolio_db;

CREATE TABLE profile (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(255) NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') DEFAULT 'Laki-laki',
    asal_sekolah VARCHAR(255),
    deskripsi TEXT,
    email VARCHAR(255),
    instagram VARCHAR(255)
);

CREATE TABLE keahlian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_keahlian VARCHAR(255) NOT NULL
);

CREATE TABLE hobi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_hobi VARCHAR(255) NOT NULL
);
