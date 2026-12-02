<?php
require_once 'auth.php';
requireRole(['editor']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Editor</title>
</head>
<body>
    <h2>Halaman Editor</h2>
    <p>Halo <strong><?= htmlspecialchars($_SESSION['username']) ?></strong> (Role: <strong><?= htmlspecialchars($_SESSION['role']) ?></strong>).</p>
    <p>Editor bisa membuat dan mengedit konten, tetapi tidak bisa mengakses halaman admin.</p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>
