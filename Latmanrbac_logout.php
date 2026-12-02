<?php
require_once 'security.php';
destroySessionCompletely();
startSecureSession();
$_SESSION['flash'] = 'Anda telah keluar dari sistem.';
header('Location: login.php');
exit;
