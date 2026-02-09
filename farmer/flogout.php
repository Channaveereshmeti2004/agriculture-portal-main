<?php
session_start();

// Unset only farmer session (clean logout)
unset($_SESSION['farmer_login_user']);

// Destroy session completely
session_destroy();

// Redirect to farmer login page
header("Location: flogin.php");
exit();
?>
