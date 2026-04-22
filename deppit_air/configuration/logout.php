<?php
require_once 'config.php';

/* WAJIB */
session_start();

/* HAPUS SEMUA DATA SESSION */
session_unset();

/* HANCURKAN SESSION */
session_destroy();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

/* HAPUS COOKIE REMEMBER ME */
if (isset($_COOKIE['remember_user'])) {
    setcookie('remember_user', '', time() - 3600, '/');
}

/* REDIRECT KE LOGIN */
header('Location: login.php?logout=1');
exit;
