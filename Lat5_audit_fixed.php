<?php
// Atur parameter cookie session sebelum session_start()
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

// Contoh hash password untuk password kuat (di produksi sebaiknya ambil dari database)
// Ganti dengan hasil password_hash() dari password yang kuat
$validUser = 'admin';
$validPasswordHash = password_hash('GantiPasswordKuatIni!2026', PASSWORD_DEFAULT);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['pass'] ?? '';

    if ($user !== '' && hash_equals($validUser, $user) && password_verify($pass, $validPasswordHash)) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['user']  = $user;
        $_SESSION['role']  = 'admin';

        // Simpan role di session server; jika tetap memakai cookie, beri flag keamanan & verifikasi ulang di server
        setcookie('role_hint', 'admin', [
            'expires'  => time() + 86400,
            'path'     => '/',
            'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        $message = 'Login berhasil.';
    } else {
        $message = 'Login gagal.';
    }
}

$nama = $_GET['nama'] ?? 'Pengunjung';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Audit Keamanan - Perbaikan</title>
</head>
<body>
    <p>Halo, <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></p>

    <?php if ($message !== ''): ?>
        <p><strong><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="user" placeholder="Username" required><br><br>
        <input type="password" name="pass" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
