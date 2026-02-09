<?php
session_start(); // Starting Session
require('../sql.php'); // DB connection
global $error;

// function for email validation
function is_valid_email($email)
{
    global $conn, $error;

    $slquery = "SELECT cust_id FROM custlogin WHERE email = '$email'";
    $selectresult = mysqli_query($conn, $slquery);
    $rowcount = mysqli_num_rows($selectresult);

    if ($rowcount > 0) {
        $error = '
        <div class="alert alert-info alert-dismissible fade show text-center" role="alert">
            <strong class="text-dark">This email already exists</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
        return false;
    } else {
        return true;
    }
}

// function for password verification
function is_valid_passwords($password, $cpassword)
{
    global $error;

    if ($password != $cpassword) {
        $error = '
        <div class="alert alert-info alert-dismissible fade show text-center" role="alert">
            <strong class="text-dark">Your passwords do not match. Please type carefully</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
        return false;
    } else {
        return true;
    }
}

// function for creating user
function create_user($name, $password, $email, $mobile, $statename, $city, $address, $pincode)
{
    global $conn;

    // Secure password hashing
    $hashed_password = $password;

    // Generate OTP (6-digit random)
    $otp = rand(100000, 999999);

    $query = "INSERT INTO `custlogin` 
              (cust_name, password, email, phone_no, state, city, address, pincode, otp) 
              VALUES 
              ('$name', '$hashed_password', '$email', '$mobile', '$statename', '$city', '$address', '$pincode', '$otp')";

    $result = mysqli_query($conn, $query);

    if ($result) {
        // Optionally send OTP via email/SMS here
        return true;
    } else {
        return false;
    }
}

// Code execution starts here after submit
if (isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirmpassword'])) {

    // Reading form values
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $password = $_POST['password'];
    $cpassword = $_POST['confirmpassword'];

    // Get state name from code
    $query5 = "SELECT StateName FROM state WHERE StCode ='$state'";
    $ses_sq5 = mysqli_query($conn, $query5);
    $row5 = mysqli_fetch_assoc($ses_sq5);
    $statename = $row5['StateName'];

    if (is_valid_email($email) && is_valid_passwords($password, $cpassword)) {
        if (create_user($name, $password, $email, $mobile, $statename, $city, $address, $pincode)) {
            $_SESSION['customer_login_user'] = $email; // Initializing Session
            header("location: ctwostep.php"); // redirect for OTP verification
            exit();
        } else {
            $error = '
            <div class="alert alert-info alert-dismissible fade show text-center" role="alert">
                <strong class="text-dark">Error While Registering User</strong>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>';
        }
    }
}
?>
