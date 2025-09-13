<?php
require __DIR__ . '/../vendor/autoload.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your_email@gmail.com';   // apna Gmail
    $mail->Password = 'your_app_password';     // Gmail App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('your_email@gmail.com', 'CarPool Test');
    $mail->addAddress('receiver_email@gmail.com', 'Receiver');
    $mail->isHTML(true);
    $mail->Subject = 'Test Mail from Carpool';
    $mail->Body    = 'This is a <b>test email</b> using PHPMailer.';

    $mail->send();
    echo "✅ Test email sent successfully!";
} catch (Exception $e) {
    echo "❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
