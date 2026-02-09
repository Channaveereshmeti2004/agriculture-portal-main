<?php
include 'sql.php';

if (isset($_POST["submit"])) {

    $name = $_POST['user_name'];
    $mobile = $_POST['user_mobile'];
    $email = $_POST['user_email'];
    $address = $_POST['user_address'];
    $message = $_POST['user_message'];

    $query = "INSERT INTO contactus(c_name, c_mobile, c_email, c_address, c_message)
              VALUES('$name', '$mobile', '$email', '$address', '$message')";

    if ($conn->query($query)) {
        echo "<script>alert('Thank you! Your message has been sent successfully.'); 
        window.location='index.php';</script>";
    } else {
        echo "<script>alert('Error sending message! Try again later.'); 
        window.location='contact.php';</script>";
    }
}
?>
