-- Import file ini lewat phpMyAdmin (tab Import).
-- Kalau diimport ulang, semua data (termasuk tiket) kembali seperti awal.
CREATE DATABASE IF NOT EXISTS nonton_bandung CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nonton_bandung;

DROP TABLE IF EXISTS kursi_terjual, pesanan, jadwal, film, bioskop, anggota, users, sessions;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(20) NOT NULL,
    tugas VARCHAR(150) NOT NULL
);

CREATE TABLE bioskop (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat VARCHAR(150) NOT NULL
);

CREATE TABLE film (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    genre VARCHAR(50) NOT NULL,
    durasi INT NOT NULL,
    usia VARCHAR(10) NOT NULL,
    deskripsi TEXT NOT NULL,
    poster VARCHAR(100) NOT NULL
);

-- Jadwal berlaku setiap hari.
CREATE TABLE jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bioskop_id INT NOT NULL,
    film_id INT NOT NULL,
    studio INT NOT NULL,
    jam TIME NOT NULL,
    harga INT NOT NULL,
    FOREIGN KEY (bioskop_id) REFERENCES bioskop(id),
    FOREIGN KEY (film_id) REFERENCES film(id)
);

CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL,
    jadwal_id INT NOT NULL,
    tanggal DATE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    total INT NOT NULL,
    status VARCHAR(20) NOT NULL,
    dibuat DATETIME NOT NULL,
    FOREIGN KEY (jadwal_id) REFERENCES jadwal(id)
);

-- UNIQUE memastikan satu kursi tidak terjual dua kali.
CREATE TABLE kursi_terjual (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    jadwal_id INT NOT NULL,
    tanggal DATE NOT NULL,
    kursi VARCHAR(5) NOT NULL,
    UNIQUE (jadwal_id, tanggal, kursi),
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id)
);

-- Menyimpan status login dan pilihan kursi supaya berlaku di kedua webserver.
CREATE TABLE sessions (
    id VARCHAR(128) PRIMARY KEY,
    isi TEXT NOT NULL,
    waktu INT NOT NULL
);

-- Akun admin sengaja tidak ditulis di sini. Cara membuatnya ada di README.md.

-- Anggota kelompok.
INSERT INTO anggota (nama, nim, tugas) VALUES
('Aisyah Tiana Syifa', '102022400339', 'Infrastruktur dan load balancer'),
('Faatin Anandhiyaa Aufaa', '102022400082', 'Database server dan pemasangan web'),
('Niswah Zilfatil Jannah', '102022400097', 'Pembuatan website dan laporan');

INSERT INTO bioskop (nama, alamat) VALUES
('Paskal', 'Jl. Pasir Kaliki, Bandung'),
('TSM', 'Jl. Gatot Subroto, Bandung'),
('Summarecon Bandung', 'Gedebage, Bandung'),
('Ciwalk', 'Jl. Cihampelas, Bandung');

INSERT INTO film (judul, genre, durasi, usia, deskripsi, poster) VALUES
('Senja di Rumah Nenek', 'Drama', 108, 'SU', 'Tiga sepupu pulang ke rumah nenek untuk terakhir kali sebelum rumah itu dijual. Sambil membereskan barang, mereka menemukan cerita keluarga yang selama ini disimpan rapat.', 'senja.svg'),
('Lorong Kos Nomor 9', 'Horor', 96, '17+', 'Dina menyewa kamar kos yang harganya terlalu murah. Setiap jam dua pagi, ada yang mengetuk pintu dan memanggil nama penghuni sebelumnya.', 'kos.svg'),
('Misi Kucing Oranye', 'Animasi, Komedi', 92, 'SU', 'Seekor kucing pasar tidak sengaja direkrut jadi agen rahasia. Tugas pertamanya adalah mencari resep pindang yang dicuri dari seluruh warung di kota.', 'oranye.svg'),
('Rem Blong', 'Aksi, Komedi', 114, '13+', 'Sopir angkot, kondektur, dan enam penumpang terjebak di angkot yang tidak bisa berhenti. Mereka punya waktu satu jam sebelum jalannya habis.', 'rem.svg'),
('Surat untuk Bulan', 'Romantis', 103, '13+', 'Raka menulis surat yang tidak pernah ia kirim. Suatu hari, semua surat itu dibalas oleh seseorang yang belum pernah ia temui.', 'bulan.svg'),
('Planet Cadangan', 'Fiksi Ilmiah', 127, '13+', 'Seorang teknisi dikirim sendirian untuk memeriksa planet cadangan manusia. Sesampainya di sana, ternyata sudah ada yang menempatinya.', 'planet.svg');

INSERT INTO jadwal (bioskop_id, film_id, studio, jam, harga) VALUES
(1, 1, 1, '11:00', 45000),
(1, 1, 1, '14:15', 45000),
(1, 1, 1, '19:00', 45000),
(1, 2, 2, '13:00', 45000),
(1, 2, 2, '18:45', 45000),
(1, 2, 2, '21:15', 45000),
(1, 3, 3, '10:30', 45000),
(1, 3, 3, '13:15', 45000),
(1, 3, 3, '16:00', 45000),
(1, 5, 4, '12:15', 45000),
(1, 5, 4, '16:30', 45000),
(1, 5, 4, '20:30', 45000),
(1, 6, 5, '11:45', 45000),
(1, 6, 5, '15:30', 45000),
(1, 6, 5, '19:45', 45000),
(2, 1, 1, '13:00', 50000),
(2, 1, 1, '18:45', 50000),
(2, 1, 1, '21:15', 50000),
(2, 2, 2, '10:30', 50000),
(2, 2, 2, '13:15', 50000),
(2, 2, 2, '16:00', 50000),
(2, 4, 3, '12:15', 50000),
(2, 4, 3, '16:30', 50000),
(2, 4, 3, '20:30', 50000),
(2, 5, 4, '11:45', 50000),
(2, 5, 4, '15:30', 50000),
(2, 5, 4, '19:45', 50000),
(2, 6, 5, '11:00', 50000),
(2, 6, 5, '14:15', 50000),
(2, 6, 5, '19:00', 50000),
(3, 1, 1, '10:30', 40000),
(3, 1, 1, '13:15', 40000),
(3, 1, 1, '16:00', 40000),
(3, 3, 2, '12:15', 40000),
(3, 3, 2, '16:30', 40000),
(3, 3, 2, '20:30', 40000),
(3, 4, 3, '11:45', 40000),
(3, 4, 3, '15:30', 40000),
(3, 4, 3, '19:45', 40000),
(3, 6, 4, '11:00', 40000),
(3, 6, 4, '14:15', 40000),
(3, 6, 4, '19:00', 40000),
(4, 2, 1, '12:15', 40000),
(4, 2, 1, '16:30', 40000),
(4, 2, 1, '20:30', 40000),
(4, 3, 2, '11:45', 40000),
(4, 3, 2, '15:30', 40000),
(4, 3, 2, '19:45', 40000),
(4, 4, 3, '11:00', 40000),
(4, 4, 3, '14:15', 40000),
(4, 4, 3, '19:00', 40000),
(4, 5, 4, '13:00', 40000),
(4, 5, 4, '18:45', 40000),
(4, 5, 4, '21:15', 40000);
