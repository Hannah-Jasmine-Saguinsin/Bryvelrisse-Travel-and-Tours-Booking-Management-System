<?php
// booking.php - the 4-step booking inquiry form
// This file loads every bookable package from the database and passes it to assets/js/booking.js,
// which builds the steps. The form is sent to back-end/booking_inquiry.php.

require_once __DIR__ . '/../back-end/database.php';
require_once __DIR__ . '/../back-end/helpers.php';

// ---------- Values from the home page search (booking.php?destination=...&date=...&adults=...&children=...) ----------
$initialDestination = get_string('destination');

// The date must be a real date written as YYYY-MM-DD
$initialDate = '';
$requestedDate = get_string('date');
if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $requestedDate, $parts) && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
    $initialDate = $requestedDate;
}

// Reads a number of travelers from the URL. Anything that is not a whole number uses the default.
function readTravelerCount($key, $default, $minimum)
{
    $value = get_string($key);
    if (!preg_match('/^(0|[1-9][0-9]*)$/D', $value)) {
        return $default;
    }

    $count = (int) $value;
    if ($count < $minimum) {
        return $default;
    }
    return $count;
}

$initialAdults = readTravelerCount('adults', 1, 1);
$initialChildren = readTravelerCount('children', 0, 0);

// ---------- Logged-in customers: their details are filled in for them ----------
$bookingUser = null;
if (!empty($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare('SELECT full_name, email, phone FROM users WHERE id = ?');
        $stmt->execute([(int) $_SESSION['user_id']]);
        $bookingUser = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        error_log('Booking prefill failed: ' . $e->getMessage());
    }
}

// ---------- Load the packages ----------
// Only active packages with at least one available departure on or after MIN_DEPARTURE_DATE.
try {
    // Destination buttons for step 1
    $stmt = $pdo->prepare("SELECT DISTINCT p.destination
        FROM packages p
        INNER JOIN package_departures d ON d.package_id = p.id
        WHERE p.is_active = 1 AND d.status = 'available' AND d.depart_date >= GREATEST(CURDATE(), ?)
        ORDER BY p.destination");
    $stmt->execute([MIN_DEPARTURE_DATE]);
    $bookingDestinations = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // The packages
    $stmt = $pdo->prepare("SELECT p.id, p.name, p.destination, p.description, p.duration_days, p.duration_nights,
            p.airline, p.min_pax, p.inclusions, p.exclusions
        FROM packages p
        WHERE p.is_active = 1
          AND EXISTS (SELECT 1 FROM package_departures d
                      WHERE d.package_id = p.id AND d.status = 'available'
                        AND d.depart_date >= GREATEST(CURDATE(), ?))
        ORDER BY p.destination, p.name");
    $stmt->execute([MIN_DEPARTURE_DATE]);
    $bookingPackages = $stmt->fetchAll();

    // Departure dates (package id => list of dates)
    $stmt = $pdo->prepare("SELECT id, package_id, depart_date, return_date, departure_city,
            duration_days, duration_nights, surcharge_note
        FROM package_departures
        WHERE status = 'available' AND depart_date >= GREATEST(CURDATE(), ?)
        ORDER BY depart_date, departure_city");
    $stmt->execute([MIN_DEPARTURE_DATE]);
    $departuresByPackage = [];
    foreach ($stmt->fetchAll() as $row) {
        $departuresByPackage[(int) $row['package_id']][] = $row;
    }

    // Extra charges for some dates, like peak season (departure id => list of surcharges)
    $surchargesByDeparture = [];
    $stmt = $pdo->query("SELECT package_departure_id, rule_label, amount, currency, surcharge_basis
        FROM package_departure_surcharges ORDER BY package_departure_id, rule_order");
    foreach ($stmt->fetchAll() as $row) {
        $surchargesByDeparture[(int) $row['package_departure_id']][] = $row;
    }

    // Day-by-day itinerary (package id => list of days)
    $itineraryByPackage = [];
    $stmt = $pdo->query("SELECT package_id, day_order, day_label, location, meals, activities
        FROM package_itinerary_days ORDER BY package_id, day_order");
    foreach ($stmt->fetchAll() as $row) {
        $itineraryByPackage[(int) $row['package_id']][] = $row;
    }

    // Prices (package id => list of prices)
    $pricesByPackage = [];
    $stmt = $pdo->query("SELECT package_id, tier_label, group_size_label, amount, currency, price_basis
        FROM package_price_tiers ORDER BY package_id, id");
    foreach ($stmt->fetchAll() as $row) {
        $pricesByPackage[(int) $row['package_id']][] = $row;
    }

    // Put everything together, one package at a time
    foreach ($bookingPackages as $index => $package) {
        $id = (int) $package['id'];

        $departures = $departuresByPackage[$id] ?? [];
        foreach ($departures as $d => $departure) {
            $departures[$d]['surcharges'] = $surchargesByDeparture[(int) $departure['id']] ?? [];
        }

        $bookingPackages[$index]['departures'] = $departures;
        $bookingPackages[$index]['itinerary'] = $itineraryByPackage[$id] ?? [];
        $bookingPackages[$index]['prices'] = $pricesByPackage[$id] ?? [];
    }
} catch (PDOException $e) {
    error_log('Booking catalog load failed: ' . $e->getMessage());
    http_response_code(500);
    exit('The booking catalog is temporarily unavailable. Please try again later.');
}

// Security token: back-end/booking_inquiry.php only accepts the form when this token matches
csrf_token('booking_csrf_token');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Book a Bryvelrisse tour package in four short steps. No payment now: a travel consultant confirms everything with you first.">
    <title>Book a Trip | Bryvelrisse Travel and Tours</title>

    <!-- Icons (Font Awesome, stored locally) -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles: global first, then this page -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/booking.css">

    <!-- Scripts (defer = run after the HTML has loaded) -->
    <script src="../assets/js/navbar.js" defer></script>
    <script src="../assets/js/booking.js" defer></script>
</head>
<body>

<?php
$activePage = 'booking';
$root = '../';
include __DIR__ . '/../includes/navbar.php';
?>

<!-- Hero -->
<header class="booking-hero">
    <p class="booking-hero__accent">Four short steps</p>
    <h1 class="booking-hero__title">Book your journey</h1>
    <p class="booking-hero__sub">No payment now. Send your inquiry and a travel consultant will contact you within 1 to 3 working days to plan the details with you.</p>
</header>

<!-- Stepper -->
<div class="stepper-wrap">
    <ol class="stepper" id="stepper" aria-label="Booking progress">
        <li class="step active" data-step="1" aria-current="step"><span class="step__num">1</span><span class="step__label">Trip</span></li>
        <li class="step" data-step="2"><span class="step__num">2</span><span class="step__label">Dates</span></li>
        <li class="step" data-step="3"><span class="step__num">3</span><span class="step__label">Travelers</span></li>
        <li class="step" data-step="4"><span class="step__num">4</span><span class="step__label">Review</span></li>
    </ol>
    <p class="step-now" id="stepNow" aria-hidden="true">Step 1 of 4: Trip</p>
</div>

<!-- Main -->
<main class="booking-layout" id="bookingTop">
    <div class="booking-card" id="bookingCard">
        <div class="progress-bar-wrap" aria-hidden="true"><div class="progress-bar" id="progressBar"></div></div>

        <!-- Step 1: destination + package -->
        <section class="form-panel active" id="panel1" aria-labelledby="title1">
            <?php if (empty($_SESSION['user_id'])): ?>
            <div class="note-banner"><i class="fa-solid fa-circle-info" aria-hidden="true"></i><span><a href="login.php">Log in now</a> before you start to save this booking in your account and prefill your details.</span></div>
            <?php else: ?>
            <div class="note-banner"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Booking as <strong><?= h($_SESSION['first_name'] ?? 'you') ?></strong>. This inquiry will be saved in <a href="account.php">your account</a>.</span></div>
            <?php endif; ?>

            <h2 class="panel-title" id="title1" tabindex="-1">Where would you like to go?</h2>
            <p class="panel-sub">Pick a destination, then choose one of its packages.</p>

            <div class="block">
                <div class="dest-grid" id="destGrid" role="group" aria-label="Destinations">
                    <?php foreach ($bookingDestinations as $destination): ?>
                        <button class="dest-chip" type="button" data-val="<?= h($destination) ?>" aria-pressed="false"><i class="fa-solid fa-location-dot" aria-hidden="true"></i><?= h($destination) ?></button>
                    <?php endforeach; ?>
                </div>
                <p class="err-msg spaced" id="destErr" role="alert">Please choose a destination.</p>
            </div>

            <div class="block">
                <h3 class="block-title">Available packages</h3>
                <p class="block-hint" id="packageHint">Prices are per person, in pesos or US dollars as on each package’s flyer. All prices are estimates and may vary with airfare, hotel rates and exchange rates. Open “Itinerary, prices &amp; inclusions” on any package to see the full details.</p>
                <div class="choice-list" id="packageList"></div>
                <button class="link-btn" id="clearSearchDate" type="button" hidden>Show all upcoming dates for this destination</button>
                <p class="err-msg spaced" id="packageErr" role="alert">Please choose a package.</p>
            </div>

            <div class="form-nav">
                <button class="btn-next" id="next1" type="button">Next: choose dates <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </div>
        </section>

        <!-- Step 2: departure + preferences -->
        <section class="form-panel" id="panel2" aria-labelledby="title2">
            <h2 class="panel-title" id="title2" tabindex="-1">Choose your dates</h2>
            <p class="panel-sub">Pick one departure. Every date shown is still available.</p>

            <div class="picked" id="pickedPackage"></div>

            <div class="block">
                <div class="city-row" id="cityRow" hidden>
                    <span>Departing from</span>
                    <div class="pill-group" id="cityPills"></div>
                </div>
                <div class="month-row" id="monthRow" role="group" aria-label="Departure month"></div>
                <div class="choice-list" id="departureList"></div>
                <p class="err-msg spaced" id="departureErr" role="alert">Please choose a departure date.</p>
            </div>

            <div class="block">
                <h3 class="block-title">Trip preferences</h3>
                <div class="form-grid spaced-top">
                    <div class="field span-2">
                        <span class="field-label" id="tripTypeLabel">Trip type</span>
                        <div class="pill-group" id="tripTypePills" role="group" aria-labelledby="tripTypeLabel">
                            <button type="button" class="pill active" data-val="Package Tour" aria-pressed="true">Package Tour</button>
                            <button type="button" class="pill" data-val="Custom Itinerary" aria-pressed="false">Custom Itinerary</button>
                            <button type="button" class="pill" data-val="Honeymoon" aria-pressed="false">Honeymoon</button>
                            <button type="button" class="pill" data-val="Family" aria-pressed="false">Family</button>
                            <button type="button" class="pill" data-val="Group" aria-pressed="false">Group</button>
                            <button type="button" class="pill" data-val="Business" aria-pressed="false">Business</button>
                        </div>
                    </div>
                    <div class="field span-2">
                        <label for="budget">Budget per person <span class="opt">(optional)</span></label>
                        <select id="budget"><option value="">No preference</option></select>
                    </div>
                    <div class="field span-2">
                        <label for="notes">Special requests <span class="opt">(optional)</span></label>
                        <textarea id="notes" maxlength="5000" placeholder="Dietary needs, accessibility, special occasions…"></textarea>
                    </div>
                </div>
            </div>

            <div class="form-nav">
                <button class="btn-back" id="back2" type="button"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back</button>
                <button class="btn-next" id="next2" type="button">Next: travelers <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </div>
        </section>

        <!-- Step 3: travelers -->
        <section class="form-panel" id="panel3" aria-labelledby="title3">
            <h2 class="panel-title" id="title3" tabindex="-1">Who is travelling?</h2>
            <p class="panel-sub">Contact details for the lead traveler, and how many people are going.</p>

            <div class="form-grid">
                <div class="field">
                    <label for="firstName">First name <span class="req" aria-hidden="true">*</span></label>
                    <input type="text" id="firstName" autocomplete="given-name" placeholder="Juan" required>
                    <span class="err-msg">First name is required.</span>
                </div>
                <div class="field">
                    <label for="lastName">Last name <span class="req" aria-hidden="true">*</span></label>
                    <input type="text" id="lastName" autocomplete="family-name" placeholder="Dela Cruz" required>
                    <span class="err-msg">Last name is required.</span>
                </div>
                <div class="field">
                    <label for="email">Email <span class="req" aria-hidden="true">*</span></label>
                    <div class="input-icon-wrap"><i class="fa-regular fa-envelope" aria-hidden="true"></i><input type="email" id="email" autocomplete="email" placeholder="juan@example.com" required></div>
                    <span class="err-msg">Enter a valid email address.</span>
                </div>
                <div class="field">
                    <label for="phone">Phone <span class="req" aria-hidden="true">*</span></label>
                    <div class="input-icon-wrap"><i class="fa-solid fa-phone" aria-hidden="true"></i><input type="tel" id="phone" autocomplete="tel" placeholder="+63 9XX XXX XXXX" required></div>
                    <span class="err-msg">Enter a valid phone number.</span>
                </div>
            </div>

            <div class="block">
                <h3 class="block-title">Group size</h3>
                <div class="counter-row">
                    <div><strong>Adults</strong><span>Ages 13 and above</span></div>
                    <div class="counter-ctrl">
                        <button id="adultDec" type="button" aria-label="Fewer adults">−</button>
                        <span class="counter-val" id="adultVal" aria-live="polite">1</span>
                        <button id="adultInc" type="button" aria-label="More adults">+</button>
                    </div>
                </div>
                <div class="counter-row">
                    <div><strong>Children</strong><span>Ages 0 to 12. A child rate may apply.</span></div>
                    <div class="counter-ctrl">
                        <button id="childDec" type="button" aria-label="Fewer children">−</button>
                        <span class="counter-val" id="childVal" aria-live="polite">0</span>
                        <button id="childInc" type="button" aria-label="More children">+</button>
                    </div>
                </div>
                <p class="fineprint" id="minPaxNote" hidden></p>
                <p class="fineprint">Child rates for ages 0 to 12 depend on the airline and on whether the trip is local or international, so they are not included in the estimate. Our consultant will confirm them with you.</p>
            </div>

            <div class="block" id="seniorBlock">
                <h3 class="block-title" id="seniorLabel">Senior citizens and PWD <span class="req" aria-hidden="true">*</span></h3>
                <p class="block-hint">Is anyone in your group a senior citizen (60 and above) or a person with disability (PWD)? Discounts may apply depending on the airline, hotels and whether the trip is local or international.</p>
                <div class="pill-group" id="seniorPills" role="radiogroup" aria-labelledby="seniorLabel" aria-required="true">
                    <button type="button" class="pill" data-val="no" role="radio" aria-checked="false">No</button>
                    <button type="button" class="pill" data-val="yes" role="radio" aria-checked="false">Yes</button>
                </div>
                <div class="counter-row" id="seniorCountRow" hidden>
                    <div><strong>How many?</strong><span>Senior citizens and PWD together. Please bring valid IDs.</span></div>
                    <div class="counter-ctrl">
                        <button id="seniorDec" type="button" aria-label="Fewer senior citizens or PWD">−</button>
                        <span class="counter-val" id="seniorVal" aria-live="polite">1</span>
                        <button id="seniorInc" type="button" aria-label="More senior citizens or PWD">+</button>
                    </div>
                </div>
                <p class="err-msg spaced" id="seniorErr" role="alert">Please tell us whether anyone is a senior citizen or PWD.</p>
            </div>

            <div class="block">
                <h3 class="block-title">Estimated cost</h3>
                <p class="block-hint">Prices are per person, so the total grows with every traveler you add. This is an estimate only: prices may vary.</p>
                <div class="estimate" id="estimateBody" aria-live="polite"></div>
            </div>

            <div class="form-nav">
                <button class="btn-back" id="back3" type="button"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back</button>
                <button class="btn-next" id="next3" type="button">Next: review <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </div>
        </section>

        <!-- Step 4: review -->
        <section class="form-panel" id="panel4" aria-labelledby="title4">
            <h2 class="panel-title" id="title4" tabindex="-1">Review your booking</h2>
            <p class="panel-sub">Check everything, then send it. You can still change details with our consultant afterwards.</p>

            <div class="review-block">
                <div class="review-head"><h3>Trip</h3><button type="button" class="link-btn" data-goto="1">Edit</button></div>
                <div class="review-row"><span>Destination</span><span id="rv-dest">—</span></div>
                <div class="review-row"><span>Package</span><span id="rv-package">—</span></div>
            </div>
            <div class="review-block">
                <div class="review-head"><h3>Dates and preferences</h3><button type="button" class="link-btn" data-goto="2">Edit</button></div>
                <div class="review-row"><span>Departing from</span><span id="rv-dep">—</span></div>
                <div class="review-row"><span>Departure date</span><span id="rv-depDate">—</span></div>
                <div class="review-row"><span>Return date</span><span id="rv-retDate">—</span></div>
                <div class="review-row"><span>Trip type</span><span id="rv-tripType">—</span></div>
                <div class="review-row"><span>Budget</span><span id="rv-budget">—</span></div>
            </div>
            <div class="review-block">
                <div class="review-head"><h3>Travelers</h3><button type="button" class="link-btn" data-goto="3">Edit</button></div>
                <div class="review-row"><span>Name</span><span id="rv-name">—</span></div>
                <div class="review-row"><span>Email</span><span id="rv-email">—</span></div>
                <div class="review-row"><span>Phone</span><span id="rv-phone">—</span></div>
                <div class="review-row"><span>Group size</span><span id="rv-group">—</span></div>
                <div class="review-row"><span>Senior citizens / PWD</span><span id="rv-seniors">—</span></div>
                <div class="review-row"><span>Estimated total</span><span id="rv-estimate">—</span></div>
            </div>
            <p class="fineprint">All prices are estimates and may vary. Airfare, hotel rates and exchange rates change, and a listed price may not apply to every date or traveler. Child (0 to 12), senior citizen and PWD discounts depend on the airline and on whether the trip is local or international. Your consultant confirms the final price with you before anything is paid.</p>

            <div class="consent">
                <input type="checkbox" id="agreeConsent">
                <label for="agreeConsent">I agree to the <a href="terms.php" target="_blank" rel="noopener">Terms &amp; Conditions</a> and understand this is a booking inquiry, not a confirmed booking, and that prices may vary. A travel consultant will contact me within 1 to 3 working days to go over the package, the final price and the payment.</label>
            </div>
            <p class="err-msg spaced" id="consentErr" role="alert">Please accept the terms to continue.</p>
            <p class="err-msg spaced" id="submitError" role="alert"></p>

            <div class="form-nav">
                <button class="btn-back" id="back4" type="button"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back</button>
                <button class="btn-submit" id="submitBtn" type="button"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Submit booking</button>
            </div>
        </section>

        <!-- Success -->
        <section class="success-screen" id="successScreen" aria-live="polite">
            <div class="success-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></div>
            <h2>Booking inquiry sent</h2>
            <p>Thank you for choosing Bryvelrisse Travel and Tours. A travel consultant will contact you within <strong>1 to 3 working days</strong>.</p>
            <div class="success-ref" id="refCode">INQUIRY: BTT-000000</div>
            <ol class="next-steps">
                <li>We call or message you to go over your trip.</li>
                <li>Together we confirm the package, dates, final price and any child, senior or PWD discounts, by phone or at a meeting.</li>
                <li>Payment and travel documents are arranged directly with us. Nothing is paid on this website.</li>
            </ol>
            <div class="success-actions">
                <?php if (!empty($_SESSION['user_id'])): ?><a href="account.php#bookings" class="btn-home"><i class="fa-solid fa-suitcase-rolling" aria-hidden="true"></i> View my bookings</a><?php endif; ?>
                <a href="../index.php" class="<?= !empty($_SESSION['user_id']) ? 'btn-back' : 'btn-home' ?>"><i class="fa-solid fa-house" aria-hidden="true"></i> Back to home</a>
            </div>
        </section>
    </div>

    <!-- Sidebar -->
    <aside class="booking-sidebar" aria-label="Booking summary and help">
        <div class="sidebar-card">
            <h2>Your selection</h2>
            <div class="summary-line"><span>Destination</span><span id="sb-dest">—</span></div>
            <div class="summary-line"><span>Package</span><span id="sb-package">—</span></div>
            <div class="summary-line"><span>Departure</span><span id="sb-date">—</span></div>
            <div class="summary-line"><span>Travelers</span><span id="sb-pax">1 adult</span></div>
            <div class="summary-line"><span>Trip type</span><span id="sb-type">Package Tour</span></div>
            <div class="summary-line summary-total"><span>Estimated total</span><span id="sb-estimate">—</span></div>
            <p class="fineprint spaced">Estimate only. Prices may vary.</p>
        </div>
        <div class="sidebar-card sidebar-promise">
            <h2>Our promise</h2>
            <div class="trust-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><div><strong>No hidden fees</strong>All costs disclosed upfront</div></div>
            <div class="trust-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><div><strong>Tailored itineraries</strong>Built around your preferences</div></div>
            <div class="trust-item"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><div><strong>24/7 support</strong>We're here every step of the way</div></div>
        </div>
        <div class="sidebar-card">
            <h2>Need help?</h2>
            <a href="https://www.facebook.com/share/1YTtkZ2UkY/" target="_blank" rel="noopener" class="contact-cta"><i class="fa-brands fa-facebook-messenger" aria-hidden="true"></i> Message us on Facebook</a>
            <a href="tel:+639422699852" class="contact-cta"><i class="fa-solid fa-phone" aria-hidden="true"></i> +63 942 269 9852</a>
        </div>
    </aside>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<!-- Data for assets/js/booking.js: every package, what the visitor searched for, and the security tokens -->
<script>
    const bookingData = <?= json_encode([
        'destination'   => $initialDestination,
        'adults'        => $initialAdults,
        'children'      => $initialChildren,
        'date'          => $initialDate,
        'packages'      => $bookingPackages,
        'user'          => $bookingUser,
        'csrf'          => $_SESSION['booking_csrf_token'],
        'request_token' => bin2hex(random_bytes(32)),
    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
</script>
</body>
</html>
