<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
    unset($_SESSION['visits']);
    header('Location: counter.php');
    exit;
}

if (!isset($_SESSION['visits'])) {
    $_SESSION['visits'] = 0;
}

$_SESSION['visits']++;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Counter Kunjungan</title>
</head>
<body>
    <h2>Counter Kunjungan</h2>
    <p>Anda mengunjungi halaman ini <strong><?= (int) $_SESSION['visits'] ?></strong> kali</p>

    <form method="POST">
        <button type="submit" name="reset" value="1">Reset Counter</button>
    </form>
</body>
</html>
