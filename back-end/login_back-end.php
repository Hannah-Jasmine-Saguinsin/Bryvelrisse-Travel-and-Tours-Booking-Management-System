<?php
define('API_MODE', true); // if the database is down, answer in JSON (the page script expects JSON)
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['success' => false, 'message' => 'Invalid request.'], 405);
}

if (!same_origin_post()) {
    json_out(['success' => false, 'message' => 'Please sign in from the Bryvelrisse login page.'], 403);
}

const LOGIN_MAX_FAILURES = 5;         // failed attempts allowed per email + IP ...
const LOGIN_MAX_FAILURES_PER_IP = 20; // ... and per IP across all emails (stops password spraying) ...
const LOGIN_WINDOW_MINUTES = 15;      // ... within this many minutes

$email = strtolower(post_string('email'));
$password = post_raw('password');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '' || strlen($password) > 64) {
    json_out(['success' => false, 'message' => 'Please enter a valid email and password.'], 400);
}
$ip = client_ip();

try {
    // Throttle: too many recent failures for this email from this IP.
    $count = $pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip = ? AND attempted_at > (NOW() - INTERVAL ' . LOGIN_WINDOW_MINUTES . ' MINUTE)');
    $count->execute([$email, $ip]);
    $ipCount = $pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > (NOW() - INTERVAL ' . LOGIN_WINDOW_MINUTES . ' MINUTE)');
    $ipCount->execute([$ip]);
    if ((int) $count->fetchColumn() >= LOGIN_MAX_FAILURES || (int) $ipCount->fetchColumn() >= LOGIN_MAX_FAILURES_PER_IP) {
        json_out(['success' => false, 'message' => 'Too many failed attempts. Please try again in ' . LOGIN_WINDOW_MINUTES . ' minutes.'], 429);
    }

    $stmt = $pdo->prepare('SELECT id, full_name, email, password, role, is_active FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Always do one hash operation so unknown emails take about as long as wrong passwords.
    $ok = $user ? password_verify($password, $user['password']) : (password_hash($password, PASSWORD_DEFAULT) === false);

    if (!$user || !$ok) {
        $pdo->prepare('INSERT INTO login_attempts (email, ip) VALUES (?, ?)')->execute([$email, $ip]);
        $pdo->exec('DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)');
        $pdo->exec('DELETE FROM password_resets WHERE expires_at < (NOW() - INTERVAL 7 DAY) OR used_at < (NOW() - INTERVAL 7 DAY)');
        json_out(['success' => false, 'message' => 'Invalid email or password.'], 401);
    }

    if ((int) $user['is_active'] !== 1) {
        json_out(['success' => false, 'message' => 'This account has been deactivated. Please contact us.'], 403);
    }
    $pdo->prepare('DELETE FROM login_attempts WHERE email = ?')->execute([$email]);
} catch (PDOException $e) {
    error_log('Login failed: ' . $e->getMessage());
    json_out(['success' => false, 'message' => 'Unable to sign in right now. Please try again.'], 500);
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['first_name'] = preg_split('/\s+/', trim($user['full_name']))[0] ?? $user['full_name'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];
$_SESSION['pw_fp'] = password_fingerprint($user['password']);
$next = $_SESSION['after_login'] ?? '';
unset($_SESSION['after_login']);
$next = in_array($next, ['account.php', 'booking.php'], true) ? $next : '';

json_out([
    'success' => true,
    'name' => $_SESSION['first_name'],
    'role' => $user['role'],
    'redirect' => $next !== '' ? $next : ($user['role'] === 'admin' ? '../admin/dashboard.php' : '../index.php'),
]);
