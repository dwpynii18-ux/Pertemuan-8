<?php
$oneYear = time() + (86400 * 365);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accept_consent'])) {
    setcookie('consent', 'accepted', [
        'expires'  => $oneYear,
        'path'     => '/',
        'samesite' => 'Lax',
    ]);
    header('Location: consent.php');
    exit;
}

$hasConsent = (($_COOKIE['consent'] ?? '') === 'accepted');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Banner Persetujuan Cookie</title>
    <style>
        body { font-family: sans-serif; padding: 24px; }
        .banner {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #1e293b;
            color: #ffffff;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        .banner button {
            padding: 8px 16px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h2>Halaman Utama</h2>
    <p>Status cookie persetujuan: <strong><?= $hasConsent ? 'Sudah Disetujui (1 Tahun)' : 'Belum Ada' ?></strong></p>

    <?php if (!$hasConsent): ?>
        <div class="banner">
            <span>Situs ini menggunakan cookie untuk meningkatkan pengalaman penggunaan.</span>
            <form method="POST" style="margin: 0;">
                <button type="submit" name="accept_consent" value="1">Setuju</button>
            </form>
        </div>
    <?php endif; ?>
</body>
</html>
