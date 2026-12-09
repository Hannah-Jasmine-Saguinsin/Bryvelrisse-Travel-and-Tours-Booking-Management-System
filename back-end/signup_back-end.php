<?php
define('API_MODE', true); // if the database is down, answer in JSON (the page script expects JSON)
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['success' => false, 'message' => 'Invalid request.'], 405);
}
if (!same_origin_post()) {
    json_out(['success' => false, 'message' => 'Please create your account from the Bryvelrisse sign-up page.'], 403);
}

$first = post_string('first_name');
$last = post_string('last_name');
$email = strtolower(post_string('email'));
$phone = preg_replace('/[\s\-()]/', '', post_string('phone'));
$password = post_raw('password');
$confirm = post_raw('confirm_password');

// Names are capped at 59 so "first last" always fits users.full_name VARCHAR(120).
if (!valid_person_name($first)) {
    json_out(['success' => false, 'message' => 'Please enter a valid first name.'], 400);
}
if (!valid_person_name($last)) {
    json_out(['success' => false, 'message' => 'Please enter a valid last name.'], 400);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    json_out(['success' => false, 'message' => 'Please enter a valid email address.'], 400);
}
if (!preg_match('/^\+639\d{9}$/', $phone)) {
    json_out(['success' => false, 'message' => 'Enter a valid PH mobile number (9XX XXX XXXX).'], 400);
}
if (!valid_password($password)) {
    json_out(['success' => false, 'message' => 'Password needs 8-64 characters with uppercase, lowercase and a number, and no spaces.'], 400);
}
if ($password !== $confirm) {
    json_out(['success' => false, 'message' => 'Passwords do not match.'], 400);
}

// Checked after validation, so typing mistakes do not use up the allowance.
if (rate_limited($pdo, 'signup', 5, 60)) {
    json_out(['success' => false, 'message' => 'Too many accounts were created from this connection. Please try again in an hour.'], 429);
}

try {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        json_out(['success' => false, 'message' => 'That email is already registered. Try signing in instead.'], 409);
    }

    $fullName = $first . ' ' . $last;
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, 'customer')");
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt->execute([$fullName, $email, $phone, $passwordHash]);
    $userId = (int) $pdo->lastInsertId();
} catch (PDOException $e) {
    // The unique email index also protects against simultaneous duplicate submissions.
    if ($e->getCode() === '23000') {
        json_out(['success' => false, 'message' => 'That email is already registered. Try signing in instead.'], 409);
    }
    error_log('Signup failed: ' . $e->getMessage());
    json_out(['success' => false, 'message' => 'Unable to create your account right now. Please try again.'], 500);
}

session_regenerate_id(true);
$_SESSION['user_id'] = $userId;
$_SESSION['full_name'] = $fullName;
$_SESSION['first_name'] = $first;
$_SESSION['email'] = $email;
$_SESSION['role'] = 'customer';
$_SESSION['pw_fp'] = password_fingerprint($passwordHash);
$next = $_SESSION['after_login'] ?? '';
unset($_SESSION['after_login']);
$next = in_array($next, ['account.php', 'booking.php'], true) ? $next : '';
json_out(['success' => true, 'name' => $first, 'role' => 'customer', 'redirect' => $next !== '' ? $next : '../index.php']);
