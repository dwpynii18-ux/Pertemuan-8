<?php
session_start();

if (!isset($_SESSION['user'])) {
    $_SESSION['flash'] = 'Silakan login terlebih dahulu.';
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    unset($_SESSION['user']);
    $_SESSION['flash'] = 'Anda telah logout.';
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h2>Halo, <?= htmlspecialchars($_SESSION['user']) ?>!</h2>
    <form method="POST">
        <button type="submit" name="logout" value="1">Logout</button>
    </form>
</body>
</html>
