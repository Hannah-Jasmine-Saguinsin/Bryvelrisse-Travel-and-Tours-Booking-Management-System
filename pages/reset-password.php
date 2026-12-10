<?php
require_once __DIR__ . '/../back-end/database.php';
require_once __DIR__ . '/../back-end/helpers.php';

$csrf = csrf_token('reset_csrf');
$message = '';
$success = false;

$token = $_POST['token'] ?? $_GET['token'] ?? '';
$token = is_string($token) ? $token : '';
$reset = null;

if (preg_match('/^[a-f0-9]{64}$/D', $token)) {
    try {
        $stmt = $pdo->prepare('SELECT id, user_id FROM password_resets
                               WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1');
        $stmt->execute([hash('sha256', $token)]);
        $reset = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        error_log('Reset lookup failed: ' . $e->getMessage());
    }
}

if ($reset && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = post_raw('new_password');
    $confirm = post_raw('confirm_password');
    if (!csrf_valid('reset_csrf', post_string('csrf_token'))) {
        $message = 'Your session expired. Please reload the page and try again.';
    } elseif ($password !== $confirm) {
        $message = 'The passwords do not match.';
    } elseif (!valid_password($password)) {
        $message = 'Password needs 8-64 characters with uppercase, lowercase and a number, and no spaces.';
    } else {
        try {
            $pdo->beginTransaction();
            $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $reset['user_id']]);
            $pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = ?')->execute([$reset['id']]);
            $pdo->prepare('DELETE FROM login_attempts WHERE email = (SELECT email FROM users WHERE id = ?)')->execute([$reset['user_id']]);
            $pdo->commit();
            $success = true;
            unset($_SESSION['reset_csrf']);
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log('Password reset failed: ' . $e->getMessage());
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
    <title>Reset Password | Bryvelrisse Travel and Tours</title>

    <!-- Icons (Font Awesome, stored locally) -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles: global first, then this page -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">

    <!-- Scripts (defer = run after the HTML has loaded) -->
    <script src="../assets/js/reset-password.js" defer></script>
</head>
<body class="auth-page">
<main class="auth-card">
    <a href="../index.php" class="auth-logo" aria-label="Bryvelrisse Travel and Tours home"><img src="../assets/images/Bryvelrisse-Logo.png" alt="Bryvelrisse Travel and Tours"></a>

    <?php if ($success): ?>
        <h1>Password Updated</h1>
        <p class="auth-sub">You can now sign in with your new password.</p>
        <a class="auth-btn auth-btn-link" href="login.php">Go to login</a>
    <?php elseif (!$reset): ?>
        <h1>Link Not Valid</h1>
        <div class="auth-alert error" role="alert">This reset link is invalid, expired or already used.</div>
        <a class="auth-btn auth-btn-link" href="forgot-password.php">Request a new link</a>
    <?php else: ?>
        <h1>Choose a New Password</h1>
        <p class="auth-sub">Use at least 8 characters with uppercase, lowercase and a number.</p>
        <?php if ($message !== ''): ?><div class="auth-alert error" role="alert"><?= h($message) ?></div><?php endif; ?>
        <form method="post" action="reset-password.php" id="resetForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
            <input type="hidden" name="token" value="<?= h($token) ?>">
            <div class="auth-field">
                <label for="new_password">New password</label>
                <input type="password" id="new_password" name="new_password" autocomplete="new-password" minlength="8" maxlength="64" required>
            </div>
            <div class="auth-field">
                <label for="confirm_password">Confirm new password</label>
                <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" minlength="8" maxlength="64" required>
                <small id="matchHint"></small>
            </div>
            <button class="auth-btn" type="submit">Update password</button>
        </form>
    <?php endif; ?>
    <a class="auth-link" href="login.php">&larr; Back to login</a>
</main>
</body>
</html>
