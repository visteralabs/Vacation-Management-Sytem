<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// required files
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if (isset($_POST["email"])) {

    $mail = new PHPMailer(true);

    $email = $_POST["email"];
    $namee = $_SESSION['nameeee']; 
    $center = $_SESSION['centerr']; 
    $messagee = $_SESSION['messagee'];
    $date = $_SESSION['datee']; 
    $time = $_SESSION['timee']; 


    $message = "Dear $namee $messagee <br> Your Covid Test Date: $time And Time: $date <br>  Your Preferred Center ($center)";
    

    try {

        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'lorem.ipsum.sample.email@gmail.com';
        $mail->Password   = 'tetmxtzkfgkwgpsc';
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        // Recipients
        $mail->setFrom('lorem.ipsum.sample.email@gmail.com', 'Vaccination Management System');
        $mail->addAddress($_POST["email"]);
        $mail->addReplyTo('lorem.ipsum.sample.email@gmail.com', 'Lorem Ipsum');

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Thank You for Contacting Us!';
        $mail->Body =  "$message";

        $mail->send();
        echo "
            <script>
            alert('Email was sent successfully');
            document.location.href = 'accepted_requests.php';
            </script>
        ";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
