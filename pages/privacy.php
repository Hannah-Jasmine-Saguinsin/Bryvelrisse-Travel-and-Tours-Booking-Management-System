<?php
require_once __DIR__ . '/../back-end/database.php';
$activePage = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="How Bryvelrisse Travel and Tours collects, uses and protects the personal information you share with us.">
    <title>Privacy Policy | Bryvelrisse Travel and Tours</title>

    <!-- Icons (Font Awesome, stored locally) -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles: global first, then this page -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/legal.css">

    <!-- Scripts (defer = run after the HTML has loaded) -->
    <script src="../assets/js/navbar.js" defer></script>
</head>
<body>
<?php
$root = '../';
include __DIR__ . '/../includes/navbar.php';
?>

<header class="legal-hero">
    <span class="eyebrow">Your data, plainly</span>
    <h1>Privacy Policy</h1>
    <p>How Bryvelrisse Travel and Tours collects, uses and protects your information.</p>
</header>

<main class="legal-wrap">
    <div class="legal-box">
        <h2>1. Information We Collect</h2>
        <ul>
            <li>Account details: your name, email address, mobile number and an encrypted (hashed) password.</li>
            <li>Booking inquiries: the package and departure you chose, traveler names, group size, trip type, budget range and any special requests you write.</li>
            <li>Messages you send through our contact and support forms.</li>
            <li>A session cookie that keeps you signed in. We do not use advertising cookies.</li>
        </ul>
    </div>
    <div class="legal-box">
        <h2>2. How We Use Your Information</h2>
        <ul>
            <li>To create and manage your account.</li>
            <li>To answer inquiries, confirm availability and pricing, and arrange your trip.</li>
            <li>To send booking confirmations, travel vouchers and important updates by email or Facebook Page Messenger.</li>
        </ul>
    </div>
    <div class="legal-box">
        <h2>3. Sharing</h2>
        <p>We do not sell your personal information. We share only what is needed to arrange your trip with the airlines, hotels and tour providers involved, as described in our <a href="terms.php">Terms and Conditions</a>.</p>
    </div>
    <div class="legal-box">
        <h2>4. Storage and Security</h2>
        <p>Your data is stored in our database and accessible only to authorized staff. Passwords are stored as one-way hashes and cannot be read by us. No online system is completely secure, so please use a strong, unique password.</p>
    </div>
    <div class="legal-box">
        <h2>5. Your Rights</h2>
        <p>Under the Philippine Data Privacy Act of 2012 (Republic Act No. 10173) you may ask to access, correct or delete your personal information, and you may withdraw your consent to its use. Contact us using the details below and we will respond within a reasonable time.</p>
    </div>
    <div class="legal-box">
        <h2>6. Retention</h2>
        <p>We keep booking records as long as needed to provide our services and meet legal and accounting requirements. Account and message data is deleted on request, unless we are required to keep it.</p>
    </div>
    <div class="legal-box">
        <h2>7. Contact Us</h2>
        <p>Bryvelrisse Travel and Tours, 336 E. Bautista St., Brgy. San Vicente, Angono, Philippines, 1930<br>
        <a href="mailto:bryvelrissetravelandtours@gmail.com">bryvelrissetravelandtours@gmail.com</a> &middot; <a href="tel:+639422699852">+63 942 269 9852</a></p>
    </div>
    <div class="legal-box">
        <h2>8. Changes to This Policy</h2>
        <p>We may update this policy from time to time. The latest version is always on this page. Last updated: November 2026.</p>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
