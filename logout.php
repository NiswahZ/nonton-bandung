<?php
// Mengeluarkan admin, lalu kembali ke dashboard. Tiket di browser ini tidak ikut hilang.
require __DIR__ . '/koneksi.php';
unset($_SESSION['username']);
session_regenerate_id(true);
header('Location: index.php');
