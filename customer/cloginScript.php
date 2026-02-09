<?php
session_start();
require('../sql.php'); // DB connection

$error = "";

if (isset($_POST['customerlogin'])) {
    $email = mysqli_real_escape_string($conn, $_POST['cust_email']);
    $password = $_POST['cust_password'];

    // Fetch user by email
    $query = "SELECT cust_id, email, password FROM custlogin WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // ✅ Verify hashed password
        if ($password === $row['password']) {
            $_SESSION['customer_login_user'] = $row['email'];
            header("Location: cprofile.php");
            exit();
        } else {
            $error = '<div class="alert alert-danger text-center">Invalid Email or Password</div>';
        }
    } else {
        $error = '<div class="alert alert-danger text-center">Invalid Email or Password</div>';
    }
}
?>
