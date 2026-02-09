<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';

function smtp_mailer($to, $subject, $msg){
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();                                    
        $mail->Host       = 'smtp.gmail.com';               
        $mail->SMTPAuth   = true;                           
        $mail->Username   = 'sreek9795@gmail.com'; // 👉 your Gmail
        $mail->Password   = 'tzxe dnkv kuqz wuzn'; // 👉 not Gmail password, use App Password
        $mail->SMTPSecure = 'tls';                         
        $mail->Port       = 587;                           

        $mail->setFrom('sreek9795@gmail.com', 'Channaveeresha Meti');
        $mail->addAddress($to);     

        $mail->isHTML(true);                                
        $mail->Subject = $subject;
        $mail->Body    = $msg;

        $mail->send();
        echo "✅ Message sent successfully!";
    } catch (Exception $e) {
        echo "❌ Message could not be sent. Error: {$mail->ErrorInfo}";
    }
}

// Test email
smtp_mailer('sreek9795@gmail.com', "Test Subject", "This is a test email using Gmail SMTP.");
?>
