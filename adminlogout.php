<?php
session_start();

// Unset all admin session variables
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_role']);

// Destroy session completely
session_destroy();

// Redirect to homepage (index.php)
header("Location: ../index.php");
exit;
?>
