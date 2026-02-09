<?php
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'sreek9795@gmail.com';    // Your Gmail address
    $mail->Password   = 'qqsmdzdbwehtwwzf';       // Gmail App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('sreek9795@gmail.com', 'Channaveeresha Meti');
    $mail->addAddress('channaveereshmeti@gmail.com');
    $mail->Subject = 'Test Email';
    $mail->Body    = 'This is a test email using PHPMailer.';

    $mail->SMTPDebug = 2;           // Use numeric level instead of DEBUG_SERVER
    $mail->Debugoutput = 'html';

    $mail->send();
    echo 'Email sent successfully!';
} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
