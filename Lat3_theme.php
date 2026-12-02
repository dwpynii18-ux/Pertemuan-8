<?php
$thirtyDays = time() + (86400 * 30);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'set_theme') {
        $chosen = ($_POST['theme'] ?? 'light') === 'dark' ? 'dark' : 'light';
        setcookie('theme', $chosen, [
            'expires'  => $thirtyDays,
            'path'     => '/',
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
        header('Location: theme.php');
        exit;
    }

    if ($action === 'reset_theme') {
        setcookie('theme', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
        header('Location: theme.php');
        exit;
    }
}

$currentTheme = ($_COOKIE['theme'] ?? 'light') === 'dark' ? 'dark' : 'light';
$bgColor = $currentTheme === 'dark' ? '#18181b' : '#ffffff';
$textColor = $currentTheme === 'dark' ? '#f4f4f5' : '#18181b';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilihan Tema</title>
    <style>
        body {
            background-color: <?= $bgColor ?>;
            color: <?= $textColor ?>;
            font-family: sans-serif;
            padding: 24px;
        }
    </style>
</head>
<body>
    <h2>Pengaturan Tema (Cookie 30 Hari)</h2>
    <p>Tema aktif saat ini: <strong><?= htmlspecialchars($currentTheme) ?></strong></p>

    <form method="POST">
        <input type="hidden" name="action" value="set_theme">
        <label>
            <input type="radio" name="theme" value="light" <?= $currentTheme === 'light' ? 'checked' : '' ?>>
            Terang (Light)
        </label><br>
        <label>
            <input type="radio" name="theme" value="dark" <?= $currentTheme === 'dark' ? 'checked' : '' ?>>
            Gelap (Dark)
        </label><br><br>
        <button type="submit">Simpan Tema</button>
    </form>

    <form method="POST" style="margin-top: 12px;">
        <input type="hidden" name="action" value="reset_theme">
        <button type="submit">Reset Tema (Hapus Cookie)</button>
    </form>

    <p style="margin-top: 20px;"><a href="otherpage.php">Buka Halaman Lain</a></p>
</body>
</html>
