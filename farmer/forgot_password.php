<?php
session_start();
include('../sql.php'); // your DB connection
include('mailer.php'); // include PHPMailer SMTP function

if (isset($_POST['email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // check if user exists
    $query = "SELECT * FROM custlogin WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // create token & expiry
        $token = bin2hex(random_bytes(16));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // save token in DB
        $update = "UPDATE custlogin SET reset_token='$token', reset_expires='$expires' WHERE email='$email'";
        mysqli_query($conn, $update);

        // build reset link
        $resetLink = "http://localhost/agriculture-portal-main/customer/reset_password.php?token=" . $token;

        // email content
        $subject = "Password Reset Request";
        $message = "
            <h2>Password Reset</h2>
            <p>Hello,</p>
            <p>We received a request to reset your password. Click the link below to reset it:</p>
            <p><a href='$resetLink'>$resetLink</a></p>
            <p>This link will expire in 1 hour.</p>
        ";

        // send mail
        if (smtp_mailer($email, $subject, $message)) {
            echo "✅ Reset link sent to your email.";
        } else {
            echo "❌ Failed to send reset email. Please try again.";
        }
    } else {
        echo "⚠️ No account found with that email.";
    }
}
?>
