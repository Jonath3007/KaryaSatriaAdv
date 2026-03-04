<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require __DIR__ . '/vendor/autoload.php';
$emailConfig = require __DIR__ . '/includes/config-email.php';

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host       = $emailConfig['smtp_host'];
    $mail->SMTPAuth   = $emailConfig['smtp_auth'];
    $mail->Username   = $emailConfig['smtp_user'];
    $mail->Password   = $emailConfig['smtp_pass'];
    $mail->SMTPSecure = $emailConfig['smtp_secure'];
    $mail->Port       = $emailConfig['smtp_port'];

    // Recipients
    $mail->setFrom($emailConfig['company_email'], 'Tester');
    $mail->addAddress('anyone@example.com', 'Recipient');     // Add a recipient (Change this to test)

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'SMTP Test';
    $mail->Body    = 'This is a test email to check recipient flexibility.';

    $mail->send();
    echo "\nMessage has been sent\n";
} catch (Exception $e) {
    echo "\nMessage could not be sent. Mailer Error: {$mail->ErrorInfo}\n";
}
