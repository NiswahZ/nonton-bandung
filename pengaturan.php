<?php
// Satu-satunya file yang diubah saat pindah dari laptop ke AWS.

// Nomor server: isi '1' di instance pertama, '2' di instance kedua.
// Dipakai untuk membuktikan load balancer membagi trafik.
const NOMOR_SERVER = '1';

// Alamat dan akun database.
// Di laptop (XAMPP) biarkan seperti ini.
// Di AWS: DB_HOST diisi IP private instance database, dan
// DB_USER / DB_PASS diisi akun database yang dibuat di sana.
const DB_HOST = '127.0.0.1';
const DB_NAMA = 'nonton_bandung';
const DB_USER = 'root';
const DB_PASS = '';
