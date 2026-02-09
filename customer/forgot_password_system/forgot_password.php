<?php
// Include DB connection and mailer config
include('db.php');          // db.php is inside the same folder
include('mail_config.php'); // mailer config in same folder

use PHPMailer\PHPMailer\Exception;

if(isset($_POST['submit'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $result = mysqli_query($conn, "SELECT * FROM customer WHERE email='$email'");
    if(mysqli_num_rows($result) > 0){
        $token = bin2hex(random_bytes(50));
        $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));
        mysqli_query($conn, "UPDATE customer SET reset_token='$token', reset_expires='$expiry' WHERE email='$email'");

        $user = mysqli_fetch_assoc($result);

        // Get PHPMailer instance
        $mail = getMailer($email, $user['cust_name']);
        $mail->Subject = 'Password Reset Request';
        $mail->Body = "
            <h3>Reset Your Password</h3>
            <p>Click the link below to reset your password:</p>
            <a href='http://localhost/customer/forgot_password_system/reset_password.php?token=$token'>Reset Password</a>
            <p>Link expires in 1 hour.</p>
        ";

        if($mail->send()){
            echo "Password reset link sent to your email!";
        } else {
            echo "Failed to send email!";
        }
    } else {
        echo "Email not found!";
    }
}
?>

<h3>Forgot Password</h3>
<form method="post">
    Enter your registered email: <input type="email" name="email" required>
    <input type="submit" name="submit" value="Send Reset Link">
</form>
