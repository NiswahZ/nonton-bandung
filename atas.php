<?php // Bagian atas halaman, dipakai bersama. Variabel $judul diisi di tiap halaman. ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= aman($judul) ?> - Nonton Bandung</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <a class="merek" href="index.php">Nonton Bandung</a>
    <div class="tautan">
        <a href="index.php">Bioskop</a>
        <a href="tiket.php">Tiket Saya</a>
        <a href="anggota.php">Data Anggota</a>
        <?php if (isset($_SESSION['username'])): ?>
            <a href="pesanan.php">Semua Pesanan</a>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
    </div>
</nav>
<main>
