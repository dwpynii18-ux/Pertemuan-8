<?php
session_start();

$validUser = 'admin';
$validPass = '12345';
$thirtyDays = time() + (86400 * 30);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset_counter'])) {
        setcookie('login_count', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_SESSION['flash'] = 'Counter jumlah login di-reset.';
        header('Location: login_counter.php');
        exit;
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === $validUser && $password === $validPass) {
        $currentCount = isset($_COOKIE['login_count']) ? max(0, (int) $_COOKIE['login_count']) : 0;
        $newCount = $currentCount + 1;

        setcookie('login_count', (string) $newCount, [
            'expires'  => $thirtyDays,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        $_SESSION['logged_in_user'] = $username;
        $_SESSION['flash'] = "Login berhasil! Total login Anda: $newCount kali.";
        header('Location: login_counter.php');
        exit;
    }

    $_SESSION['flash'] = 'Username atau password salah.';
    header('Location: login_counter.php');
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$loginCount = isset($_COOKIE['login_count']) ? max(0, (int) $_COOKIE['login_count']) : 0;
$loggedInUser = $_SESSION['logged_in_user'] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Counter Jumlah Login (Cookie)</title>
</head>
<body>
    <h2>Counter Jumlah Login Menggunakan Cookie</h2>

    <p>Jumlah login berhasil tercatat di cookie: <strong><?= (int) $loginCount ?></strong> kali</p>

    <?php if ($loggedInUser !== null): ?>
        <p>Status saat ini: Login sebagai <strong><?= htmlspecialchars($loggedInUser, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif; ?>

    <?php if ($flash !== null): ?>
        <p style="color: #0f5132;"><strong><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label>Username:</label><br>
            <input type="text" name="username" required>
        </div><br>
        <div>
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </div><br>
        <button type="submit">Login</button>
    </form>

    <form method="POST" style="margin-top: 12px;">
        <button type="submit" name="reset_counter" value="1">Reset Counter Cookie</button>
    </form>

    <hr>
    <p><small>Akun uji coba: username <code>admin</code>, password <code>12345</code></small></p>
</body>
</html>
