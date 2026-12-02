<?php
const IDLE_TIMEOUT_SECONDS = 300; // 5 menit; ubah ke 120 jika ingin uji 2 menit

function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function destroySessionCompletely(): void
{
    startSecureSession();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function requireAuthAndTimeout(): void
{
    startSecureSession();

    if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role'])) {
        $_SESSION['flash'] = 'Silakan login terlebih dahulu.';
        header('Location: login.php');
        exit;
    }

    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > IDLE_TIMEOUT_SECONDS) {
        destroySessionCompletely();
        startSecureSession();
        $_SESSION['flash'] = 'Sesi Anda berakhir karena tidak ada aktivitas.';
        header('Location: login.php');
        exit;
    }

    $_SESSION['last_activity'] = time();
}

function canCreateOrEdit(): bool
{
    $role = $_SESSION['role'] ?? 'viewer';
    return in_array($role, ['admin', 'editor'], true);
}

function canDelete(): bool
{
    return ($_SESSION['role'] ?? 'viewer') === 'admin';
}

function requirePermission(bool $allowed, string $message = 'Akses ditolak untuk role Anda.'): void
{
    if (!$allowed) {
        http_response_code(403);
        echo '<h2>403 - Forbidden</h2>';
        echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p><a href="index.php">Kembali ke daftar data</a></p>';
        exit;
    }
}
