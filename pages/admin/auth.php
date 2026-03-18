<?php
/**
 * Admin Authentication Handler
 * Utility functions for login, logout, and session management
 */

/**
 * Check if admin is logged in
 * Returns admin data or false
 */
function isAdminLoggedIn() {
    if (isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id'])) {
        return true;
    }
    return false;
}

/**
 * Redirect to login if not authenticated
 */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: /pages/admin/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

/**
 * Verify admin credentials
 */
function verifyAdminCredentials($username, $password) {
    global $db;
    
    $stmt = $db->prepare('SELECT id, username, password_hash FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password_hash'])) {
        return $admin;
    }
    return false;
}

/**
 * Login admin
 */
function loginAdmin($adminId) {
    $_SESSION['admin_id'] = $adminId;
    $_SESSION['admin_login_time'] = time();
}

/**
 * Logout admin
 */
function logoutAdmin() {
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_login_time']);
    session_destroy();
}

/**
 * Get current admin info
 */
function getCurrentAdmin() {
    if (!isAdminLoggedIn()) {
        return null;
    }
    
    global $db;
    $stmt = $db->prepare('SELECT id, username FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch();
}
?>
