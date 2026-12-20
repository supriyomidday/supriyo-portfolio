<?php
declare(strict_types=1);

session_start();

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$entered = strtoupper(trim((string)($_POST['captcha'] ?? '')));

if ($entered === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter the CAPTCHA.']);
    exit;
}

if (!isset($_SESSION['captcha_code'], $_SESSION['captcha_created'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'CAPTCHA expired. Please refresh the CAPTCHA.']);
    exit;
}

$created = (int)$_SESSION['captcha_created'];
$attempts = (int)($_SESSION['captcha_attempts'] ?? 0);

// CAPTCHA expires after 5 minutes and locks after 5 failed attempts.
if (time() - $created > 300) {
    unset($_SESSION['captcha_code'], $_SESSION['captcha_created'], $_SESSION['captcha_attempts']);
    echo json_encode(['success' => false, 'message' => 'CAPTCHA expired. Please refresh the CAPTCHA.']);
    exit;
}

if ($attempts >= 5) {
    unset($_SESSION['captcha_code'], $_SESSION['captcha_created'], $_SESSION['captcha_attempts']);
    echo json_encode(['success' => false, 'message' => 'Too many attempts. Please refresh the CAPTCHA.']);
    exit;
}

$_SESSION['captcha_attempts'] = $attempts + 1;

$isValid = hash_equals(
    (string)$_SESSION['captcha_code'],
    hash('sha256', $entered)
);

if (!$isValid) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Incorrect CAPTCHA.']);
    exit;
}

// One-time success token. The mail handler must consume this token.
unset($_SESSION['captcha_code'], $_SESSION['captcha_created'], $_SESSION['captcha_attempts']);
$_SESSION['captcha_passed'] = true;
$_SESSION['captcha_passed_at'] = time();

echo json_encode(['success' => true, 'message' => 'CAPTCHA verified.']);
?>
