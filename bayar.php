<?php
// Isi data pemesan, lalu bayar (simulasi). Pesanan disimpan ke database.
require __DIR__ . '/koneksi.php';

$pilihan = $_SESSION['pilihan'] ?? null;
if (!$pilihan) {
    header('Location: tiket.php');
    exit;
}

$jadwal = ambil_jadwal($db, (int) $pilihan['jadwal']) ?: tidak_ditemukan();
$total = count($pilihan['kursi']) * $jadwal['harga'];
$isi = ['nama' => '', 'email' => '', 'telepon' => ''];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($isi as $kolom => $_) {
        $isi[$kolom] = trim((string) ($_POST[$kolom] ?? ''));
    }

    if ($isi['nama'] === '' || mb_strlen_aman($isi['nama']) > 100) {
        $pesan = 'Nama wajib diisi, maksimal 100 huruf.';
    } elseif (!filter_var($isi['email'], FILTER_VALIDATE_EMAIL) || strlen($isi['email']) > 100) {
        $pesan = 'Email belum benar. Contoh: nama@contoh.com';
    } elseif (!preg_match('/^(\+62|0)[0-9]{8,13}$/', $isi['telepon'])) {
        $pesan = 'Nomor telepon belum benar. Tulis angka saja, contoh: 081234567890';
    } else {
        $kode = 'NB-' . strtoupper(bin2hex(random_bytes(4)));

        // Transaksi: semua tersimpan, atau tidak sama sekali.
        $db->beginTransaction();
        try {
            $q = $db->prepare(
                'INSERT INTO pesanan (kode, jadwal_id, tanggal, nama, email, telepon, total, status, dibuat)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $q->execute([
                $kode, $jadwal['id'], $pilihan['tanggal'],
                $isi['nama'], $isi['email'], $isi['telepon'], $total, 'Lunas', date('Y-m-d H:i:s'),
            ]);
            $id = $db->lastInsertId();

            // Kursi yang sama di jadwal yang sama ditolak oleh database (UNIQUE),
            // jadi satu kursi tidak mungkin terjual ke dua orang.
            $q = $db->prepare('INSERT INTO kursi_terjual (pesanan_id, jadwal_id, tanggal, kursi) VALUES (?, ?, ?, ?)');
            foreach ($pilihan['kursi'] as $kursi) {
                $q->execute([$id, $jadwal['id'], $pilihan['tanggal'], $kursi]);
            }
            $db->commit();
        } catch (PDOException $e) {
            $db->rollBack();
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            unset($_SESSION['pilihan']);
            header('Location: kursi.php?jadwal=' . (int) $jadwal['id'] . '&bentrok=1');
            exit;
        }
        unset($_SESSION['pilihan']);
        $_SESSION['tiket'][] = $kode; // supaya muncul di Tiket Saya
        header('Location: tiket.php?baru=' . $kode);
        exit;
    }
}

// Menghitung jumlah huruf tanpa butuh ekstensi tambahan di server.
function mb_strlen_aman(string $teks): int
{
    return (int) preg_match_all('/./us', $teks);
}

$judul = 'Pembayaran';
require __DIR__ . '/atas.php';
?>
<a class="kembali" href="kursi.php?jadwal=<?= (int) $jadwal['id'] ?>">&larr; Ganti kursi</a>
<h1>Data pemesan</h1>
<?php if ($pesan !== ''): ?><p class="salah" role="alert"><?= aman($pesan) ?></p><?php endif; ?>
<div class="dua-kolom">
    <form method="post" class="kotak">
        <label for="nama">Nama</label>
        <input id="nama" name="nama" value="<?= aman($isi['nama']) ?>" maxlength="100" autocomplete="name" required>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= aman($isi['email']) ?>" maxlength="100" autocomplete="email" required>
        <label for="telepon">No. telepon</label>
        <input id="telepon" name="telepon" type="tel" value="<?= aman($isi['telepon']) ?>" pattern="(\+62|0)[0-9]{8,13}" title="Angka saja, contoh: 081234567890" autocomplete="tel" required>
        <button type="submit">Bayar sekarang</button>
        <p class="kecil">Simulasi, tidak ada uang yang dibayarkan. Gunakan data contoh, bukan data pribadi asli.</p>
    </form>
    <section class="kotak">
        <h2><?= aman($jadwal['judul']) ?></h2>
        <dl>
            <dt>Bioskop</dt><dd><?= aman($jadwal['bioskop']) ?></dd>
            <dt>Tanggal</dt><dd><?= tanggal_indo($pilihan['tanggal']) ?></dd>
            <dt>Jam</dt><dd><?= aman(substr($jadwal['jam'], 0, 5)) ?></dd>
            <dt>Studio</dt><dd><?= aman(str_replace('Studio ', '', $jadwal['studio'])) ?></dd>
            <dt>Kursi</dt><dd><?= aman(implode(', ', $pilihan['kursi'])) ?></dd>
            <dt>Harga</dt><dd><?= count($pilihan['kursi']) ?> x <?= rupiah($jadwal['harga']) ?></dd>
            <dt class="total">Total</dt><dd class="total"><?= rupiah($total) ?></dd>
        </dl>
    </section>
</div>
<?php require __DIR__ . '/bawah.php'; ?>
