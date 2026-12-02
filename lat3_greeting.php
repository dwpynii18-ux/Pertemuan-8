<?php
$thirtyDays = time() + (86400 * 30);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear_name'])) {
        setcookie('visitor_name', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'samesite' => 'Lax',
        ]);
        header('Location: greeting.php');
        exit;
    }

    $name = trim($_POST['name'] ?? '');
    if ($name !== '') {
        setcookie('visitor_name', $name, [
            'expires'  => $thirtyDays,
            'path'     => '/',
            'samesite' => 'Lax',
        ]);
    }
    header('Location: greeting.php');
    exit;
}

$visitorName = $_COOKIE['visitor_name'] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sapaan Pengunjung</title>
</head>
<body>
    <h2>Sapaan Pengunjung</h2>

    <?php if ($visitorName !== null && $visitorName !== ''): ?>
        <p><strong>Selamat datang kembali, <?= htmlspecialchars($visitorName, ENT_QUOTES, 'UTF-8') ?></strong></p>
        <form method="POST">
            <button type="submit" name="clear_name" value="1">Hapus Nama</button>
        </form>
    <?php else: ?>
        <p>Halo pengunjung baru! Masukkan nama kamu:</p>
    <?php endif; ?>

    <form method="POST" style="margin-top: 16px;">
        <input type="text" name="name" placeholder="Masukkan nama" required>
        <button type="submit">Simpan Nama</button>
    </form>
</body>
</html>
