<?php
require_once __DIR__ . '/captcha-guard.php';
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// 1. Manually include the PHPMailer files you just dropped into the folder
require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user inputs
    $clientName    = strip_tags(trim($_POST["name"] ?? ''));
    $clientPhone   = strip_tags(trim($_POST["phone"] ?? ''));
    $clientEmail   = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);
    $serviceType   = strip_tags(trim($_POST["service_type"] ?? ''));
    $clientMessage = htmlspecialchars(trim($_POST["message"] ?? ''));

    if (empty($clientName) || empty($clientEmail) || empty($clientMessage) || empty($clientPhone)) {
        echo json_encode(["status" => "error", "message" => "All form fields are required."]);
        exit;
    }

    $companyName  = "S.M. Solar Industries";
    $companyEmail = "info@smsolarindustries.com";
    $adminInbox   = "info@smsolarindustries.com"; 
    $smtpPassword = "Babai@2026";   // <-- Paste your real info@smsolarindustries.com password here

    // ====================================================
    // MAIL 1: SEND LEAD NOTIFICATION TO YOUR GMAIL INBOX
    // ====================================================
    $mailAdmin = new PHPMailer(true);
    try {
        // Server details customized for your Plesk profile specs
        $mailAdmin->isSMTP();
        $mailAdmin->Host       = 'smsolarindustries.com';
        $mailAdmin->SMTPAuth   = true;
        $mailAdmin->Username   = $companyEmail;
        $mailAdmin->Password   = $smtpPassword;
        $mailAdmin->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Forces pure SSL for Port 465
        $mailAdmin->Port       = 465;

        // Trust local self-signed certificates if shared hosting demands it
        $mailAdmin->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        $mailAdmin->setFrom($companyEmail, $companyName);
        $mailAdmin->addAddress($adminInbox);
        $mailAdmin->addReplyTo($clientEmail, $clientName);

        $mailAdmin->isHTML(false);
        $mailAdmin->Subject = "New Solar Lead: " . $serviceType;
        $mailAdmin->Body    = "New Business Lead Details:\n\n" .
                              "Name: $clientName\n" .
                              "Phone: +91 $clientPhone\n" .
                              "Email: $clientEmail\n" .
                              "Requested Service: $serviceType\n\n" .
                              "Message:\n$clientMessage";

        $mailAdmin->send();
        $adminSent = true;
    } catch (Exception $e) {
        $adminSent = false;
        $errorMessage = $mailAdmin->ErrorInfo;
    }

    // ====================================================
    // MAIL 2: SEND AUTO-CONFIRMATION RECEIPT TO THE CLIENT
    // ====================================================
    $clientSent = false;
    if ($adminSent) {
        $mailClient = new PHPMailer(true);
        try {
            $mailClient->isSMTP();
            $mailClient->Host       = 'smsolarindustries.com';
            $mailClient->SMTPAuth   = true;
            $mailClient->Username   = $companyEmail;
            $mailClient->Password   = $smtpPassword;
            $mailClient->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mailClient->Port       = 465;
            $mailClient->SMTPOptions = $mailAdmin->SMTPOptions;

            $mailClient->setFrom($companyEmail, $companyName);
            $mailClient->addAddress($clientEmail);

            $mailClient->isHTML(false);
            $mailClient->Subject = "Inquiry Received - " . $companyName;
            $mailClient->Body    = "Dear $clientName,\n\n" .
                                  "Thank you for reaching out to $companyName.\n" .
                                  "We have successfully captured your inquiry regarding: $serviceType.\n" .
                                  "Our engineers are assessing your layout and will connect with you shortly.\n\n" .
                                  "Best Regards,\n" .
                                  "$companyName";

            $mailClient->send();
            $clientSent = true;
        } catch (Exception $e) {
            $clientSent = false;
        }
    }

    // Output status back to your main.js file
    if ($adminSent && $clientSent) {
        echo json_encode(["status" => "success", "message" => "Inquiry submitted successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Mailer Engine Error: " . ($errorMessage ?? 'Client delivery block')]);
    }
} else {
    header("HTTP/1.1 403 Forbidden");
    echo json_encode(["status" => "error", "message" => "Direct access prohibited."]);
}
?>
