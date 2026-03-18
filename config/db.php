<?php
/**
 * Database Connection Configuration
 * Uses PDO for MySQL connection
 */

// Database credentials
$db_host = 'localhost';
$db_name = 'mvcc_portal';
$db_user = 'root';
$db_pass = '';

try {
    // Create PDO connection
    $db = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Start sessions for authentication
session_start();
?>
