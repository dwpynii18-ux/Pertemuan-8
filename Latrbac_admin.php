<?php
require_once 'auth.php';
requireRole(['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin</title>
</head>
<body>
    <h2>Halaman Admin</h2>
    <p>Halo <strong><?= htmlspecialchars($_SESSION['username']) ?></strong> (Role: <strong><?= htmlspecialchars($_SESSION['role']) ?></strong>).</p>
    <p>Di sini admin bisa mengelola user, pengaturan sistem, dan seluruh data.</p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>
