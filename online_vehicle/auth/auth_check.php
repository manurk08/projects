<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

// Redirect to login if no admin session exists
if (!isset($_SESSION['admin_id']) && $current_page !== 'adminlogin.php') {
    header("Location: admin_login.php");
    exit();
}

// Prevent returning to login if already authenticated
if (isset($_SESSION['admin_id']) && $current_page === 'adminlogin.php') {
    header("Location: dashboard.php");
    exit();
}
?>