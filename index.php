<?php
// Dashboard: pilih lokasi bioskop. Bisa dibuka tanpa login.
require __DIR__ . '/koneksi.php';

$semua = $db->query(
    'SELECT b.id, b.nama, b.alamat, COUNT(DISTINCT j.film_id) AS jumlah_film
     FROM bioskop b LEFT JOIN jadwal j ON j.bioskop_id = b.id
     GROUP BY b.id, b.nama, b.alamat ORDER BY b.id'
)->fetchAll();
$film = $db->query('SELECT judul, poster FROM film ORDER BY id')->fetchAll();

$judul = 'Pilih Bioskop';
require __DIR__ . '/atas.php';
?>
<h1>Mau nonton di mana?</h1>
<p>Pilih lokasi bioskop di Bandung untuk melihat jadwal hari ini, <?= tanggal_indo(date('Y-m-d')) ?>.</p>
<div class="lokasi">
    <?php foreach ($semua as $b): ?>
        <a href="bioskop.php?id=<?= (int) $b['id'] ?>">
            <h2><?= aman($b['nama']) ?></h2>
            <p><?= aman($b['alamat']) ?></p>
            <span><?= (int) $b['jumlah_film'] ?> film tayang</span>
        </a>
    <?php endforeach; ?>
</div>
<h2 class="jarak">Sedang tayang</h2>
<div class="deret-poster">
    <?php foreach ($film as $f): ?>
        <img src="poster/<?= aman($f['poster']) ?>" alt="Poster <?= aman($f['judul']) ?>">
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/bawah.php'; ?>
