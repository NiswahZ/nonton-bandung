<?php
// Data anggota kelompok, diambil dari tabel anggota.
require __DIR__ . '/koneksi.php';

$semua = $db->query('SELECT nama, nim, tugas FROM anggota ORDER BY id')->fetchAll();

$judul = 'Data Anggota';
require __DIR__ . '/atas.php';
?>
<h1>Data Anggota</h1>
<div class="gulung">
<table>
    <thead><tr><th>No</th><th>Nama</th><th>NIM</th><th>Tugas</th></tr></thead>
    <tbody>
    <?php foreach ($semua as $i => $a): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= aman($a['nama']) ?></td>
            <td><?= aman($a['nim']) ?></td>
            <td><?= aman($a['tugas']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/bawah.php'; ?>
