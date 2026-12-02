<?php
require_once 'config.php';
require_once 'auth.php';

if (isset($_SESSION['role'])) {
    header('Location: ' . defaultPageByRole($_SESSION['role']));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, username, password, role FROM users WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        header('Location: ' . defaultPageByRole($user['role']));
        exit;
    }

    $_SESSION['flash'] = 'Username atau password salah.';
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
    <title>Login RBAC</title>
</head>
<body>
    <h2>Login Sistem RBAC</h2>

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
        <button type="submit">Login</button>
    </form>

    <hr>
    <p><small>Akun uji coba (password: <code>123456</code>): <code>admin_user</code>, <code>editor_user</code>, <code>viewer_user</code></small></p>
</body>
</html>
