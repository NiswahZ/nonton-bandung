<?php
// Deskripsi film dan pilihan jam tayang hari ini.
require __DIR__ . '/koneksi.php';

$bioskop_id = (int) ($_GET['bioskop'] ?? 0);
$film_id = (int) ($_GET['film'] ?? 0);

$q = $db->prepare('SELECT * FROM film WHERE id = ?');
$q->execute([$film_id]);
$film = $q->fetch() ?: tidak_ditemukan();

$q = $db->prepare('SELECT nama FROM bioskop WHERE id = ?');
$q->execute([$bioskop_id]);
$nama_bioskop = $q->fetchColumn() ?: tidak_ditemukan();

$q = $db->prepare('SELECT id, studio, jam, harga FROM jadwal WHERE bioskop_id = ? AND film_id = ? ORDER BY jam');
$q->execute([$bioskop_id, $film_id]);
$jadwal = $q->fetchAll();

$judul = $film['judul'];
require __DIR__ . '/atas.php';
?>
<a class="kembali" href="bioskop.php?id=<?= $bioskop_id ?>">&larr; Film lain di <?= aman($nama_bioskop) ?></a>
<div class="detail">
    <img src="poster/<?= aman($film['poster']) ?>" alt="Poster <?= aman($film['judul']) ?>">
    <div>
        <h1><?= aman($film['judul']) ?></h1>
        <p><?= aman($film['genre']) ?>, <?= (int) $film['durasi'] ?> menit, <?= aman($film['usia']) ?></p>
        <p class="deskripsi"><?= aman($film['deskripsi']) ?></p>
        <h2>Pilih jam</h2>
        <p><?= aman($nama_bioskop) ?>, <?= tanggal_indo(date('Y-m-d')) ?></p>
        <?php if (!$jadwal): ?><p>Film ini tidak tayang di sini hari ini.</p><?php endif; ?>
        <div class="jam">
            <?php foreach ($jadwal as $j): ?>
                <a href="kursi.php?jadwal=<?= (int) $j['id'] ?>">
                    <strong><?= aman(substr($j['jam'], 0, 5)) ?></strong>
                    <span>Studio <?= (int) $j['studio'] ?></span>
                    <span><?= rupiah($j['harga']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/bawah.php'; ?>
