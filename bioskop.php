<?php
// Daftar film yang tayang di bioskop yang dipilih.
require __DIR__ . '/koneksi.php';

$q = $db->prepare('SELECT id, nama, alamat FROM bioskop WHERE id = ?');
$q->execute([(int) ($_GET['id'] ?? 0)]);
$bioskop = $q->fetch() ?: tidak_ditemukan();

$q = $db->prepare(
    'SELECT DISTINCT f.id, f.judul, f.genre, f.durasi, f.usia, f.poster
     FROM film f JOIN jadwal j ON j.film_id = f.id
     WHERE j.bioskop_id = ? ORDER BY f.id'
);
$q->execute([$bioskop['id']]);

$judul = $bioskop['nama'];
require __DIR__ . '/atas.php';
?>
<a class="kembali" href="index.php">&larr; Ganti lokasi</a>
<h1><?= aman($bioskop['nama']) ?></h1>
<p><?= aman($bioskop['alamat']) ?></p>
<div class="film">
    <?php foreach ($q as $f): ?>
        <a href="film.php?bioskop=<?= (int) $bioskop['id'] ?>&amp;film=<?= (int) $f['id'] ?>">
            <img src="poster/<?= aman($f['poster']) ?>" alt="Poster <?= aman($f['judul']) ?>">
            <h2><?= aman($f['judul']) ?></h2>
            <p><?= aman($f['genre']) ?>, <?= (int) $f['durasi'] ?> menit, <?= aman($f['usia']) ?></p>
        </a>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/bawah.php'; ?>
