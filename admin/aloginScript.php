<?php
session_start();
require('../sql.php');  // DB connection

if (isset($_POST['login'])) {
    $usertype = $_POST['usertype'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($usertype === 'admin') {
        // --- Admin login (no OTP) ---
        $stmt = $conn->prepare("SELECT * FROM admin WHERE admin_name=? AND admin_password=?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $_SESSION['admin_login_user'] = $username;
            header("Location: aprofile.php");
            exit();
        } else {
            header("Location: alogin.php?error=Invalid Username or Password");
            exit();
        }

    } elseif ($usertype === 'farmer') {
        // Farmer login with OTP
        $otp = $_POST['otp'] ?? '';
        $stmt = $conn->prepare("SELECT * FROM farmer WHERE farmer_name=? AND password=? AND otp=?");
        $stmt->bind_param("sss", $username, $password, $otp);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $_SESSION['farmer_login_user'] = $username;
            $update = $conn->prepare("UPDATE farmer SET otp=NULL WHERE farmer_name=?");
            $update->bind_param("s", $username);
            $update->execute();
            header("Location: ../farmer/fprofile.php");
            exit();
        } else {
            header("Location: alogin.php?error=Invalid Username/Password/OTP");
            exit();
        }

    } elseif ($usertype === 'customer') {
        // Customer login with OTP
        $otp = $_POST['otp'] ?? '';
        $stmt = $conn->prepare("SELECT * FROM customer WHERE cust_name=? AND password=? AND otp=?");
        $stmt->bind_param("sss", $username, $password, $otp);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $_SESSION['customer_login_user'] = $username;
            $update = $conn->prepare("UPDATE customer SET otp=NULL WHERE cust_name=?");
            $update->bind_param("s", $username);
            $update->execute();
            header("Location: ../customer/cprofile.php");
            exit();
        } else {
            header("Location: alogin.php?error=Invalid Username/Password/OTP");
            exit();
        }

    } else {
        header("Location: alogin.php?error=Invalid user type");
        exit();
    }
}
?>
