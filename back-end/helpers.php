<?php
/**
 * Shared helpers. Include AFTER database.php:
 *   require_once __DIR__ . '/database.php';
 *   require_once __DIR__ . '/helpers.php';
 */

/** Trimmed string from $_POST; arrays or missing keys become ''. */
function post_string(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

/** Untrimmed string from $_POST (use for passwords). */
function post_raw(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? $v : '';
}

/** Trimmed string from $_GET; arrays or missing keys become ''. */
function get_string(string $key): string
{
    $v = $_GET[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

/** One name rule for the whole site (letters incl. accents, spaces, . ' -). */
function valid_person_name(string $v, int $min = 2, int $max = 59): bool
{
    $len = mb_strlen($v);
    return $len >= $min && $len <= $max
        && preg_match('/^[\p{L}\p{M}]+(?:(?:\. ?|[ \'-])[\p{L}\p{M}]+)*\.?$/u', $v) === 1; // allows "Juan P. Dela Cruz"
}

/** 8-64 chars, no spaces, at least one lowercase, uppercase and digit. */
function valid_password(string $p): bool
{
    return strlen($p) >= 8 && strlen($p) <= 64
        && !preg_match('/\s/', $p)
        && preg_match('/[a-z]/', $p) && preg_match('/[A-Z]/', $p) && preg_match('/\d/', $p);
}

function client_ip(): string
{
    return substr($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 0, 45);
}

/** Get (or create) a CSRF token stored in the session under $name. */
function csrf_token(string $name): string
{
    if (empty($_SESSION[$name]) || !is_string($_SESSION[$name])) {
        $_SESSION[$name] = bin2hex(random_bytes(32));
    }
    return $_SESSION[$name];
}

function csrf_valid(string $name, string $token): bool
{
    return !empty($_SESSION[$name]) && is_string($_SESSION[$name]) && hash_equals($_SESSION[$name], $token);
}

/**
 * True when a POST was sent by one of this site's own pages. Browsers attach Origin (or Referer) to
 * every POST, so a form hidden on another website (login CSRF, spam bots posting directly) fails this.
 */
function same_origin_post(): bool
{
    $source = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
    if (!is_string($source) || $source === '' || $source === 'null') return false;
    $host = parse_url($source, PHP_URL_HOST);
    if (!is_string($host) || $host === '') return false;
    $port = parse_url($source, PHP_URL_PORT);
    return strcasecmp($host . ($port ? ':' . $port : ''), (string) ($_SERVER['HTTP_HOST'] ?? '')) === 0;
}

/** Short fingerprint of a stored password hash. Sessions created before a password change stop matching. */
function password_fingerprint(string $hash): string
{
    return substr(hash('sha256', $hash), 0, 32);
}

/**
 * Per-IP limit backed by the rate_limits table (database/old/rate_limits.sql). Returns true when this visitor is
 * over $max actions in the last $minutes, otherwise records the action. If the table is missing it never blocks.
 */
function rate_limited(PDO $pdo, string $bucket, int $max, int $minutes): bool
{
    $ip = client_ip();
    try {
        if (random_int(1, 50) === 1) {
            $pdo->exec('DELETE FROM rate_limits WHERE hit_at < (NOW() - INTERVAL 1 DAY)');
        }
        $count = $pdo->prepare('SELECT COUNT(*) FROM rate_limits WHERE bucket = ? AND ip = ? AND hit_at > (NOW() - INTERVAL ' . $minutes . ' MINUTE)');
        $count->execute([$bucket, $ip]);
        if ((int) $count->fetchColumn() >= $max) return true;
        $pdo->prepare('INSERT INTO rate_limits (bucket, ip) VALUES (?, ?)')->execute([$bucket, $ip]);
    } catch (PDOException $e) {
        error_log('Rate limit check failed: ' . $e->getMessage());
    }
    return false;
}

/** HTML-escape. */
function h($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}
