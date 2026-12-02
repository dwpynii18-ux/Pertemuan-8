<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role'])) {
        $_SESSION['flash'] = 'Silakan login terlebih dahulu.';
        header('Location: login.php');
        exit;
    }
}

function requireRole(array $allowedRoles): void
{
    requireLogin();

    $currentRole = $_SESSION['role'];
    if (!in_array($currentRole, $allowedRoles, true)) {
        http_response_code(403);
        echo '<h2>403 - Akses Ditolak</h2>';
        echo '<p>Role <strong>' . htmlspecialchars($currentRole) . '</strong> tidak memiliki izin mengakses halaman ini.</p>';
        echo '<p><a href="' . htmlspecialchars(defaultPageByRole($currentRole)) . '">Kembali ke halaman Anda</a></p>';
        exit;
    }
}

function defaultPageByRole(string $role): string
{
    return match ($role) {
        'admin'  => 'admin.php',
        'editor' => 'editor.php',
        default  => 'beranda.php',
    };
}
