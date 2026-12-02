<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: dashboard_exp.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === '12345') {
        session_regenerate_id(true);
        $_SESSION['user'] = $username;
        $_SESSION['last_activity'] = time();
        $_SESSION['ua_hash'] = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        header('Location: dashboard_exp.php');
        exit;
    }

    $_SESSION['flash'] = 'Login gagal!';
    header('Location: login_exp.php');
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Eksperimen</title>
</head>
<body>
    <h2>Login (Eksperimen Session)</h2>
    <?php if ($flash): ?>
        <p style="color: red;"><?= htmlspecialchars($flash) ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username (admin)" required><br><br>
        <input type="password" name="password" placeholder="Password (12345)" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
