
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /labcare/index.php");
        exit;
    }
}

function requireAdmin() {
    requireLogin();

    if ($_SESSION['role'] !== 'admin') {
        header("Location: /labcare/dashboard.php");
        exit;
    }
}

function requireStudent() {
    requireLogin();

    if ($_SESSION['role'] !== 'student') {
        header("Location: /labcare/admin/dashboard.php");
        exit;
    }
}

?>
