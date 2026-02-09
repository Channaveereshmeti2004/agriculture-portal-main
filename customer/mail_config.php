<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

/**
 * Returns a ready-to-use PHPMailer instance
 */
function getMailer($toEmail, $toName = '') {
    $mail = new PHPMailer(true);

    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sreek9795@gmail.com';      // Your Gmail
        $mail->Password   = 'qqsmdzdbwehtwwzf';          // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender info
        $mail->setFrom('sreek9795@gmail.com', 'Agriculture Portal');

        // Recipient
        $mail->addAddress($toEmail, $toName);

        // Email format
        $mail->isHTML(true);

        return $mail;
    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo;
        exit;
    }
}
?>
