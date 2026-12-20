<?php
/**
 * S.M. Solar Industries - Website Contact Form
 * Uses PHP mail() — no SMTP credentials required.
 */

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid form data.']);
    exit;
}

$name    = trim((string)($input['name'] ?? ''));
$phone   = trim((string)($input['phone'] ?? ''));
$email   = trim((string)($input['email'] ?? ''));
$service = trim((string)($input['service'] ?? ''));
$message = trim((string)($input['message'] ?? ''));

if ($name === '' || $phone === '' || $email === '' || $message === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid mobile number.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

/* Prevent email-header injection. */
$name = str_replace(["\r", "\n"], ' ', $name);
$service = str_replace(["\r", "\n"], ' ', $service);
$email = str_replace(["\r", "\n"], '', $email);

$to = 'smsolarindustriese@gmail.com';

$subject = 'New Solar Website Enquiry - ' . $name;

$body =
    "NEW WEBSITE ENQUIRY\n" .
    "====================\n\n" .
    "Name: " . $name . "\n" .
    "Mobile: +91 " . $phone . "\n" .
    "Email: " . $email . "\n" .
    "Service Requested: " . $service . "\n\n" .
    "Message / Roof Details:\n" .
    $message . "\n\n" .
    "--------------------\n" .
    "Sent from S.M. Solar Industries website.";

$headers = [];
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-Type: text/plain; charset=UTF-8';
$headers[] = 'From: S.M. Solar Industries <' . $to . '>';
$headers[] = 'Reply-To: ' . $email;
$headers[] = 'X-Mailer: PHP/' . phpversion();

$sent = mail($to, $subject, $body, implode("\r\n", $headers));

if ($sent) {
    echo json_encode(['success' => true, 'message' => 'Enquiry sent successfully.']);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'The hosting server could not send the email.'
    ]);
}
?>
