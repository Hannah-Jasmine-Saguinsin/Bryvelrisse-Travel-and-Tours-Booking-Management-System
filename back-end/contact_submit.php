<?php
define('API_MODE', true);
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['success' => false, 'message' => 'Use the contact form to send a message.'], 405);
}

if (!csrf_valid('contact_csrf', post_string('csrf_token'))) {
    json_out(['success' => false, 'message' => 'Your form session expired. Refresh the page and try again.'], 403);
}

// Simple spam guard: one message every 10 seconds per session.
if (time() - (int) ($_SESSION['contact_last_sent'] ?? 0) < 10) {
    json_out(['success' => false, 'message' => 'Please wait a few seconds before sending another message.'], 429);
}

$subjects = [
    'contact' => ['Tour Inquiry', 'Booking', 'Package Pricing', 'Payments', 'Refunds', 'Travel Insurance', 'Visa Assistance', 'Custom Itinerary', 'Other'],
];

$source = post_string('source');
$name = post_string('full_name');
$email = post_string('email');
$phone = post_string('phone');
$subject = post_string('subject');
$message = post_string('message');

if (!isset($subjects[$source])
    || !valid_person_name($name, 2, 100)
    || strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false
    || !preg_match('/^\+63 \d{10}$/', $phone)
    || !in_array($subject, $subjects[$source], true)
    || $message === '' || mb_strlen($message) > 5000) {
    json_out(['success' => false, 'message' => 'Please check your details and message, then try again.'], 422);
}

// The 10-second guard above is per session (a bot just drops its cookie), so also cap each IP.
if (rate_limited($pdo, 'contact', 5, 15)) {
    json_out(['success' => false, 'message' => 'You have sent several messages in a short time. Please wait a few minutes, or call us on +63 942 269 9852.'], 429);
}

$userId = null;
if (!empty($_SESSION['user_id']) && filter_var($_SESSION['user_id'], FILTER_VALIDATE_INT)) {
    $userId = (int) $_SESSION['user_id'];
}

try {
    $stmt = $pdo->prepare('INSERT INTO contact_messages (source, user_id, full_name, email, phone, subject, message)
                           VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$source, $userId, $name, $email, $phone, $subject, $message]);
    $_SESSION['contact_last_sent'] = time();
    json_out(['success' => true]);
} catch (PDOException $e) {
    error_log('Contact message save failed: ' . $e->getMessage());
    json_out(['success' => false, 'message' => 'Your message could not be saved. Please try again later.'], 500);
}
