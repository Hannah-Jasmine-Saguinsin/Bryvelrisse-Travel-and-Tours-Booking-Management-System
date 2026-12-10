<?php
/**
 * Logs the visitor out.
 * Logging out changes state, so it only works as a POST with the token from the navbar form.
 * (A plain link could be triggered by any other website, e.g. through an <img src=".../logout.php">.)
 */
require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (is_string($token) && !empty($_SESSION['logout_csrf']) && hash_equals($_SESSION['logout_csrf'], $token)) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $p['path'],
                'domain'   => $p['domain'],
                'secure'   => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => 'Lax',
            ]);
        }
        session_destroy();
    }
}

// Opening this address directly (GET) just goes home and does not log anyone out.
header('Location: ../index.php');
exit;
