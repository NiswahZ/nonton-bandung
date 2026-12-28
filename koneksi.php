<?php
// Dipanggil di setiap halaman: menyambung ke database dan memulai session.
require __DIR__ . '/pengaturan.php';
date_default_timezone_set('Asia/Jakarta');

try {
    $db = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAMA . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Tidak bisa terhubung ke database. Cek MySQL sudah menyala, database sudah diimport, dan isi pengaturan.php sudah benar.');
}

// Session (pilihan kursi, tiket pembeli, dan login admin) disimpan di database, bukan di
// masing-masing server. Jadi saat load balancer memindahkan user dari
// server 1 ke server 2, pesanannya tidak hilang.
class SessionDatabase implements SessionHandlerInterface
{
    public function __construct(private PDO $db) {}

    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string|false
    {
        $q = $this->db->prepare('SELECT isi FROM sessions WHERE id = ?');
        $q->execute([$id]);
        return (string) $q->fetchColumn();
    }

    public function write(string $id, string $data): bool
    {
        $q = $this->db->prepare('REPLACE INTO sessions (id, isi, waktu) VALUES (?, ?, ?)');
        return $q->execute([$id, $data, time()]);
    }

    public function destroy(string $id): bool
    {
        return $this->db->prepare('DELETE FROM sessions WHERE id = ?')->execute([$id]);
    }

    public function gc(int $umur): int|false
    {
        $q = $this->db->prepare('DELETE FROM sessions WHERE waktu < ?');
        $q->execute([time() - $umur]);
        return $q->rowCount();
    }
}

session_set_save_handler(new SessionDatabase($db), true);
ini_set('session.gc_maxlifetime', '604800'); // disimpan 7 hari
session_set_cookie_params(['lifetime' => 604800, 'httponly' => true, 'samesite' => 'Lax']);
session_start();

// Halaman yang memanggil fungsi ini hanya bisa dibuka admin yang sudah login.
function wajib_login(): void
{
    if (!isset($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }
}

// Mengamankan teks dari database sebelum ditampilkan di halaman.
function aman($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Contoh: 40000 menjadi Rp40.000
function rupiah($angka): string
{
    return 'Rp' . number_format((int) $angka, 0, ',', '.');
}

// Contoh: 2026-12-28 menjadi 28 Desember 2026
function tanggal_indo(string $tanggal): string
{
    $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
        'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[date('n', $t) - 1] . ' ' . date('Y', $t);
}

// Mengambil satu jadwal lengkap dengan nama film dan bioskopnya.
function ambil_jadwal(PDO $db, int $id): array|false
{
    $q = $db->prepare(
        'SELECT j.id, j.bioskop_id, j.film_id, j.studio, j.jam, j.harga,
                f.judul, f.poster, b.nama AS bioskop
         FROM jadwal j
         JOIN film f ON f.id = j.film_id
         JOIN bioskop b ON b.id = j.bioskop_id
         WHERE j.id = ?'
    );
    $q->execute([$id]);
    return $q->fetch();
}

// Daftar kursi yang sudah dibeli orang untuk jadwal dan tanggal tertentu.
function kursi_terisi(PDO $db, int $jadwal_id, string $tanggal): array
{
    $q = $db->prepare('SELECT kursi FROM kursi_terjual WHERE jadwal_id = ? AND tanggal = ?');
    $q->execute([$jadwal_id, $tanggal]);
    return $q->fetchAll(PDO::FETCH_COLUMN);
}

// Dipanggil kalau alamat halaman menunjuk data yang tidak ada.
function tidak_ditemukan(): void
{
    http_response_code(404);
    $judul = 'Tidak ditemukan';
    require __DIR__ . '/atas.php';
    echo '<h1>Halaman tidak ditemukan</h1><p><a href="index.php">Kembali ke daftar bioskop</a></p>';
    require __DIR__ . '/bawah.php';
    exit;
}
