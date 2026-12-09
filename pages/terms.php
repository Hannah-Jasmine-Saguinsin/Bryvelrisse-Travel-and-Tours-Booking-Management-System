<?php
require_once __DIR__ . '/../back-end/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Terms and conditions for booking with Bryvelrisse Travel and Tours: payments, cancellations, refunds and responsibilities.">
    <title>Terms and Conditions | Bryvelrisse Travel and Tours</title>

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
    $activePage = '';
    $root = '../';
    include __DIR__ . '/../includes/navbar.php';
    ?>

    <!-- Hero -->
    <header class="legal-hero">
        <span class="eyebrow">The fine print</span>
        <h1>Terms and Conditions</h1>
        <p>Welcome to Bryvelrisse Travel and Tours. Please read these terms carefully before making a booking.</p>
    </header>

    <!-- Content -->
    <main class="legal-wrap">

            <div class="legal-box">
                <h2>1. General Policy</h2>
                <p>All travel packages offered by Bryvelrisse Travel and Tours are non-transferable and non-exchangeable. Bookings are confirmed only upon receipt of full or agreed partial payment.</p>
            </div>

            <div class="legal-box">
                <h2>2. Booking and Confirmation</h2>
                <ul>
                    <li>Submitting a form on this website sends a booking inquiry. It is not a confirmed booking.</li>
                    <li>A travel consultant will contact the client within 1 to 3 working days. The package, dates, final price and payment are then arranged directly with the client by phone, message or meeting.</li>
                    <li>Clients must provide accurate and complete personal information, including a valid email address and contact number.</li>
                    <li>Travel vouchers and booking confirmations will be sent via email.</li>
                    <li>By proceeding with the booking, the client agrees to accept email or Facebook Page Messenger as an official form of communication.</li>
                </ul>
            </div>

            <div class="legal-box">
                <h2>3. Prices, Estimates and Discounts</h2>
                <ul>
                    <li>All prices shown on this website are per-person estimates and may vary. Airfare, hotel rates, exchange rates and availability change, and a listed price may not apply to every date, departure or traveler.</li>
                    <li>Packages are priced in Philippine pesos or US dollars, as stated on each package.</li>
                    <li>Children aged 0 to 12 may be given a child rate or discount, depending on the airline and on whether the trip is local or international.</li>
                    <li>Senior citizens (60 and above) and persons with disability (PWD) may be given a discount, depending on the airline, the hotels and whether the trip is local or international. Valid IDs are required.</li>
                    <li>The final price, including any discounts, is confirmed by a travel consultant before any payment is made.</li>
                </ul>
            </div>

            <div class="legal-box">
                <h2>4. Cancellation and Amendments</h2>
                <ul>
                    <li>Any amendment made after travel vouchers have been issued will be treated as a cancellation of the original booking.</li>
                    <li>Corresponding cancellation charges will apply depending on the timing and nature of the change.</li>
                    <li>Requests for changes are subject to availability and approval.</li>
                </ul>
            </div>

            <div class="legal-box">
                <h2>5. Refund Policy</h2>
                <ul>
                    <li>Refunds, if applicable, will be processed according to the company's cancellation policy and partner terms (airlines, hotels, tour providers).</li>
                    <li>Processing time may vary depending on the service provider.</li>
                </ul>
            </div>

            <div class="legal-box">
                <h2>6. Client Responsibility</h2>
                <ul>
                    <li>Clients are responsible for ensuring that all submitted information is correct.</li>
                    <li>Bryvelrisse Travel and Tours will not be held liable for any issues arising from incorrect or incomplete details provided by the client.</li>
                </ul>
            </div>

            <div class="legal-box">
                <h2>7. Communication Disclaimer</h2>
                <ul>
                    <li>By proceeding with the booking, the client agrees to accept Email or Facebook Page Messenger as an official form of communication.</li>
                    <li>The company is not liable for non-receipt of emails or travel documents due to incorrect email addresses, spam filtering, or technical issues beyond its control.</li>
                </ul>
            </div>

            <div class="legal-box">
                <h2>8. Liability Limitations</h2>
                <p>Bryvelrisse Travel and Tours acts only as an agent for third-party service providers (airlines, hotels, transport services). The company shall not be held liable for:</p>
                <ul>
                    <li>Any damages, losses, or expenses arising from the use of third-party services.</li>
                    <li>Delays or failures in the performance of third-party services.</li>
                </ul>
            </div>

            <div class="legal-box legal-box-dark">
                <h2>9. Acceptance of Terms</h2>
                <p>By confirming a booking, the client acknowledges that they have read, understood, and agreed to these Terms and Conditions.</p>
            </div>

        </main>

    <!-- Button -->
    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>
