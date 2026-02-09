<?php
session_start();

// This is the admin session variable created in aloginScript.php
if (!isset($_SESSION['admin_login_user'])) {
    header("location: alogin.php");
    exit();
}
?>
