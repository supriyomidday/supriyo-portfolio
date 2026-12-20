<?php
declare(strict_types=1);

/*
 * Put this near the TOP of contact-handler.php, immediately after <?php:
 *
 * require_once __DIR__ . '/captcha-guard.php';
 *
 * This makes CAPTCHA enforcement server-side.
 */

session_start();

$passed = !empty($_SESSION['captcha_passed']);
$passedAt = (int)($_SESSION['captcha_passed_at'] ?? 0);

// Token is valid for only 2 minutes and is single-use.
unset($_SESSION['captcha_passed'], $_SESSION['captcha_passed_at']);

if (!$passed || $passedAt === 0 || (time() - $passedAt) > 120) {
    http_response_code(403);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'status' => 'error',
        'success' => false,
        'message' => 'CAPTCHA verification required.'
    ]);
    exit;
}
?>
