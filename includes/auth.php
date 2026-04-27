<?php
// Session and role check helper
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();

function check_auth($role = null) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /book-request-system/user/login.php');
        exit();
    }
    if ($role && (!isset($_SESSION['role']) || $_SESSION['role'] !== $role)) {
        header('Location: /book-request-system/user/login.php');
        exit();
    }
}

function logout() {
    session_unset();
    session_destroy();
    header('Location: /book-request-system/user/login.php');
    exit();
}
