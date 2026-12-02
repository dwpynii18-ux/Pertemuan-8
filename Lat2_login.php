<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Contoh kredensial sementara untuk Latihan 2
    if ($username === 'admin' && $password === '12345') {
        $_SESSION['user'] = $username;
        header('Location: dashboard.php');
        exit;
    }

    $_SESSION['flash'] = 'Login gagal: username atau password salah.';
    header('Location: login.php');
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>

    <?php if ($flash): ?>
        <p style="color: red;"><strong><?= htmlspecialchars($flash) ?></strong></p>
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
        <button type="submit">Masuk</button>
    </form>
</body>
</html>
