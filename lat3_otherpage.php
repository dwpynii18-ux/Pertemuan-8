<?php
$currentTheme = ($_COOKIE['theme'] ?? 'light') === 'dark' ? 'dark' : 'light';
$bgColor = $currentTheme === 'dark' ? '#18181b' : '#ffffff';
$textColor = $currentTheme === 'dark' ? '#f4f4f5' : '#18181b';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Lain</title>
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
    <h2>Halaman Lain</h2>
    <p>Latar belakang halaman ini mengikuti cookie tema: <strong><?= htmlspecialchars($currentTheme) ?></strong>.</p>
    <p><a href="theme.php">Kembali ke Pengaturan Tema</a></p>
</body>
</html>
