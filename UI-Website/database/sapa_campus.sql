CREATE DATABASE IF NOT EXISTS sapa_campus;

USE sapa_campus;

-- TABEL USERS
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'mahasiswa') NOT NULL
);

-- TABEL KATEGORI
CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

-- TABEL PENGADUAN
CREATE TABLE pengaduan (
    id_pengaduan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_kategori INT NOT NULL,
    nomor_tiket VARCHAR(50) NOT NULL UNIQUE,
    judul VARCHAR(150) NOT NULL,
    isi_pengaduan TEXT NOT NULL,
    status ENUM(
        'Menunggu',
        'Diverifikasi',
        'Diproses',
        'Selesai',
        'Ditolak'
    ) DEFAULT 'Menunggu',
    tanggal_pengaduan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

-- TABEL TANGGAPAN
CREATE TABLE tanggapan (
    id_tanggapan INT AUTO_INCREMENT PRIMARY KEY,
    id_pengaduan INT NOT NULL,
    id_user INT NOT NULL,
    isi_tanggapan TEXT NOT NULL,
    tanggal_tanggapan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_pengaduan)
        REFERENCES pengaduan(id_pengaduan),

    FOREIGN KEY (id_user)
        REFERENCES users(id_user)
);

-- DATA KATEGORI AWAL
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Akademik', 'Pengaduan terkait proses pembelajaran dan kegiatan akademik.'),
('Dosen', 'Pengaduan terkait pelayanan dan kinerja dosen.'),
('Fasilitas', 'Pengaduan terkait fasilitas kampus.'),
('Pelayanan Kampus', 'Pengaduan terkait pelayanan administrasi kampus.'),
('Aspirasi', 'Usulan dan saran untuk meningkatkan kualitas kampus.');
