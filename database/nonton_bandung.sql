-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 30 Des 2026 pada 07.13
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nonton_bandung`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota`
--

CREATE TABLE `anggota` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nim` varchar(30) NOT NULL,
  `tugas` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`id`, `nama`, `nim`, `tugas`) VALUES
(1, 'Aisyah Tiana Syifa', '102022400339', 'Infrastruktur, Webserver, dan Load Balancer'),
(2, 'Faatin Anandhiyaa Aufaa', '102022400082', 'Database Server'),
(3, 'Niswah Zilfatil Jannah', '102022400097', 'Application Web');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bioskop`
--

CREATE TABLE `bioskop` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bioskop`
--

INSERT INTO `bioskop` (`id`, `nama`, `alamat`) VALUES
(1, 'CGV 23 Paskal', '23 Paskal Shopping Center, Jl. Pasir Kaliki No. 25-27, Bandung'),
(2, 'TSM XXI', 'Trans Studio Mall, Jl. Gatot Subroto No. 289, Bandung'),
(3, 'Summarecon Mall Bandung XXI', 'Summarecon Mall Bandung, Jl. Bulevar Barat No. 75-89, Bandung'),
(4, 'Ciwalk XXI', 'Cihampelas Walk, Jl. Cihampelas No. 160, Bandung'),
(5, 'CGV Paris Van Java', 'Paris Van Java Mall, Jl. Sukajadi No. 137-139, Bandung'),
(6, 'CGV BEC Mall', 'Bandung Electronic Center, Jl. Purnawarman No. 7-11, Bandung'),
(7, 'Braga XXI', 'Braga City Walk, Jl. Braga No. 99-101, Bandung'),
(8, 'Empire XXI', 'Bandung Indah Plaza, Jl. Merdeka No. 56, Bandung'),
(9, 'Festival Citylink XXI', 'Festival Citylink, Jl. Peta No. 241, Bandung'),
(10, 'CGV Metro Indah Mall', 'Metro Indah Mall, Jl. Soekarno Hatta No. 590, Bandung');

-- --------------------------------------------------------

--
-- Struktur dari tabel `film`
--

CREATE TABLE `film` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `genre` varchar(100) DEFAULT NULL,
  `durasi` int(11) DEFAULT NULL,
  `usia` varchar(20) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `film`
--

INSERT INTO `film` (`id`, `judul`, `genre`, `durasi`, `usia`, `deskripsi`, `poster`) VALUES
(1, 'Narnia: The Magician\'s Nephew', 'Fantasy', 115, 'SU', 'Petualangan dua sahabat, Digory Kirke dan Polly Plummer, melintasi dimensi menggunakan cincin ajaib hingga menyaksikan terciptanya Narnia.', 'narnia.svg'),
(2, 'Avatar: Fire and Ash', 'Sci-Fi', 195, '13+', 'Jake Sully dan keluarganya menghadapi ancaman baru di Pandora dari kelompok Na\'vi yang memiliki hubungan dengan api dan abu.', 'avatar.svg'),
(3, 'Dune: Part Three', 'Sci-Fi', 140, '13+', 'Kelanjutan perjalanan Paul Atreides dalam menghadapi kekuasaan, takdir, dan konflik di planet Arrakis.', 'dune.svg'),
(4, 'Jumanji: Open World', 'Adventure', 120, '13+', 'Petualangan sekelompok pemain yang terjebak dalam dunia permainan penuh tantangan dan kejutan.', 'jumanji.svg'),
(5, 'The Beekeeper 2', 'Action', 110, '17+', 'Seorang mantan agen kembali menghadapi jaringan kejahatan berbahaya dalam misi balas dendam.', 'beekeeper.svg'),
(6, 'Barbie', 'Comedy', 114, '13+', 'Barbie menjalani perjalanan keluar dari Barbieland untuk menemukan jati diri dan memahami kehidupan di dunia nyata.', 'barbie.svg'),
(7, 'Spider-Man: No Way Home', 'Action', 148, '13+', 'Peter Parker meminta bantuan Doctor Strange untuk mengembalikan identitas rahasianya, tetapi sebuah kesalahan membuka kekacauan multiverse.', 'spiderman.svg'),
(8, 'Obsession', 'Thriller', 105, '17+', 'Sebuah keinginan yang tampak sederhana berubah menjadi kejadian mengerikan yang membawa konsekuensi tak terduga.', 'obsession.svg'),
(9, 'Alice in Wonderland', 'Fantasy', 108, 'SU', 'Alice memasuki dunia ajaib Wonderland dan bertemu berbagai makhluk unik dalam petualangan yang tidak terlupakan.', 'alice.svg'),
(10, 'The Furious', 'Action', 115, '17+', 'Seorang pria berjuang menghadapi kelompok kriminal berbahaya demi menyelamatkan orang yang dicintainya.', 'furious.svg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `bioskop_id` int(11) NOT NULL,
  `film_id` int(11) NOT NULL,
  `studio` varchar(50) NOT NULL,
  `jam` time NOT NULL,
  `harga` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`id`, `bioskop_id`, `film_id`, `studio`, `jam`, `harga`) VALUES
(1, 1, 1, 'Studio 1', '10:00:00', 50000.00),
(2, 1, 2, 'Studio 2', '13:00:00', 50000.00),
(3, 1, 3, 'Studio 3', '16:00:00', 50000.00),
(4, 2, 4, 'Studio 1', '10:00:00', 45000.00),
(5, 2, 5, 'Studio 2', '13:00:00', 45000.00),
(6, 2, 6, 'Studio 3', '16:00:00', 45000.00),
(7, 3, 7, 'Studio 1', '10:00:00', 50000.00),
(8, 3, 8, 'Studio 2', '13:00:00', 50000.00),
(9, 3, 9, 'Studio 3', '16:00:00', 50000.00),
(10, 4, 10, 'Studio 1', '10:00:00', 45000.00),
(11, 4, 1, 'Studio 2', '13:00:00', 45000.00),
(12, 4, 2, 'Studio 3', '16:00:00', 45000.00),
(13, 5, 3, 'Studio 1', '10:00:00', 50000.00),
(14, 5, 4, 'Studio 2', '13:00:00', 50000.00),
(15, 5, 5, 'Studio 3', '16:00:00', 50000.00),
(16, 6, 6, 'Studio 1', '10:00:00', 40000.00),
(17, 6, 7, 'Studio 2', '13:00:00', 40000.00),
(18, 6, 8, 'Studio 3', '16:00:00', 40000.00),
(19, 7, 9, 'Studio 1', '10:00:00', 40000.00),
(20, 7, 10, 'Studio 2', '13:00:00', 40000.00),
(21, 7, 1, 'Studio 3', '16:00:00', 40000.00),
(22, 8, 2, 'Studio 1', '10:00:00', 45000.00),
(23, 8, 3, 'Studio 2', '13:00:00', 45000.00),
(24, 8, 4, 'Studio 3', '16:00:00', 45000.00),
(25, 9, 5, 'Studio 1', '10:00:00', 40000.00),
(26, 9, 6, 'Studio 2', '13:00:00', 40000.00),
(27, 9, 7, 'Studio 3', '16:00:00', 40000.00),
(28, 10, 8, 'Studio 1', '10:00:00', 40000.00),
(29, 10, 9, 'Studio 2', '13:00:00', 40000.00),
(30, 10, 10, 'Studio 3', '16:00:00', 40000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kursi_terjual`
--

CREATE TABLE `kursi_terjual` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `jadwal_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `kursi` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `kode` varchar(50) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `jadwal_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `status` varchar(30) NOT NULL,
  `dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(128) NOT NULL,
  `isi` mediumtext NOT NULL,
  `waktu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `bioskop`
--
ALTER TABLE `bioskop`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bioskop_id` (`bioskop_id`),
  ADD KEY `film_id` (`film_id`);

--
-- Indeks untuk tabel `kursi_terjual`
--
ALTER TABLE `kursi_terjual`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unik_kursi` (`jadwal_id`,`tanggal`,`kursi`),
  ADD KEY `pesanan_id` (`pesanan_id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`),
  ADD KEY `jadwal_id` (`jadwal_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `bioskop`
--
ALTER TABLE `bioskop`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `film`
--
ALTER TABLE `film`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `kursi_terjual`
--
ALTER TABLE `kursi_terjual`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`bioskop_id`) REFERENCES `bioskop` (`id`),
  ADD CONSTRAINT `jadwal_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `film` (`id`);

--
-- Ketidakleluasaan untuk tabel `kursi_terjual`
--
ALTER TABLE `kursi_terjual`
  ADD CONSTRAINT `kursi_terjual_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`),
  ADD CONSTRAINT `kursi_terjual_ibfk_2` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`);

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
