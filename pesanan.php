<?php
// Daftar semua pesanan dari kedua server. Khusus admin.
require __DIR__ . '/koneksi.php';
wajib_login();

$semua = $db->query(
    "SELECT p.kode, p.nama, p.tanggal, p.total, p.status, j.jam, f.judul, b.nama AS bioskop,
            GROUP_CONCAT(k.kursi ORDER BY k.kursi SEPARATOR ', ') AS kursi
     FROM pesanan p
     JOIN jadwal j ON j.id = p.jadwal_id
     JOIN film f ON f.id = j.film_id
     JOIN bioskop b ON b.id = j.bioskop_id
     JOIN kursi_terjual k ON k.pesanan_id = p.id
     GROUP BY p.id, p.kode, p.nama, p.tanggal, p.total, p.status, j.jam, f.judul, b.nama
     ORDER BY p.id DESC"
)->fetchAll();

$judul = 'Semua Pesanan';
require __DIR__ . '/atas.php';
?>
<h1>Semua Pesanan</h1>
<?php if (!$semua): ?><p>Belum ada pesanan.</p><?php else: ?>
<div class="gulung">
<table>
    <thead><tr><th>Kode</th><th>Pemesan</th><th>Film</th><th>Jadwal</th><th>Kursi</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($semua as $p): ?>
        <tr>
            <td><?= aman($p['kode']) ?></td>
            <td><?= aman($p['nama']) ?></td>
            <td><?= aman($p['judul']) ?></td>
            <td><?= aman($p['bioskop']) ?>, <?= tanggal_indo($p['tanggal']) ?>, <?= aman(substr($p['jam'], 0, 5)) ?></td>
            <td><?= aman($p['kursi']) ?></td>
            <td><?= rupiah($p['total']) ?></td>
            <td><?= aman($p['status']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/bawah.php'; ?>
