<?php
require_once __DIR__ . '/../back-end/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Meet Bryvelrisse Travel and Tours: who we are, what we stand for, and the travel services we offer from Angono, Rizal.">
    <title>About Us | Bryvelrisse Travel and Tours</title>

    <!-- Icons (Font Awesome, stored locally) -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles: global first, then this page -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/about.css">

    <!-- Scripts (defer = run after the HTML has loaded) -->
    <script src="../assets/js/navbar.js" defer></script>
</head>
<body>

    <?php
    $activePage = 'about';
    $root = '../';
    include __DIR__ . '/../includes/navbar.php';
    ?>

    <main id="main">

    <!-- ── Hero ── -->
    <header class="page-hero" id="section-4">
        <p class="page-hero__eyebrow">Pick, plan, travel</p>
        <h1>Get to know Bryvelrisse</h1>
        <p>Where a part-time traveler becomes a full-time wanderer.</p>
    </header>

    <!-- ── Introduction ── -->
    <section class="seg seg--intro">
        <div class="intro__layout">
            <div class="intro__card">
                <span class="eyebrow">Who we are</span>
                <h2 class="intro__heading">A short introduction</h2>
                <p>
                    Welcome to Bryvelrisse Travel and Tours — your gateway to unforgettable travel experiences.
                    Whether you are looking for a budget-friendly package or a luxury leisure escape,
                    we have the perfect solution for you.
                </p>
                <p>
                    Founded with a passion for exploration, we began with a simple goal: to make travel
                    accessible, enjoyable, and meaningful for everyone. We are committed to providing safe,
                    reliable, and well-organised trips tailored to your needs. We want to help you see your
                    dream destination and tick off your bucket list.
                </p>
                <div class="intro__actions">
                    <a href="destinations.php" class="btn-warm">See our packages</a>
                    <a href="contact.php#faq" class="link-warm">Read the FAQ</a>
                </div>
            </div>
            <figure class="photo-frame intro__photo">
                <div class="photo-frame__clip">
                    <img src="../assets/images/destiimages/el-nido.jpg" alt="Limestone cliffs and clear water in El Nido, Palawan" loading="lazy">
                </div>
                <figcaption>El Nido, Palawan</figcaption>
            </figure>
        </div>
    </section>

    <!-- ── Mission / Vision / Goals ── -->
    <section class="seg seg--svm">
        <div class="section-header">
            <span class="eyebrow">What we stand for</span>
            <h3>The heart of our brand</h3>
            <p class="section-subtitle">The values that guide how we serve every traveler</p>
        </div>

        <div class="values-grid values-grid--about">
            <article class="value-card">
                <div class="value-card__icon value-card__icon--image">
                    <img src="../assets/icons/globe-icon.svg" alt="" aria-hidden="true">
                </div>
                <h4>Our Mission</h4>
                <p>To create travel experiences that exceed expectations and leave lasting memories — delivered with love our clients will always remember.</p>
            </article>

            <article class="value-card">
                <div class="value-card__icon value-card__icon--image">
                    <img src="../assets/icons/lightbulb-icon.svg" alt="" aria-hidden="true">
                </div>
                <h4>Our Vision</h4>
                <p>To be the most trusted travel partner, connecting people to the world with ease, joy, and genuine care.</p>
            </article>

            <article class="value-card">
                <div class="value-card__icon value-card__icon--image">
                    <img src="../assets/icons/sparkles-icon.svg" alt="" aria-hidden="true">
                </div>
                <h4>Our Goals</h4>
                <p>To build a loyal customer base, expand travel packages, establish industry partnerships, and boost brand recognition through digital marketing.</p>
            </article>
        </div>
    </section>

    <!-- ── Services ── -->
    <section class="seg seg--services">
        <div class="section-header">
            <span class="eyebrow">What we offer</span>
            <h2>Services offered</h2>
            <p class="section-subtitle">Your trusted partner for all travel needs</p>
        </div>

        <ul class="services-grid" role="list">
            <li class="service-card">
                
                <span class="service-card__num">01</span>
                <h3>Customised Travel Packages</h3>
                <p>Tailor-made itineraries designed to match your budget, interests, and preferred destinations.</p>
            </li>
            <li class="service-card">
                
                <span class="service-card__num">02</span>
                <h3>Local &amp; International Tours</h3>
                <p>Explore the world with our expertly crafted tours, whether you want to discover hidden gems or iconic landmarks.</p>
            </li>
            <li class="service-card">
                
                <span class="service-card__num">03</span>
                <h3>Flight &amp; Hotel Booking</h3>
                <p>Convenient and competitive booking services for flights and accommodations worldwide.</p>
            </li>
            <li class="service-card">
                
                <span class="service-card__num">04</span>
                <h3>Corporate Travel Solutions</h3>
                <p>Comprehensive travel management for businesses — meetings, incentives, conferences, and events.</p>
            </li>
            <li class="service-card">
                
                <span class="service-card__num">05</span>
                <h3>Visa Assistance</h3>
                <p>Guidance and support for visa applications to ensure a smooth, stress-free travel experience.</p>
            </li>
            <li class="service-card">
                
                <span class="service-card__num">06</span>
                <h3>Travel Insurance</h3>
                <p>Reliable travel insurance that ensures protection and peace of mind throughout your journey.</p>
            </li>
        </ul>
    </section>

    </main>

    <!-- Back to Top -->
    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
