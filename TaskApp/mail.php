<?php
// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'vendor/autoload.php';

// ========== USER INPUT (you can replace with $_POST['email'], $_POST['name']) ==========
$name  = "Faith"; 
$email = "fwangari229@gmail.com";

// 1. Validate the email address
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format!");
}

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->SMTPDebug = SMTP::DEBUG_OFF;                  // change to DEBUG_SERVER for logs
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'faith.kaburu@strathmore.edu';   // your Gmail/edu email
    $mail->Password   = 'eurs myje eryy xvmh';           // App password (not real Gmail password)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    // Recipients
    $mail->setFrom('faith.kaburu@strathmore.edu', 'ICS 2.2 System');
    $mail->addAddress($email, $name);  // send to the user

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Welcome to ICS 2.2! Account Verification';

    // Customized message with name + link
    $mail->Body = "
        <html>
        <body>
            <p>Hello <b>$name</b>,</p>
            <p>You requested an account on ICS 2.2.</p>
            <p>In order to use this account you need to 
            <a href='https://yourapp.com/verify?email=$email'>Click Here</a> 
            to complete the registration process.</p>
            <p>Regards,<br>
            Systems Admin<br>
            ICS 2.2</p>
        </body>
        </html>
    ";

    // Send
    $mail->send();
    echo "Verification email sent to $email";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
