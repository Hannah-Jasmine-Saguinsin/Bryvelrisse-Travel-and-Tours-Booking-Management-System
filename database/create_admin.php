<?php
// Command line only. From the project folder run:
//   C:\xampp\php\php.exe database\create_admin.php you@example.com "YourPassword1"
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('NO_SESSION', true);
require_once __DIR__ . '/../back-end/database.php';
require_once __DIR__ . '/../back-end/helpers.php';

[$script, $email, $password] = array_pad($argv, 3, '');
$email = strtolower(trim($email));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !valid_password($password)) {
    fwrite(STDERR, "Usage: php create_admin.php email password\nPassword: 8-64 chars with upper, lower and a number, no spaces.\n");
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$find = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$find->execute([$email]);
if ($id = $find->fetchColumn()) {
    $pdo->prepare("UPDATE users SET role = 'admin', password = ? WHERE id = ?")->execute([$hash, $id]);
    echo "Existing user promoted to admin and password updated.\n";
} else {
    $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES ('Site Admin', ?, NULL, ?, 'admin')")->execute([$email, $hash]);
    echo "Admin created.\n";
}
