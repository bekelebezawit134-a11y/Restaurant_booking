<?php
session_start();

// Clear all owner session data
unset($_SESSION['owner_logged_in']);
unset($_SESSION['owner_name']);
unset($_SESSION['owner_email']);
unset($_SESSION['owner_phone']);

// Destroy the session
session_destroy();

// Redirect to unified login page
header("Location: ../login.php");
exit;
?>