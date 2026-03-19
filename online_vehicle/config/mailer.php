<?php


use PHPMailer\PHPMailer\PHPMailer;
require '../vendor/autoload.php';

function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'YOUR_GMAIL@gmail.com';
    $mail->Password = 'YOUR_16_DIGIT_APP_PASSWORD'; // Generated from Google Security settings
    $mail->Port = 587;
    $mail->SMTPSecure = 'tls';
    
    $mail->setFrom('drivegreen@yourdomain.com', 'Drive Green');
    $mail->addAddress($to);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->send();
}

?>