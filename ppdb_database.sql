-- Database: ppdb
CREATE DATABASE IF NOT EXISTS ppdb;
USE ppdb;

-- Table: pendaftar
CREATE TABLE pendaftar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100),
    nisn VARCHAR(20),
    jenis_kelamin ENUM('Laki-laki', 'Perempuan'),
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    alamat TEXT,
    asal_sekolah VARCHAR(100),
    no_hp VARCHAR(20),
    email VARCHAR(100),
    foto VARCHAR(255),
    nilai_un VARCHAR(10),
    nilai_us VARCHAR(10),
    nilai_rata FLOAT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: admin
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Insert default admin user (password: admin123)
INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$jfJBB86ydFdimC4KVaJ.y.d0cS40uIVBBzellk0q4fRGzbPhgI4ia');