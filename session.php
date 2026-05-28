<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Get current user info
function getCurrentUser() {
    if (isLoggedIn()) {
        return $_SESSION['user_id'];
    }
    return null;
}

// Redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: /bdg_ultra/auth/login.php');
        exit();
    }
}

// Logout function
function logout() {
    session_destroy();
    header('Location: /bdg_ultra/');
    exit();
}
?>
