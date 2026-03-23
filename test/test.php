<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';


        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'riezemaxia45@gmail.com';
        $mail->Password = 'xjaimgbsdqeqvreg';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('riezemaxia45@gmail.com');
        $mail->addAddress('amoraaaron22@gmail.com');
        $mail->isHTML(true);

        $mail->Subject = "fuck you";
        $mail->Body = "fuck you";
        $mail->send();
echo "sent";
?>