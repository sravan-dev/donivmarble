<?php
/**
 * Admin Panel Entry Point
 * Redirects to appropriate page based on authentication status
 */

require_once '../config/config.php';

// Check if user is already logged in
if (isLoggedIn()) {
    // Redirect to dashboard if already authenticated
    redirect(ADMIN_URL . 'dashboard.php');
} else {
    // Redirect to login page if not authenticated
    redirect(ADMIN_URL . 'login.php');
}

// This should never be reached, but just in case
exit('Redirecting...');
?>
