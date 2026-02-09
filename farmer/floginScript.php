<?php
session_start();
include("../sql.php");

// Check form submission
if (isset($_POST['email']) && isset($_POST['password'])) {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Verify farmer credentials
    $query = "SELECT * FROM farmerlogin 
              WHERE email='$email' AND password='$password'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        // ✅ Successful login
        $_SESSION['farmer_login_user'] = $email;

        // Redirect directly to farmer dashboard
        header("Location: fprofile.php"); // or fprofile.php
        exit();

    } else {

        // ❌ Invalid credentials
        header("Location: flogin.php?error=invalid");
        exit();
    }
}
?>
