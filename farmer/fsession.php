<?php
session_start();
include("../sql.php");

// 🔐 BLOCK direct access if not logged in
if (!isset($_SESSION['farmer_login_user'])) {
    header("Location: flogin.php");
    exit();
}

// Logged-in farmer email
$user_check = $_SESSION['farmer_login_user'];

// Fetch farmer name
$query = "SELECT farmer_name FROM farmerlogin WHERE email='$user_check'";
$ses_sql = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($ses_sql);

// Farmer name for navbar / pages
$login_session = $row['farmer_name'];
?>
