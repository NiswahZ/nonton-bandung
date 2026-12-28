<?php
// Pilih kursi. Setelah lanjut, pilihan disimpan sementara di session.
require __DIR__ . '/koneksi.php';

const BARIS = ['A', 'B', 'C', 'D', 'E', 'F'];
const KURSI_PER_BARIS = 8;
const MAKS_KURSI = 6;

$jadwal = ambil_jadwal($db, (int) ($_GET['jadwal'] ?? 0)) ?: tidak_ditemukan();
$tanggal = date('Y-m-d');
$terisi = kursi_terisi($db, $jadwal['id'], $tanggal);

$pesan = isset($_GET['bentrok']) ? 'Kursi yang kamu pilih baru saja dibeli orang lain. Pilih kursi lain, ya.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $semua_kursi = [];
    foreach (BARIS as $b) {
        for ($n = 1; $n <= KURSI_PER_BARIS; $n++) {
            $semua_kursi[] = $b . $n;
        }
    }
    // Hanya terima kursi yang memang ada di studio.
    $dipilih = array_values(array_intersect($semua_kursi, (array) ($_POST['kursi'] ?? [])));

    if (!$dipilih) {
        $pesan = 'Pilih minimal 1 kursi dulu.';
    } elseif (count($dipilih) > MAKS_KURSI) {
        $pesan = 'Maksimal ' . MAKS_KURSI . ' kursi dalam satu pesanan.';
    } elseif (array_intersect($dipilih, $terisi)) {
        $pesan = 'Ada kursi yang sudah terisi. Pilih kursi lain, ya.';
    } else {
        $_SESSION['pilihan'] = [
            'jadwal' => $jadwal['id'],
            'tanggal' => $tanggal,
            'kursi' => $dipilih,
        ];
        header('Location: bayar.php');
        exit;
    }
}

$judul = 'Pilih Kursi';
require __DIR__ . '/atas.php';
?>
<a class="kembali" href="film.php?bioskop=<?= (int) $jadwal['bioskop_id'] ?>&amp;film=<?= (int) $jadwal['film_id'] ?>">&larr; Ganti jam</a>
<h1>Pilih kursi</h1>
<p><?= aman($jadwal['judul']) ?>, <?= aman($jadwal['bioskop']) ?>, studio <?= (int) $jadwal['studio'] ?>, jam <?= aman(substr($jadwal['jam'], 0, 5)) ?></p>
<?php if ($pesan !== ''): ?><p class="salah" role="alert"><?= aman($pesan) ?></p><?php endif; ?>

<form method="post" action="kursi.php?jadwal=<?= (int) $jadwal['id'] ?>" id="form-kursi"
      data-harga="<?= (int) $jadwal['harga'] ?>" data-maks="<?= MAKS_KURSI ?>">
    <div class="studio">
        <div class="layar">Layar</div>
        <?php foreach (BARIS as $b): ?>
            <div class="baris">
                <?php for ($n = 1; $n <= KURSI_PER_BARIS; $n++): $k = $b . $n; ?>
                    <label class="kursi">
                        <input type="checkbox" name="kursi[]" value="<?= $k ?>" <?= in_array($k, $terisi, true) ? 'disabled' : '' ?>>
                        <span><?= $k ?></span>
                    </label>
                <?php endfor; ?>
            </div>
        <?php endforeach; ?>
        <p class="keterangan"><i></i> Kosong <i class="pilih"></i> Pilihanmu <i class="isi"></i> Terisi</p>
    </div>
    <div class="ringkas">
        <p id="hitung" aria-live="polite">Belum ada kursi dipilih</p>
        <button type="submit">Lanjut</button>
    </div>
</form>
<script>
// Menghitung total harga dan membatasi jumlah kursi saat dipilih.
const form = document.getElementById('form-kursi');
const maks = Number(form.dataset.maks);
function hitung() {
    const kotak = [...form.querySelectorAll('input[type=checkbox]')];
    const dipilih = kotak.filter(k => k.checked);
    kotak.forEach(k => {
        if (k.hasAttribute('data-terisi')) return;
        k.disabled = !k.checked && dipilih.length >= maks;
    });
    document.getElementById('hitung').textContent = dipilih.length
        ? dipilih.map(k => k.value).join(', ') + ' = Rp' + (dipilih.length * form.dataset.harga).toLocaleString('id-ID')
        : 'Belum ada kursi dipilih';
}
form.querySelectorAll('input:disabled').forEach(k => k.setAttribute('data-terisi', ''));
form.addEventListener('change', hitung);
window.addEventListener('pageshow', hitung);
</script>
<?php require __DIR__ . '/bawah.php'; ?>
