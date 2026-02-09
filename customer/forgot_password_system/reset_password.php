<?php
// Include DB connection and mailer config
include('db.php');          // db.php in same folder
include('mail_config.php'); // mailer config in same folder

use PHPMailer\PHPMailer\Exception;

if(isset($_GET['token'])){
    $token = $_GET['token'];

    $result = mysqli_query($conn, "SELECT * FROM customer WHERE reset_token='$token' AND reset_expires > NOW()");
    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);

        if(isset($_POST['submit'])){
            $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE customer SET password='$newPassword', reset_token=NULL, reset_expires=NULL WHERE reset_token='$token'");

            // Send confirmation email
            $mail = getMailer($user['email'], $user['cust_name']);
            $mail->Subject = "Password Reset Successful";
            $mail->Body = "
                <h3>Password Reset Successful</h3>
                <p>Hello {$user['cust_name']},</p>
                <p>Your password has been successfully reset. You can now log in with your new password.</p>
                <p>If you did not request this change, contact support immediately.</p>
            ";
            $mail->send();

            echo "Password reset successfully! A confirmation email has been sent. <a href='http://localhost/customer/login.php'>Login</a>";
            exit;
        }
        ?>
        <h3>Reset Password</h3>
        <form method="post">
            Enter new password: <input type="password" name="password" required>
            <input type="submit" name="submit" value="Reset Password">
        </form>
        <?php
    } else {
        echo "Invalid or expired token!";
    }
} else {
    echo "No token provided!";
}
?>
