<?php
// Tiket yang dipesan dari browser ini. Kodenya dicatat di session.
require __DIR__ . '/koneksi.php';

$kode = $_SESSION['tiket'] ?? [];
// Satu tanda ? untuk setiap kode tiket.
$tanda = $kode ? implode(',', array_fill(0, count($kode), '?')) : 'NULL';

$q = $db->prepare(
    "SELECT p.kode, p.tanggal, p.nama, p.total, p.status, j.jam, j.studio,
            f.judul, f.poster, b.nama AS bioskop,
            GROUP_CONCAT(k.kursi ORDER BY k.kursi SEPARATOR ', ') AS kursi
     FROM pesanan p
     JOIN jadwal j ON j.id = p.jadwal_id
     JOIN film f ON f.id = j.film_id
     JOIN bioskop b ON b.id = j.bioskop_id
     JOIN kursi_terjual k ON k.pesanan_id = p.id
     WHERE p.kode IN ($tanda)
     GROUP BY p.id, p.kode, p.tanggal, p.nama, p.total, p.status, j.jam, j.studio,
              f.judul, f.poster, b.nama
     ORDER BY p.id DESC"
);
$q->execute($kode);
$semua = $q->fetchAll();

$judul = 'Tiket Saya';
require __DIR__ . '/atas.php';
?>
<h1>Tiket Saya</h1>
<?php if (isset($_GET['baru'])): ?><p class="berhasil" role="status">Pembayaran berhasil (simulasi). Tiketmu sudah tersimpan.</p><?php endif; ?>
<?php if (!$semua): ?><p>Belum ada tiket. <a href="index.php">Pilih bioskop dulu</a>.</p><?php endif; ?>
<?php foreach ($semua as $t): ?>
    <article class="tiket">
        <img src="poster/<?= aman($t['poster']) ?>" alt="">
        <div class="tiket-isi">
            <h2><?= aman($t['judul']) ?></h2>
            <p><?= aman($t['bioskop']) ?>, studio <?= (int) $t['studio'] ?></p>
            <p><?= tanggal_indo($t['tanggal']) ?>, jam <?= aman(substr($t['jam'], 0, 5)) ?></p>
            <p>Atas nama <?= aman($t['nama']) ?></p>
        </div>
        <div class="tiket-kode">
            <p>Kursi</p><strong><?= aman($t['kursi']) ?></strong>
            <p><?= aman($t['kode']) ?></p>
            <p><?= rupiah($t['total']) ?>, <?= aman($t['status']) ?></p>
        </div>
    </article>
<?php endforeach; ?>
<?php require __DIR__ . '/bawah.php'; ?>
