<?php
require_once __DIR__ . '/../back-end/database.php';
require_once __DIR__ . '/../back-end/helpers.php';

// How the reset link reaches the user:
//   - On XAMPP (browsing on this computer): DEMO MODE shows the link on screen, because XAMPP cannot send email.
//   - Online: the link is emailed. This needs SITE_URL and MAIL_FROM in back-end/config.php.
// The on-screen link is never shown to other computers: typing a stranger's email would hand over their account.
const RESET_DEMO_MODE = true;
const RESET_LIFETIME_MINUTES = 30;
$showDemoLink = RESET_DEMO_MODE && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);

// Emails the reset link. Returns true when the email was handed to the mail server.
function sendResetEmail($email, $token)
{
    if (!defined('SITE_URL') || !defined('MAIL_FROM')) {
        error_log('Password reset email not sent: SITE_URL and MAIL_FROM are missing in back-end/config.php');
        return false;
    }

    // The link uses SITE_URL from config.php, never the address the visitor typed (that could be faked)
    $link = rtrim(SITE_URL, '/') . '/pages/reset-password.php?token=' . $token;

    $subject = 'Reset your Bryvelrisse password';
    $body = "Hello,\r\n\r\n"
        . "We received a request to reset the password of your Bryvelrisse Travel and Tours account.\r\n"
        . "Open this link to choose a new password (it works once and expires in " . RESET_LIFETIME_MINUTES . " minutes):\r\n\r\n"
        . $link . "\r\n\r\n"
        . "If you did not ask for this, you can ignore this email. Your password stays the same.\r\n\r\n"
        . "Bryvelrisse Travel and Tours\r\n";
    $headers = 'From: Bryvelrisse Travel and Tours <' . MAIL_FROM . ">\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n";

    $sent = mail($email, $subject, $body, $headers);
    if (!$sent) {
        error_log('Password reset email could not be sent to ' . $email);
    }
    return $sent;
}

$csrf = csrf_token('reset_csrf');
$message = '';
$done = false;
$resetLink = null;
$email = get_string('email');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(post_string('email'));
    if (!csrf_valid('reset_csrf', post_string('csrf_token'))) {
        $message = 'Your session expired. Please reload the page and try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $message = 'Please enter a valid email address.';
    } elseif (rate_limited($pdo, 'reset', 5, 15)) {
        $message = 'Too many reset requests from this connection. Please wait 15 minutes and try again.';
    } else {
        try {
            $find = $pdo->prepare('SELECT id FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
            $find->execute([$email]);
            $userId = $find->fetchColumn();
            if ($userId) {
                $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$userId]);
                $token = bin2hex(random_bytes(32));
                $pdo->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at)
                               VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ' . RESET_LIFETIME_MINUTES . ' MINUTE))')
                    ->execute([$userId, hash('sha256', $token)]);
                if ($showDemoLink) {
                    $resetLink = 'reset-password.php?token=' . $token;
                } else {
                    sendResetEmail($email, $token);
                }
            }
            // Same answer whether or not the email exists, so the form cannot be used to find registered emails.
            $done = true;
        } catch (PDOException $e) {
            error_log('Password reset request failed: ' . $e->getMessage());
            $message = 'Something went wrong. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Bryvelrisse Travel and Tours</title>

    <!-- Icons (Font Awesome, stored locally) -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles: global first, then this page -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body class="auth-page">
<main class="auth-card">
    <a href="../index.php" class="auth-logo" aria-label="Bryvelrisse Travel and Tours home"><img src="../assets/images/Bryvelrisse-Logo.png" alt="Bryvelrisse Travel and Tours"></a>
    <h1>Forgot Password</h1>
    <p class="auth-sub">Enter your registered email and we'll send you a link to choose a new password.</p>

    <?php if ($message !== ''): ?><div class="auth-alert error" role="alert"><?= h($message) ?></div><?php endif; ?>

    <?php if ($done): ?>
        <div class="auth-alert ok" role="status">If that email is registered, <?= $showDemoLink ? 'a reset link has been created' : 'we have emailed you a reset link (check your spam folder too)' ?>. It expires in <?= RESET_LIFETIME_MINUTES ?> minutes.</div>
        <?php if ($resetLink): ?>
            <div class="demo-box"><strong>Demo mode: no email is sent.</strong>Use this link instead: <a href="<?= h($resetLink) ?>"><?= h($resetLink) ?></a></div>
        <?php endif; ?>
    <?php else: ?>
        <form method="post" action="forgot-password.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
            <div class="auth-field">
                <label for="email">Registered email</label>
                <input type="email" id="email" name="email" placeholder="juan@email.com" autocomplete="email" maxlength="150" required value="<?= h($email) ?>">
            </div>
            <button class="auth-btn" type="submit">Create reset link</button>
        </form>
    <?php endif; ?>
    <a class="auth-link" href="login.php">&larr; Back to login</a>
</main>
</body>
</html>
