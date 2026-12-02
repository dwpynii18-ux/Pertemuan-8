<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$idleLimit = 120; // 2 menit = 120 detik

if (!isset($_SESSION['user'])) {
    header('Location: login_exp.php');
    exit;
}

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $idleLimit) {
    $_SESSION = [];
    session_destroy();

    session_start();
    $_SESSION['flash'] = 'Sesi Anda berakhir';
    header('Location: login_exp.php');
    exit;
}

// Perbarui waktu aktivitas terakhir setiap request yang masih valid
$_SESSION['last_activity'] = time();
