<?php
// Include required files
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// Log out the user
logout_user();

// Set success message
$_SESSION['alert_message'] = "You have been successfully logged out.";
$_SESSION['alert_type'] = "success";

// Redirect to home page
redirect('index.php');
?>
