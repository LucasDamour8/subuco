<?php
/**
 * Subuco Security Firewall
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. CHECK: Is the user logged in?
if (!isset($_SESSION['user_id'])) {
    // Clear data but stay on login.php
    $_SESSION = [];
    if (session_id()) { session_destroy(); }
    
    // Check if we are already on login.php to avoid infinite loops
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        header("Location: login.php?error=session_expired");
        exit();
    }
}

// 2. CHECK: Role Authorization
// If they are logged in but NOT an admin
if (isset($_SESSION['user_id']) && $_SESSION['role'] !== 'admin') {
    // Optional: Log them out if they shouldn't even be in the admin folder
    $_SESSION = [];
    session_destroy();
    header("Location: login.php?error=unauthorized");
    exit();
}

/**
 * 3. SESSION REGENERATION
 */
if (isset($_SESSION['user_id'])) {
    if (!isset($_SESSION['last_regeneration'])) {
        $_SESSION['last_regeneration'] = time();
    } elseif (time() - $_SESSION['last_regeneration'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}
?>