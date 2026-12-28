<?php
// Dipakai load balancer (health check) untuk mengecek server ini masih hidup.
require __DIR__ . '/pengaturan.php';
header('Content-Type: text/plain');
echo 'OK server ' . NOMOR_SERVER;
