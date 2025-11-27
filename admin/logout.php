<?php
/**
 * Admin Logout
 */

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

// Destroy session and redirect to login
session_start();
session_unset();
session_destroy();

// Clear session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Start new session for flash message
session_start();
showSuccess('You have been logged out successfully');

redirect('../admin/login.php');
?>

