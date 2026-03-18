<?php
include '../../config/db.php';
include 'auth.php';

// Logout
logoutAdmin();

// Redirect to home
header('Location: /');
exit;
?>
