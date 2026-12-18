<?php
/**
 * Certificate Verification API Endpoint
 * Accepts POST JSON: { "certificate_number": "CERT-2026-251", "recaptcha_response": "..." }
 * Returns JSON with certificate details + student image as base64
 */

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/db-config.php';

// Google reCAPTCHA v2 Secret Key
define('RECAPTCHA_SECRET', '6Ld09D8uAAAAAEjlmYOUgi-IvF96VxfCqYH5cghy');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$certNumber       = isset($input['certificate_number']) ? trim($input['certificate_number']) : '';
$recaptchaResponse = isset($input['recaptcha_response']) ? trim($input['recaptcha_response']) : '';

// --- reCAPTCHA Validation ---
if (empty($recaptchaResponse)) {
    echo json_encode(['success' => false, 'message' => 'Please complete the reCAPTCHA verification.', 'captcha_error' => true]);
    exit;
}

// Verify with Google
$verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
$verifyData = http_build_query([
    'secret'   => RECAPTCHA_SECRET,
    'response' => $recaptchaResponse,
    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
]);

$context = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => 'Content-Type: application/x-www-form-urlencoded',
        'content' => $verifyData,
        'timeout' => 10
    ]
]);

$verifyResult = @file_get_contents($verifyUrl, false, $context);

if ($verifyResult === false) {
    // If Google verification fails, try with cURL as fallback
    if (function_exists('curl_init')) {
        $ch = curl_init($verifyUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $verifyData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        $verifyResult = curl_exec($ch);
        curl_close($ch);
    }
}

if ($verifyResult === false) {
    echo json_encode(['success' => false, 'message' => 'Unable to verify CAPTCHA. Please try again.', 'captcha_error' => true]);
    exit;
}

$captchaData = json_decode($verifyResult, true);
if (!isset($captchaData['success']) || $captchaData['success'] !== true) {
    echo json_encode(['success' => false, 'message' => 'CAPTCHA verification failed. Please try again.', 'captcha_error' => true]);
    exit;
}

// --- Certificate Validation ---
try {
    $pdo = getDBConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection error. Please try again later.']);
    exit;
}

if (!$pdo) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection error. Please try again later.']);
    exit;
}

if (empty($certNumber)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a certificate number.']);
    exit;
}

if (strlen($certNumber) > 50) {
    echo json_encode(['success' => false, 'message' => 'Invalid certificate number format.']);
    exit;
}

if (!preg_match('/^[A-Za-z0-9\/\-]+$/', $certNumber)) {
    echo json_encode(['success' => false, 'message' => 'Invalid certificate number format.']);
    exit;
}

// Rate limiting
$clientIp = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

try {
    $cleanStmt = $pdo->prepare("DELETE FROM verification_rate_limit WHERE attempt_at < DATE_SUB(NOW(), INTERVAL ? SECOND)");
    $cleanStmt->execute([RATE_LIMIT_WINDOW]);

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM verification_rate_limit WHERE ip_address = ? AND attempt_at > DATE_SUB(NOW(), INTERVAL ? SECOND)");
    $countStmt->execute([$clientIp, RATE_LIMIT_WINDOW]);
    $attempts = $countStmt->fetchColumn();

    if ($attempts >= RATE_LIMIT_MAX) {
        echo json_encode(['success' => false, 'message' => 'Too many attempts. Please try again after 5 minutes.']);
        exit;
    }

    $logAttempt = $pdo->prepare("INSERT INTO verification_rate_limit (ip_address) VALUES (?)");
    $logAttempt->execute([$clientIp]);
} catch (PDOException $e) {
    error_log("Rate limit error: " . $e->getMessage());
}

// Look up certificate
$certNumberUpper = strtoupper($certNumber);

try {
    $stmt = $pdo->prepare("SELECT certificate_number, student_name, program, specialization, issue_date, student_image, image_mime_type, status FROM dhm_certificates WHERE UPPER(certificate_number) = ?");
    $stmt->execute([$certNumberUpper]);
    $certificate = $stmt->fetch();
} catch (PDOException $e) {
    error_log("Certificate lookup error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error. Please try again later.']);
    exit;
}

if ($certificate) {
    $logStmt = $pdo->prepare("INSERT INTO verification_log (certificate_number_searched, ip_address, result) VALUES (?, ?, 'found')");
    $logStmt->execute([$certNumberUpper, $clientIp]);

    $imageDataUri = null;
    if (!empty($certificate['student_image']) && !empty($certificate['image_mime_type'])) {
        $imageDataUri = 'data:' . $certificate['image_mime_type'] . ';base64,' . base64_encode($certificate['student_image']);
    }

    echo json_encode([
        'success' => true,
        'data' => [
            'certificate_number' => htmlspecialchars($certificate['certificate_number'], ENT_QUOTES, 'UTF-8'),
            'student_name'       => htmlspecialchars($certificate['student_name'], ENT_QUOTES, 'UTF-8'),
            'program'            => htmlspecialchars($certificate['program'], ENT_QUOTES, 'UTF-8'),
            'specialization'     => htmlspecialchars($certificate['specialization'] ?? '', ENT_QUOTES, 'UTF-8'),
            'issue_date'         => htmlspecialchars($certificate['issue_date'], ENT_QUOTES, 'UTF-8'),
            'student_image'      => $imageDataUri,
            'status'             => $certificate['status']
        ]
    ]);
} else {
    $logStmt = $pdo->prepare("INSERT INTO verification_log (certificate_number_searched, ip_address, result) VALUES (?, ?, 'not_found')");
    $logStmt->execute([$certNumberUpper, $clientIp]);

    echo json_encode([
        'success' => false,
        'message' => 'Certificate not found. Please check the number and try again.'
    ]);
}
