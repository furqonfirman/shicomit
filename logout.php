<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include 'nyambung.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];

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

header("Location: login.php");
exit;