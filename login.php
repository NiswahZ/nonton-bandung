<?php
// Login khusus admin. Pembeli tidak perlu login.
require __DIR__ . '/koneksi.php';

if (isset($_SESSION['username'])) {
    header('Location: pesanan.php');
    exit;
}

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tanda ? mencegah SQL injection: input user tidak ditempel langsung ke query.
    $q = $db->prepare('SELECT username, password FROM users WHERE username = ?');
    $q->execute([(string) ($_POST['username'] ?? '')]);
    $user = $q->fetch();

    // Password di database berbentuk hash, jadi dicek dengan password_verify.
    if ($user && password_verify((string) ($_POST['password'] ?? ''), $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];
        header('Location: pesanan.php');
        exit;
    }
    $pesan = 'Username atau password salah.';
}

$judul = 'Login Admin';
require __DIR__ . '/atas.php';
?>
<form class="kotak kotak-login" method="post">
    <h1>Login Admin</h1>
    <p>Khusus admin, untuk melihat semua pesanan.</p>
    <?php if ($pesan !== ''): ?><p class="salah" role="alert"><?= aman($pesan) ?></p><?php endif; ?>
    <label for="username">Username</label>
    <input id="username" name="username" autocomplete="username" required autofocus>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button type="submit">Masuk</button>
</form>
<?php require __DIR__ . '/bawah.php'; ?>
