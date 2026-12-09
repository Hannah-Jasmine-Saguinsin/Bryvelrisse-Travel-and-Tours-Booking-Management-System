<?php
// config.sample.php - settings for the ONLINE website.
//
// How to use on your web host:
//   1. Copy this file and name the copy config.php (in this same back-end folder)
//   2. Fill in the database details your host gave you (control panel > Databases / MySQL)
//   3. Fill in SITE_URL, the address of the website
//
// config.php holds a password: never share it or put it on GitHub.
// On XAMPP you do not need config.php at all.

// Database (from your hosting control panel)
$DB_HOST = 'localhost';          // most hosts use localhost
$DB_NAME = 'u123456_bryvelrisse'; // the database name, often with a prefix like u123456_
$DB_USER = 'u123456_admin';       // the database user
$DB_PASS = 'change-me';           // the database user's password
$DB_PORT = 3306;

// The website address, without a slash at the end. Used in the "reset your password" email.
// Example: 'https://www.bryvelrissetravel.com' or 'https://example.com/bryvelrisse'
const SITE_URL = 'https://www.example.com';

// The email address the password reset emails are sent from.
// Use an address on your own domain (create it in the hosting control panel), or emails may be marked as spam.
const MAIL_FROM = 'no-reply@example.com';

// Never show PHP error details to visitors on the live site (they are still written to the error log)
ini_set('display_errors', '0');
