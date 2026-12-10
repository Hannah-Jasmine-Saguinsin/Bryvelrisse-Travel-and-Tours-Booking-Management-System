<?php
// booking_inquiry.php - saves a booking inquiry sent by assets/js/booking.js
// It always answers in JSON, for example {"success": true, "inquiry_id": 12}
//
// Checks, in order:
//   1. The request is a POST with a valid security token (CSRF)
//   2. The same form was not already saved (double-click protection)
//   3. Every field is valid
//   4. The visitor has not sent too many inquiries in the last hour
//   5. The chosen package and date are still available
// Then the inquiry is saved with a prepared statement (safe from SQL injection).

define('API_MODE', true); // if the database is down, answer in JSON (the page script expects JSON)
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['success' => false, 'message' => 'Use the booking form to submit an inquiry.'], 405);
}

// ---------- 1. Security token ----------
if (!csrf_valid('booking_csrf_token', post_string('csrf_token'))) {
    json_out(['success' => false, 'message' => 'Your form session expired. Refresh the booking page and try again.'], 403);
}

// ---------- 2. Double submissions ----------
// booking.php gives every form a random request_token. If this token was already saved,
// we answer with the same inquiry instead of saving it twice.
$requestToken = post_string('request_token');
if (!preg_match('/^[a-f0-9]{64}$/D', $requestToken)) {
    json_out(['success' => false, 'message' => 'This form submission is invalid. Refresh the booking page and try again.'], 422);
}

$savedInquiryId = $_SESSION['booking_inquiry_results'][$requestToken] ?? null;
if (is_int($savedInquiryId) && $savedInquiryId > 0) {
    json_out(['success' => true, 'inquiry_id' => $savedInquiryId, 'duplicate' => true]);
}

// ---------- 3. Read and check the fields ----------

// Reads a whole number between $minimum and 99. Returns null when it is not valid.
function readCount($key, $minimum)
{
    $value = post_string($key);
    if (!preg_match('/^(0|[1-9][0-9]*)$/D', $value)) {
        return null;
    }

    $number = (int) $value;
    if ($number < $minimum || $number > 99) {
        return null;
    }
    return $number;
}

// Letters (including ñ, é ...) with a space, dash, apostrophe or dot ("P. ") between words
function isValidName($name)
{
    return preg_match('/^[\p{L}\p{M}]+(?:(?:\. ?|[ \'-])[\p{L}\p{M}]+)*\.?$/u', $name) === 1 && strlen($name) <= 100;
}

$packageId       = filter_var(post_string('package_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$departureId     = filter_var(post_string('departure_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$firstName       = post_string('first_name');
$lastName        = post_string('last_name');
$email           = post_string('email');
$phone           = post_string('phone');
$adults          = readCount('adults', 1);
$children        = readCount('children', 0);
$seniorsPwd      = readCount('seniors_pwd', 0); // required: 0 means "none"
$tripType        = post_string('trip_type');
$budgetRange     = post_string('budget_range');
$specialRequests = post_string('special_requests');

$validTripTypes = ['Package Tour', 'Custom Itinerary', 'Honeymoon', 'Family', 'Group', 'Business'];

$errors = [];
if ($packageId === false || $departureId === false) {
    $errors[] = 'package';
}
if (!isValidName($firstName) || !isValidName($lastName)) {
    $errors[] = 'name';
}
if (strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors[] = 'email';
}
if (!preg_match('/^[0-9+().\s-]{6,30}$/D', $phone) || !preg_match('/[0-9]/', $phone)) {
    $errors[] = 'phone';
}
if ($adults === null || $children === null) {
    $errors[] = 'group size';
}
// Seniors / PWD cannot be more than the whole group
if ($seniorsPwd === null || ($adults !== null && $children !== null && $seniorsPwd > $adults + $children)) {
    $errors[] = 'seniors';
}
if (!in_array($tripType, $validTripTypes, true)) {
    $errors[] = 'trip type';
}
if (strlen($budgetRange) > 80 || strlen($specialRequests) > 5000) {
    $errors[] = 'too long';
}
if (post_string('consent') !== '1') {
    $errors[] = 'consent';
}

if ($errors) {
    json_out(['success' => false, 'message' => 'Please check the traveler details, group size, the senior citizen / PWD answer and consent, then try again.'], 422);
}

// ---------- 4. Too many inquiries? ----------
// Checked after the duplicate check, so honest retries never count. Limit: 6 per hour per IP address.
if (rate_limited($pdo, 'booking', 6, 60)) {
    json_out(['success' => false, 'message' => 'You have sent several inquiries in the last hour. Please wait a little, or call us on +63 942 269 9852.'], 429);
}

try {
    // ---------- 5. Is the package and date still available? ----------
    $check = $pdo->prepare("SELECT p.id
        FROM packages p
        INNER JOIN package_departures d ON d.package_id = p.id
        WHERE p.id = ? AND d.id = ?
          AND p.is_active = 1 AND d.status = 'available'
          AND d.depart_date >= GREATEST(CURDATE(), ?)
        LIMIT 1");
    $check->execute([$packageId, $departureId, MIN_DEPARTURE_DATE]);
    if (!$check->fetchColumn()) {
        json_out(['success' => false, 'message' => 'That package departure is no longer available. Please choose another departure.'], 409);
    }

    // Logged-in customers: link the inquiry to their account (if the account still exists)
    $userId = null;
    if (!empty($_SESSION['user_id'])) {
        $userCheck = $pdo->prepare('SELECT id FROM users WHERE id = ?');
        $userCheck->execute([(int) $_SESSION['user_id']]);
        $foundId = $userCheck->fetchColumn();
        if ($foundId) {
            $userId = (int) $foundId;
        }
    }

    // Save the inquiry
    $insert = $pdo->prepare("INSERT INTO booking_inquiries
        (user_id, package_id, package_departure_id, first_name, last_name, email, phone,
         adults, children, seniors_pwd, trip_type, budget_range, special_requests)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insert->execute([
        $userId,
        $packageId,
        $departureId,
        $firstName,
        $lastName,
        $email,
        $phone,
        $adults,
        $children,
        $seniorsPwd,
        $tripType,
        $budgetRange !== '' ? $budgetRange : null,
        $specialRequests !== '' ? $specialRequests : null,
    ]);
    $inquiryId = (int) $pdo->lastInsertId();

    // Remember this request token, so a second click returns the same inquiry (keep the last 100)
    if (!isset($_SESSION['booking_inquiry_results']) || !is_array($_SESSION['booking_inquiry_results'])) {
        $_SESSION['booking_inquiry_results'] = [];
    }
    $_SESSION['booking_inquiry_results'][$requestToken] = $inquiryId;
    if (count($_SESSION['booking_inquiry_results']) > 100) {
        $_SESSION['booking_inquiry_results'] = array_slice($_SESSION['booking_inquiry_results'], -100, null, true);
    }

    json_out(['success' => true, 'inquiry_id' => $inquiryId]);
} catch (PDOException $e) {
    error_log('Booking inquiry save failed: ' . $e->getMessage());
    json_out(['success' => false, 'message' => 'The inquiry could not be saved. Please try again later.'], 500);
}
