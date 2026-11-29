<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, bool $success, string $message): never
{
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, false, 'Please submit the contact form to send a message.');
}

$fullName = trim((string)($_POST['full_name'] ?? ''));
$email    = trim((string)($_POST['email'] ?? ''));
$subject  = trim((string)($_POST['subject'] ?? ''));
$message  = trim((string)($_POST['message'] ?? ''));

if ($fullName === '' || $email === '' || $subject === '' || $message === '') {
    respond(400, false, 'Please complete all fields.');
}
if (mb_strlen($fullName) > 150 || mb_strlen($email) > 254 ||
    mb_strlen($subject) > 200 || mb_strlen($message) > 10000) {
    respond(400, false, 'One or more fields exceed the allowed length.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(400, false, 'Please enter a valid email address.');
}

try {
    require __DIR__ . '/db.php';
    $pdo = getDatabaseConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (full_name, email, subject, message)
         VALUES (:full_name, :email, :subject, :message)'
    );
    $stmt->execute([
        ':full_name' => $fullName,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message,
    ]);
    respond(200, true, 'Thank you! Your message has been received by Kanti Student Club.');
} catch (Throwable $e) {
    // Log technical details on the server; do not expose database credentials/errors to visitors.
    error_log('Contact form submission failed: ' . $e->getMessage());
    respond(500, false, 'We could not save your message right now. Please try again later.');
}
