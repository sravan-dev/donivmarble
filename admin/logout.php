<?php
require_once '../config/config.php';

// Destroy session
session_destroy();

// Redirect to login page
redirect(ADMIN_URL . 'login.php');
?>
