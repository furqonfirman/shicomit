<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();


// Pastikan session aktif
include 'nyambung.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Hapus semua data session
$_SESSION = [];

// Hancurkan session
session_destroy();

// Hapus cookie session (opsional tapi disarankan)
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

// Redirect ke halaman login
header("Location: login.php?msg=logout");
exit;