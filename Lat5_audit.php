<?php
mession start();

if ( POST['user'] "admin" &
$ POST ['pass'] "123") {
    SESSION('login'] true:
    setcookie('role', 'admin', time () + 86400 365);
    echo "Halo " $_GET('nama'];
}
