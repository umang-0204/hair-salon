<?php
// Ensure configuration constants (like BASE_URL) are available
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function redirect_if_not_logged_in($required_role = null) {
    if (!isset($_SESSION['roles'])) {
        // Migration fallback if 'user' still exists
        if (isset($_SESSION['user'])) {
            $_SESSION['roles'][$_SESSION['user']['role']] = $_SESSION['user'];
            unset($_SESSION['user']);
        }
    }

    if ($required_role) {
        if (!isset($_SESSION['roles'][$required_role])) {
            header("Location: " . BASE_URL . "/admin/login.php");
            exit();
        }
    } else {
        if (empty($_SESSION['roles'])) {
            header("Location: " . BASE_URL . "/admin/login.php");
            exit();
        }
    }
}

function format_currency($cents) {
    return '₹' . number_format($cents / 100, 2);
}

function format_date($date_str) {
    return date("M d, Y", strtotime($date_str));
}

function get_status_badge_class($status) {
    switch ($status) {
        case 'confirmed':
        case 'active':
            return 'bg-green-100 text-green-700';
        case 'cancelled':
        case 'suspended':
            return 'bg-red-100 text-red-700';
        case 'pending':
            return 'bg-amber-100 text-amber-700';
        default:
            return 'bg-muted text-muted-foreground';
    }
}
?>
