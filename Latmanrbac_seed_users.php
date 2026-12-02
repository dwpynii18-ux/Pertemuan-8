<?php
require_once 'db.php';

$passwordPlain = '123456';
$hash = password_hash($passwordPlain, PASSWORD_DEFAULT);

$users = [
    ['username' => 'admin',  'password' => $hash, 'role' => 'admin'],
    ['username' => 'editor', 'password' => $hash, 'role' => 'editor'],
    ['username' => 'viewer', 'password' => $hash, 'role' => 'viewer'],
];

$sql = 'INSERT INTO users (username, password, role)
        VALUES (:username, :password, :role)
        ON DUPLICATE KEY UPDATE
            password = VALUES(password),
            role = VALUES(role)';

$stmt = $pdo->prepare($sql);

foreach ($users as $u) {
    $stmt->execute($u);
}

echo '<h2>Seed Users Berhasil</h2>';
echo '<p>Database: <strong>latmanrbac</strong></p>';
echo '<p>Password default untuk semua akun: <code>123456</code></p>';
echo '<ul>';
echo '<li><code>admin</code> (role: <strong>admin</strong>)</li>';
echo '<li><code>editor</code> (role: <strong>editor</strong>)</li>';
echo '<li><code>viewer</code> (role: <strong>viewer</strong>)</li>';
echo '</ul>';
echo '<p><a href="login.php">Ke Halaman Login</a></p>';
