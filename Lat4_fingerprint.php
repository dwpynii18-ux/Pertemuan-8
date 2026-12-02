<?php
function buildUserAgentHash(): string
{
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    return hash('sha256', $ua);
}

function enforceFingerprint(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['user'])) {
        return;
    }

    $currentHash = buildUserAgentHash();

    if (!isset($_SESSION['ua_hash'])) {
        $_SESSION['ua_hash'] = $currentHash;
        return;
    }

    if (!hash_equals($_SESSION['ua_hash'], $currentHash)) {
        $_SESSION = [];
        session_destroy();

        session_start();
        $_SESSION['flash'] = 'Sesi Anda berakhir karena terdeteksi perubahan perangkat/browser.';
        header('Location: login_exp.php');
        exit;
    }
}
