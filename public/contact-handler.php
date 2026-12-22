<?php
header('Content-Type: application/json; charset=UTF-8');

// 1. Manually include the PHPMailer files you just dropped into the folder
require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
    exit;
}

// Sanitize & prevent header injection
$name    = str_replace(["\r", "\n"], '', trim(strip_tags($_POST['name'] ?? '')));
$email   = trim($_POST['email'] ?? '');
$subject = str_replace(["\r", "\n"], '', trim(strip_tags($_POST['subject'] ?? '')));
$message = trim(strip_tags($_POST['message'] ?? ''));

if ($name === '' || $email === '' || $subject === '' || $message === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Please enter a valid email address.']);
    exit;
}

// =========================================================
// SMTP CONFIGURATION (Update with your actual credentials)
// =========================================================
$smtpHost     = 'mail.supriyoccie.com';        // Plain hostname only (no http:// or https://)
$smtpUsername = 'contactme@supriyoccie.com';   // Your full email address
$smtpPassword = 'Joymidday@9241';         // Your email password
$smtpPort     = 465;                           // 465 for SSL, or 587 for TLS
$smtpSecure   = PHPMailer::ENCRYPTION_SMTPS;   // Use PHPMailer::ENCRYPTION_STARTTLS if port is 587

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = $smtpHost;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUsername;
    $mail->Password   = $smtpPassword;
    $mail->SMTPSecure = $smtpSecure;
    $mail->Port       = $smtpPort;
    $mail->CharSet    = 'UTF-8';

    // Recipients
    $mail->setFrom($smtpUsername, 'Portfolio Contact');
    $mail->addAddress('contactme@supriyoccie.com');
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(false);
    $mail->Subject = '[Portfolio Inquiry] ' . $subject;
    $mail->Body    = "You have received a new message from your portfolio website:\n\n"
                   . "Name: {$name}\n"
                   . "Email: {$email}\n"
                   . "Subject: {$subject}\n\n"
                   . "Message:\n{$message}\n";

    $mail->send();

    echo json_encode([
        'status'  => 'success',
        'message' => 'Thank you! Your message has been sent successfully.'
    ]);

} catch (Exception $e) {
    error_log('PHPMailer Error: ' . $mail->ErrorInfo);

    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Mail delivery failed. Please check server mail configuration.'
    ]);
}
?>
