<?php
/**
 * Bryvelrisse Travel and Tours - database.php
 * Connects to MySQL and starts a hardened session.
 * The tables come from database/bryvelrisse_travel.sql (import it once in phpMyAdmin).
 * Online: the database details go in back-end/config.php (see config.sample.php).
 *
 * Usage:  require_once __DIR__ . '/database.php';  // gives you $pdo
 */

// Earliest departure date the site sells. Change it here only.
// Queries should use:  d.depart_date >= GREATEST(CURDATE(), ?)  with MIN_DEPARTURE_DATE as the parameter.
const MIN_DEPARTURE_DATE = '2026-12-01';

if (!defined('NO_SESSION') && session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ---- XAMPP defaults ----
$DB_HOST = 'localhost';
$DB_NAME = 'bryvelrisse_travel';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORT = 3306;

// ---- Online hosting ----
// On the web host, copy config.sample.php to config.php and fill in the hosting database details.
// When config.php exists it replaces the XAMPP values above. (XAMPP does not need it.)
if (is_file(__DIR__ . '/config.php')) {
    require __DIR__ . '/config.php';
}

// Philippine time for PHP dates (the database connection is set to the same time zone below)
date_default_timezone_set('Asia/Manila');

try {
    $pdo = new PDO("mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    // Web hosts often run their database on UTC. This makes NOW() and saved times use Philippine time.
    $pdo->exec("SET time_zone = '+08:00'");
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    if (defined('API_MODE') && API_MODE) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'We could not save this right now. Please try again in a few minutes, or call us on +63 942 269 9852.']);
    } else {
        echo 'The site is temporarily unavailable. Please try again in a few minutes, or call us on +63 942 269 9852.';
    }
    exit;
}

/*
 * Signed-in accounts are re-checked against the database on every request, on every page and endpoint.
 * If an admin deactivates (or deletes) an account, that person is signed out everywhere on their next
 * click, instead of staying logged in until their session expires.
 * Works with or without database/old/soft_delete.sql (without it, only deleted accounts are caught).
 */
if (!defined('NO_SESSION') && !empty($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([(int) $_SESSION['user_id']]);
        $sessionUser = $stmt->fetch();
        $sessionValid = $sessionUser && (!array_key_exists('is_active', $sessionUser) || (int) $sessionUser['is_active'] === 1);
        $sessionNotice = 'deactivated';
        // A password change (by the user, a reset link or an admin) signs out every other device.
        if ($sessionValid && !empty($_SESSION['pw_fp'])
            && !hash_equals(substr(hash('sha256', (string) $sessionUser['password']), 0, 32), (string) $_SESSION['pw_fp'])) {
            $sessionValid = false;
            $sessionNotice = 'password_changed';
        }
        unset($stmt, $sessionUser);
    } catch (PDOException $e) {
        error_log('Session account check failed: ' . $e->getMessage());
        $sessionValid = true; // a database hiccup should not log everyone out
    }
    if (!$sessionValid) {
        $_SESSION = ['account_notice' => $sessionNotice ?? 'deactivated']; // read once by login.php
        session_regenerate_id(true);
        // Page visits go to the login page, which explains what happened. Back-end endpoints
        // (form submissions answered in JSON) just carry on as a signed-out visitor.
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
        $scriptDir = basename(dirname($script));
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && $scriptDir !== 'back-end' && basename($script) !== 'login.php') {
            if ($scriptDir === 'admin') {
                $loginPage = '../pages/login.php';
            } elseif ($scriptDir === 'pages') {
                $loginPage = 'login.php';
            } else {
                $loginPage = 'pages/login.php';
            }
            header('Location: ' . $loginPage);
            exit;
        }
        unset($script, $scriptDir);
    }
    unset($sessionValid, $sessionNotice);
}

function json_out(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: ../pages/login.php');
        exit;
    }
}

function require_admin(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: ../pages/login.php');
        exit;
    }
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Access denied.');
    }
    // Re-check the database every time, so an admin who was demoted or deleted loses access immediately
    // instead of keeping the role stored in their old session.
    global $pdo;
    if (isset($pdo) && $pdo instanceof PDO) {
        $stmt = $pdo->prepare('SELECT role FROM users WHERE id = ? AND is_active = 1');
        $stmt->execute([(int) $_SESSION['user_id']]);
        if ($stmt->fetchColumn() !== 'admin') {
            $_SESSION = [];
            http_response_code(403);
            exit('Access denied.');
        }
    }
}
