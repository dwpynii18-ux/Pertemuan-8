<?php
require_once 'auth.php';
requireRole(['viewer']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Viewer</title>
</head>
<body>
    <h2>Beranda</h2>
    <p>Halo <strong><?= htmlspecialchars($_SESSION['username']) ?></strong> (Role: <strong><?= htmlspecialchars($_SESSION['role']) ?></strong>).</p>
    <p>Viewer hanya dapat melihat halaman beranda.</p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>
