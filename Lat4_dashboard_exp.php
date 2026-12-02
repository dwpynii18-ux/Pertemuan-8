<?php
require_once 'session_guard.php';
require_once 'fingerprint.php';
enforceFingerprint();
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login_exp.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Eksperimen</title>
</head>
<body>
    <h2>Halo, <?= htmlspecialchars($_SESSION['user']) ?>!</h2>
    <p>Session ID aktif: <code><?= htmlspecialchars(session_id()) ?></code></p>
    <p><a href="logout_exp.php">Logout</a></p>
</body>
</html>
