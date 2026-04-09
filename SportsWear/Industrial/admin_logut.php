<?php
require_once 'config.php';

// Log the logout
if (isset($_SESSION['admin_username'])) {
    log_activity("Admin logged out: " . $_SESSION['admin_username']);
}

// Clear admin session
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_username']);

// Redirect to login page
header("Location: admin_login.php");
exit();
?>