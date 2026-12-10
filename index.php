<?php
// index.php - home page
// Most of this page is plain HTML. The only database part is the "Philippine islands" section:
// it lists our domestic packages with their price, dates and inclusions.

require_once __DIR__ . '/back-end/database.php';
require_once __DIR__ . '/back-end/helpers.php';

// Photo for each island (destination name => photo)
$islandPhotos = [
    'Batanes, Philippines'           => 'assets/images/destination/batanes.jpg',
    'Boracay, Philippines'           => 'assets/images/destiimages/boracay.jpg',
    'El Nido, Philippines'           => 'assets/images/destiimages/el-nido.jpg',
    'Iloilo & Guimaras, Philippines' => 'assets/images/destiimages/iloilo.jpg',
];

// "2026-12-08" and "2026-12-12" -> "Dec 8 to 12, 2026"
function formatTripDates($departDate, $returnDate)
{
    $from = strtotime($departDate);
    if (!$returnDate) {
        return date('M j, Y', $from);
    }

    $to = strtotime($returnDate);
    if (date('Y-m', $from) === date('Y-m', $to)) {
        return date('M j', $from) . ' to ' . date('j, Y', $to); // same month
    }
    return date('M j', $from) . ' to ' . date('M j, Y', $to);
}

$islands = [];

try {
    // Domestic packages, with their lowest peso price and how many prices they have
    $packages = $pdo->query("SELECT p.id, p.name, p.destination, p.duration_days, p.duration_nights, p.airline, p.inclusions,
            (SELECT MIN(t.amount) FROM package_price_tiers t WHERE t.package_id = p.id AND t.currency = 'PHP' AND t.amount > 0) AS from_price,
            (SELECT COUNT(*) FROM package_price_tiers t WHERE t.package_id = p.id AND t.amount > 0) AS tier_count
        FROM packages p
        WHERE p.is_active = 1 AND p.region = 'domestic'
        ORDER BY p.destination")->fetchAll();

    $dateQuery = $pdo->prepare("SELECT depart_date, return_date, departure_city
        FROM package_departures
        WHERE package_id = ? AND status = 'available' AND depart_date >= GREATEST(CURDATE(), ?)
        ORDER BY depart_date");

    foreach ($packages as $package) {
        if (!$package['from_price']) {
            continue; // no price yet
        }

        $dateQuery->execute([$package['id'], MIN_DEPARTURE_DATE]);
        $departures = $dateQuery->fetchAll();
        if (!$departures) {
            continue; // we only show packages with an upcoming departure
        }

        // The first 3 dates, the rest are shown as "and N more"
        $dates = [];
        foreach (array_slice($departures, 0, 3) as $departure) {
            $dates[] = formatTripDates($departure['depart_date'], $departure['return_date']);
        }

        // Departure cities without repeats
        $cities = [];
        foreach ($departures as $departure) {
            if (!in_array($departure['departure_city'], $cities, true)) {
                $cities[] = $departure['departure_city'];
            }
        }

        // Short facts, for example "4 days, 3 nights", "Flies Cebu Pacific", "Leaves from Manila"
        $facts = [];
        if ($package['duration_days']) {
            $duration = (int) $package['duration_days'] . ' days';
            if ($package['duration_nights']) {
                $duration .= ', ' . (int) $package['duration_nights'] . ' nights';
            }
            $facts[] = $duration;
        }
        if ($package['airline']) {
            $facts[] = 'Flies ' . $package['airline'];
        }
        if ($cities) {
            $facts[] = 'Leaves from ' . implode(' or ', $cities);
        }

        // Inclusions are saved one per line
        $inclusions = [];
        foreach (preg_split('/\R/', (string) $package['inclusions']) as $line) {
            if (trim($line) !== '') {
                $inclusions[] = trim($line);
            }
        }

        $islands[] = [
            'name'        => $package['name'],
            'destination' => $package['destination'],
            'short'       => trim(preg_replace('/,\s*Philippines$/i', '', $package['destination'])), // "Boracay"
            'photo'       => $islandPhotos[$package['destination']] ?? 'assets/images/home-hero.jpg',
            'facts'       => $facts,
            'dates'       => $dates,
            'more_dates'  => count($departures) - count($dates),
            'incl'        => array_slice($inclusions, 0, 6),
            'more_incl'   => max(0, count($inclusions) - 6),
            'from_price'  => (float) $package['from_price'],
            'many_tiers'  => (int) $package['tier_count'] > 1,
        ];
    }
} catch (PDOException $e) {
    error_log('index.php could not load the islands: ' . $e->getMessage());
    $islands = []; // the section is simply left out
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bryvelrisse Travel and Tours in Angono, Rizal: local and international tour packages, flights, hotels and visa help, arranged by a travel consultant.">
    <title>Home | Bryvelrisse Travel and Tours</title>

    <!-- Icons (Font Awesome, stored locally) -->
    <link rel="stylesheet" href="assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles: global first, then this page -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/home.css">
    <link rel="stylesheet" href="assets/css/searchbar.css">

    <!-- Scripts (defer = run after the HTML has loaded) -->
    <script src="assets/js/navbar.js" defer></script>
    <script src="assets/js/searchbar.js" defer></script>
    <script src="assets/js/home.js" defer></script>
    <script src="assets/js/islands.js" defer></script>
</head>

<body>

    <?php
    $activePage = 'home';
    $root = '';
    include __DIR__ . '/includes/navbar.php';
    ?>

    <main id="main">

    <!-- Hero -->
    <div class="hero-section" id="section-1">
        <div class="hero-content">
            <h1>Bryvelrisse Travel and Tours</h1>
            <h2>Wander to wonder</h2>
            <p>
                Flights, hotels, tours and transfers, arranged for you by a travel
                consultant. Tell us where and when. We handle the rest.
            </p>
        </div>

        <div class="btn-hero">
            <a href="pages/destinations.php" class="btn-1">
                See the packages
            </a>
            <a href="pages/contact.php" class="btn-2">Ask a consultant</a>
        </div>
        <!--Search Bar-->
        <div class="search-bar" role="search" aria-label="Destination search">

            <!-- WHERE TO -->
            <div class="search-box" id="destination-box" tabindex="0">
                <i class="fa-solid fa-location-dot search-box__icon"></i>
                <div class="text">
                    <span class="title">Where To?</span>
                    <span class="subtitle">Search for your Destination</span>
                    <input
                        type="text"
                        id="destination-input"
                        class="search-input"
                        placeholder="Type Destination..."
                        autocomplete="off"
                        aria-label="Search destination"
                        aria-controls="suggestions"
                    >
                    <div class="suggestions" id="suggestions" role="listbox" aria-label="Destination suggestions"></div>
                </div>
            </div>

            <!-- WHEN TO -->
            <div class="search-box" id="date-box" tabindex="0">
                <i class="fa-regular fa-calendar search-box__icon"></i>
                <div class="text">
                    <span class="title">When To?</span>
                    <span class="subtitle">Select Preferred Dates</span>
                    <div class="date-display" id="date-display">
                        <input
                            type="text"
                            id="date-input"
                            class="date-input"
                            placeholder="Choose available date"
                            autocomplete="off"
                            readonly
                            aria-label="Travel date"
                        >
                        <button
                            type="button"
                            class="date-display__trigger"
                            id="date-trigger"
                            aria-label="Open calendar"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <i class="fa-regular fa-calendar"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- WHO -->
            <div class="search-box" id="people-box" tabindex="0">
                <i class="fa-solid fa-user search-box__icon"></i>
                <div class="text">
                    <span class="title">Who?</span>
                    <span class="subtitle">People Included</span>
                    <div class="people-display" id="people-display" role="button" aria-haspopup="true">
                        <i class="fa-solid fa-users people-display__icon"></i>
                        <span id="people-label">1 adult</span>
                        <i class="fa-solid fa-chevron-down people-display__arrow"></i>
                    </div>
                </div>

                <div class="people-dropdown" id="people-dropdown" role="dialog" aria-label="People selector">
                    <div class="people-row">
                        <div>
                            <span class="people-row__label">Adult</span>
                            <span class="people-row__sub">Ages 13 and above</span>
                        </div>
                        <div class="people-counter">
                            <button class="counter-btn" id="adult-dec" type="button" aria-label="Decrease adults">−</button>
                            <span class="counter-val" id="adult-count">1</span>
                            <button class="counter-btn" id="adult-inc" type="button" aria-label="Increase adults">+</button>
                        </div>
                    </div>
                    <div class="people-row">
                        <div>
                            <span class="people-row__label">Children</span>
                            <span class="people-row__sub">Ages 0–12</span>
                        </div>
                        <div class="people-counter">
                            <button class="counter-btn" id="child-dec" type="button" aria-label="Decrease children">−</button>
                            <span class="counter-val" id="child-count">0</span>
                            <button class="counter-btn" id="child-inc" type="button" aria-label="Increase children">+</button>
                        </div>
                    </div>
                </div>
            </div>

            <button class="search-btn" id="search-button" type="button" aria-label="Search destinations">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

        </div>

        <!--End of Search Bar-->
    </div>

    <!-- Philippine islands (from the database) -->
    <?php if ($islands): ?>
    <section class="islands" id="islands" aria-labelledby="islands-title">
        <div class="islands__inner">
            <header class="islands__head">
                <span class="eyebrow">Close to home</span>
                <h2 id="islands-title">Philippine islands</h2>
                <p>Every price here is per person, in pesos, with what it covers listed beside it. Pick an island, say how many are going, and see where the total starts.</p>
            </header>

            <div class="islands__controls">
                <div class="island-tabs" role="tablist" aria-label="Philippine destinations">
                    <?php foreach ($islands as $i => $p): ?>
                    <button type="button" class="island-tab" role="tab" id="island-tab-<?= $i ?>" aria-controls="island-panel-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>"><?= h($p['short']) ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="guests" role="group" aria-label="Number of travellers">
                    <span class="guests__label">Travellers</span>
                    <button type="button" class="guests__btn" id="guests-dec" aria-label="One fewer traveller">&minus;</button>
                    <output class="guests__val" id="guests-val" aria-live="polite">1</output>
                    <button type="button" class="guests__btn" id="guests-inc" aria-label="One more traveller">+</button>
                </div>
            </div>

            <?php foreach ($islands as $i => $p): ?>
            <article class="island-panel" role="tabpanel" id="island-panel-<?= $i ?>" aria-labelledby="island-tab-<?= $i ?>" tabindex="0" data-price="<?= (int) round($p['from_price']) ?>"<?= $i === 0 ? '' : ' hidden' ?>>
                <figure class="island-photo">
                    <div class="island-photo__clip"><img src="<?= h($p['photo']) ?>" alt="<?= h($p['short']) ?>" loading="lazy"></div>
                    <figcaption><?= h($p['short']) ?></figcaption>
                </figure>
                <div class="island-body">
                    <h3><?= h($p['name']) ?></h3>
                    <?php if ($p['facts']): ?><p class="island-facts"><?= h(implode(' · ', $p['facts'])) ?></p><?php endif; ?>

                    <p class="island-sub">Next departures</p>
                    <ul class="island-dates">
                        <?php foreach ($p['dates'] as $d): ?><li><?= h($d) ?></li><?php endforeach; ?>
                        <?php if ($p['more_dates']): ?><li class="more">and <?= (int) $p['more_dates'] ?> more</li><?php endif; ?>
                    </ul>

                    <?php if ($p['incl']): ?>
                    <p class="island-sub">In the price</p>
                    <ul class="island-incl">
                        <?php foreach ($p['incl'] as $line): ?><li><?= h($line) ?></li><?php endforeach; ?>
                        <?php if ($p['more_incl']): ?><li class="more">and <?= (int) $p['more_incl'] ?> more on the flyer</li><?php endif; ?>
                    </ul>
                    <?php endif; ?>

                    <div class="island-price">
                        <div>
                            <span class="island-price__label">From</span>
                            <strong class="money">&#8369;<?= number_format($p['from_price']) ?></strong><small>per person</small>
                        </div>
                        <div class="island-total">
                            <span class="island-price__label" data-guests-label>1 traveller, from</span>
                            <strong class="money" data-total>&#8369;<?= number_format($p['from_price']) ?></strong>
                        </div>
                    </div>
                    <p class="island-note">This is an estimated starting price and may vary. The final amount depends on your date<?= $p['many_tiers'] ? ', hotel, room sharing' : '' ?> and airfare, and children (0 to 12), senior citizens and PWD may get discounts. A consultant confirms it with you before you pay anything.</p>

                    <div class="island-actions">
                        <a class="btn-warm" href="pages/booking.php?destination=<?= rawurlencode($p['destination']) ?>">Book <?= h($p['short']) ?></a>
                        <a class="link-warm" href="pages/destinations.php">See every trip</a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Packages -->
    <section class="package-gallery" id="packages">
        <div class="section-header">
            <span class="eyebrow">On the flyers</span>
            <h3>Current packages</h3>
            <p class="section-subtitle">Ten trips we are booking now, with departures from Manila and Cebu. Tap a flyer to read it in full.</p>
        </div>

        <div class="gallery-scroll-area">
            <button class="gallery-arrow gallery-arrow--left" id="galleryLeft" aria-label="Scroll left">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <div class="gallery-track" id="galleryTrack">
                <!-- Card 1 Packages-->
                <div class="pkg-card" data-title="South Korea" data-img="assets/images/packages/packages-korea-out-manila.jpg">
                    <div class="pkg-card__img-wrap">
                        <img src="assets/images/packages/packages-korea-out-manila.jpg" alt="South Korea" loading="lazy">
                        <div class="pkg-card__overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                    <div class="pkg-card__info">
                        <span class="pkg-card__tag">Culture</span>
                        <h4>South Korea - Manila Departure</h4>
                        <p>Discover K-culture, scenic spots, and vibrant city life with a convenient Manila departure.</p>
                    </div>
                </div>
                <!-- Card 2 Packages-->
                <div class="pkg-card" data-title="South Korea" data-img="assets/images/packages/packages-korea-out-cebu.jpg">
                    <div class="pkg-card__img-wrap">
                        <img src="assets/images/packages/packages-korea-out-cebu.jpg" alt="South Korea" loading="lazy">
                        <div class="pkg-card__overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                    <div class="pkg-card__info">
                        <span class="pkg-card__tag">Culture</span>
                        <h4>South Korea - Cebu Departure</h4>
                        <p>Enjoy the best of Korea’s modern cities and traditional charm with an easy Cebu departure.</p>
                    </div>
                </div>
                <!-- Card 3 Packages -->
                <div class="pkg-card" data-title="Shanghai, China" data-img="assets/images/packages/packages-shanghai-china-southern.jpg">
                    <div class="pkg-card__img-wrap">
                        <img src="assets/images/packages/packages-shanghai-china-southern.jpg" alt="Shanghai, China" loading="lazy">
                        <div class="pkg-card__overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                    <div class="pkg-card__info">
                        <span class="pkg-card__tag">Modernity</span>
                        <h4>Shanghai, China</h4>
                        <p>Experience a dynamic city where futuristic skylines meet rich cultural heritage.</p>
                    </div>
                </div>
                <!-- Card 4 Packages -->
                <div class="pkg-card" data-title="Taiwan" data-img="assets/images/packages/packages-taiwan.jpg">
                    <div class="pkg-card__img-wrap">
                        <img src="assets/images/packages/packages-taiwan.jpg" alt="Taiwan" loading="lazy">
                        <div class="pkg-card__overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                    <div class="pkg-card__info">
                        <span class="pkg-card__tag">Top Spots</span>
                        <h4>Taiwan</h4>
                        <p>Explore popular attractions, vibrant night markets, and must-visit scenic destinations.</p>
                    </div>
                </div>
                <!-- Card 5 Packages -->
                <div class="pkg-card" data-title="Bali, Indonesia" data-img="assets/images/packages/packages-bali.jpg">
                    <div class="pkg-card__img-wrap">
                        <img src="assets/images/packages/packages-bali.jpg" alt="Bali, Indonesia" loading="lazy">
                        <div class="pkg-card__overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                    <div class="pkg-card__info">
                        <span class="pkg-card__tag">Island Escape</span>
                        <h4>Bali, Indonesia</h4>
                        <p>Enjoy tropical beaches, serene rice terraces, and a vibrant island culture in one unforgettable getaway.</p>
                    </div>
                </div>
                <!-- Card 6 Packages -->
                <div class="pkg-card" data-title="Singapore" data-img="assets/images/packages/packages-singapore-out-manila.jpg">
                    <div class="pkg-card__img-wrap">
                        <img src="assets/images/packages/packages-singapore-out-manila.jpg" alt="Singapore" loading="lazy">
                        <div class="pkg-card__overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                    <div class="pkg-card__info">
                        <span class="pkg-card__tag">City</span>
                        <h4>Singapore</h4>
                        <p>Enjoy a clean, modern city filled with attractions and multicultural experiences.</p>
                    </div>
                </div>
                <!-- Card 7 Packages -->
                <div class="pkg-card" data-title="Thailand" data-img="assets/images/packages/packages-thailand.jpg">
                    <div class="pkg-card__img-wrap">
                        <img src="assets/images/packages/packages-thailand.jpg" alt="Thailand" loading="lazy">
                        <div class="pkg-card__overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                    <div class="pkg-card__info">
                        <span class="pkg-card__tag">Adventure</span>
                        <h4>Thailand</h4>
                        <p>Dive into vibrant street markets, temples, and tropical escapes.</p>
                    </div>
                </div>
                <!-- Card 8 Packages -->
                <div class="pkg-card" data-title="Japan" data-img="assets/images/packages/packages-tokyo-or-osaka.jpg">
                    <div class="pkg-card__img-wrap">
                        <img src="assets/images/packages/packages-tokyo-or-osaka.jpg" alt="Japan" loading="lazy">
                        <div class="pkg-card__overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                    <div class="pkg-card__info">
                        <span class="pkg-card__tag">Tradition</span>
                        <h4>Japan</h4>
                        <p>Discover a perfect blend of ancient traditions and cutting-edge technology.</p>
                    </div>
                </div>
                <!-- Card 9 Packages -->
                <div class="pkg-card" data-title="Batanes, Philippines" data-img="assets/images/packages/packages-batanes.jpg">
                    <div class="pkg-card__img-wrap">
                        <img src="assets/images/packages/packages-batanes.jpg" alt="Batanes" loading="lazy">
                        <div class="pkg-card__overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                    <div class="pkg-card__info">
                        <span class="pkg-card__tag">Nature</span>
                        <h4>Batanes, Philippines</h4>
                        <p>Relax in peaceful rolling hills, dramatic cliffs, and untouched beauty.</p>
                    </div>
                </div>                
                <!-- Card 10 Packages -->
                <div class="pkg-card" data-title="Vietnam" data-img="assets/images/packages/packages-vietnam.jpg">
                    <div class="pkg-card__img-wrap">
                        <img src="assets/images/packages/packages-vietnam.jpg" alt="Vietnam" loading="lazy">
                        <div class="pkg-card__overlay">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                    <div class="pkg-card__info">
                        <span class="pkg-card__tag">Cultural Journey</span>
                        <h4>Vietnam</h4>
                        <p>Discover vibrant cities, scenic landscapes, and warm hospitality across one of Southeast Asia’s most captivating destinations.</p>
                    </div>
                </div>
            </div>
            
            <button class="gallery-arrow gallery-arrow--right" id="galleryRight" aria-label="Scroll right">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>
    </section>

    <div class="pkg-modal" id="pkgModal" role="dialog" aria-modal="true" aria-label="Package preview">
        <div class="pkg-modal__backdrop" id="modalBackdrop"></div>
        <div class="pkg-modal__box">
            <button class="pkg-modal__close" id="modalClose" aria-label="Close modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <img src="" id="modalImg" alt="" class="pkg-modal__img">
            <div class="pkg-modal__caption" id="modalCaption"></div>
        </div>
    </div>

    <!-- Why Choose Us -->
    <section class="why-choose-us" id="why-us">
        <div class="section-header">
            <span class="eyebrow">Our word</span>
            <h3>How we work</h3>
            <p class="section-subtitle">Six things you can hold us to on every trip we plan.</p>
        </div>

        <div class="values-grid">
            <div class="value-card fade-in-up">
                <div class="value-card__icon value-card__icon--image">
                    <img src="assets/icons/bullseye-icon.svg" alt="" aria-hidden="true">
                </div>
                <h4>Personalization</h4>
                <p>We believe every traveler is unique. We design travel packages that reflect individual preferences, goals, and non-negotiables.</p>
            </div>

            <div class="value-card fade-in-up">
                <div class="value-card__icon value-card__icon--image">
                    <img src="assets/icons/smiling-face-icon.svg" alt="" aria-hidden="true">
                </div>
                <h4>Customer Satisfaction</h4>
                <p>Client happiness is our top priority. We strive to exceed expectations in every trip we organize.</p>
            </div>

            <div class="value-card fade-in-up">
                <div class="value-card__icon value-card__icon--image">
                    <img src="assets/icons/handshake-icon.svg" alt="" aria-hidden="true">
                </div>
                <h4>Integrity</h4>
                <p>We operate with honesty, transparency, and professionalism in all transactions.</p>
            </div>

            <div class="value-card fade-in-up">
                <div class="value-card__icon value-card__icon--image">
                    <img src="assets/icons/airplane-icon.svg" alt="" aria-hidden="true">
                </div>
                <h4>Passion for Travel</h4>
                <p>Our love for travel drives us to continuously explore, learn, and improve our services.</p>
            </div>

            <div class="value-card fade-in-up">
                <div class="value-card__icon value-card__icon--image">
                    <img src="assets/icons/star-icon.svg" alt="" aria-hidden="true">
                </div>
                <h4>Excellence in Service</h4>
                <p>We are committed to delivering quality service with attention to detail and care.</p>
            </div>

            <div class="value-card fade-in-up">
                <div class="value-card__icon value-card__icon--image">
                    <img src="assets/icons/cash-bag-icon.svg" alt="" aria-hidden="true">
                </div>
                <h4>Budget Friendly</h4>
                <p>We make dream travel accessible. Great experiences don't have to break the bank.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-slider" id="testimonials">
        <div class="section-header">
            <span class="eyebrow">From the guestbook</span>
            <h3>What travellers say</h3>
            <p class="section-subtitle">In their own words, after the trip.</p>
        </div>

        <div class="slider-container">
            <button class="slider-btn slider-btn--prev" id="sliderPrev" aria-label="Previous testimonial">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <div class="slider-track-wrap">
                <div class="slider-track" id="sliderTrack">
                    <div class="testimonial-slide">
                        <div class="testi-card">
                            <div class="testi-stars" aria-label="Rated 5 out of 5">5.0 <span>/ 5</span></div>
                            <blockquote>
                                "Super smooth and hassle-free experience! From March 31 to April 1, everything was already arranged for us. Yung mga flights, hotel, tours, and transfers. As a family, sobrang dali lang namin nag-enjoy without worrying about anything. Highly recommended for families!"
                            </blockquote>
                            <div class="testi-footer">
                                <div class="testi-avatar">MF</div>
                                <div>
                                    <cite class="testi-name">Magsipoc Family</cite>
                                    <span class="testi-detail">Family Travel &middot; Boracay, Philippines</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-slide">
                        <div class="testi-card">
                            <div class="testi-stars" aria-label="Rated 5 out of 5">5.0 <span>/ 5</span></div>
                            <blockquote>
                                "As a first-time traveler kasama ko pa girlfriend ko, sobrang dali ng buong trip. Everything went smoothly and organized. We didn't stress at all and focused lang kami sa pag-explore and picture taking. Definitely worth it!"
                            </blockquote>
                            <div class="testi-footer">
                                <div class="testi-avatar">CC</div>
                                <div>
                                    <cite class="testi-name">Christian Cruz</cite>
                                    <span class="testi-detail">First-Time Traveller &middot; South Korea</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-slide">
                        <div class="testi-card">
                            <div class="testi-stars" aria-label="Rated 5 out of 5">5.0 <span>/ 5</span></div>
                            <blockquote>
                                "Finally, natuloy din! Me and my best friend always dreamed of going to China, parang napapanood lang namin sa C-dramas before. The whole plan was easy and well arranged. Super unforgettable experience!"
                            </blockquote>
                            <div class="testi-footer">
                                <div class="testi-avatar">KR</div>
                                <div>
                                    <cite class="testi-name">Kathlyn Ramos</cite>
                                    <span class="testi-detail">Traveler &middot; China</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-slide">
                        <div class="testi-card">
                            <div class="testi-stars" aria-label="Rated 4.9 out of 5">4.9 <span>/ 5</span></div>
                            <blockquote>
                                "Booking was very easy and organized. I traveled with my employees and everything went smoothly from start to finish. It made our trip stress-free and enjoyable."
                            </blockquote>
                            <div class="testi-footer">
                                <div class="testi-avatar">AS</div>
                                <div>
                                    <cite class="testi-name">Angela Soriano</cite>
                                    <span class="testi-detail">Business Owner &middot; Batangas</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-slide">
                        <div class="testi-card">
                            <div class="testi-stars" aria-label="Rated 4.8 out of 5">4.8 <span>/ 5</span></div>
                            <blockquote>
                                "My wife, our young son, and I had a wonderful honeymoon trip. Everything was planned perfectly. We just enjoyed every moment without worrying about logistics."
                            </blockquote>
                            <div class="testi-footer">
                                <div class="testi-avatar">JA</div>
                                <div>
                                    <cite class="testi-name">John Aquino</cite>
                                    <span class="testi-detail">Occasional Traveller &middot; Singapore</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-slide">
                        <div class="testi-card">
                            <div class="testi-stars" aria-label="Rated 4.5 out of 5">4.5 <span>/ 5</span></div>
                            <blockquote>
                                "It was a sudden trip for me and my kids, but everything worked out perfectly. This trip gave us more time together before my son leaves for college. Very meaningful and smooth experience."
                            </blockquote>
                            <div class="testi-footer">
                                <div class="testi-avatar">MO</div>
                                <div>
                                    <cite class="testi-name">Maria Ocampo</cite>
                                    <span class="testi-detail">Traveler &middot; Thailand</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button class="slider-btn slider-btn--next" id="sliderNext" aria-label="Next testimonial">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>

        <div class="slider-dots" id="sliderDots"></div>
    </section>

    <!--CTA SECTION-->
<section class="cta-section">
    <div class="cta-inner">
        <p class="cta-accent">Where to next?</p>

        <h2 class="cta-heading">
        Pick a package, or have one <em>built for you</em>
        </h2>

        <p class="cta-sub">
            Choose from the trips above, or send us your dates and budget and we will put an itinerary together.
        </p>

        <div class="cta-buttons">
        <a href="#packages" class="cta-btn cta-btn--primary">
            Browse the packages
        </a>
        <a href="pages/contact.php?concern=custom" class="cta-btn cta-btn--secondary">
            Ask for a custom itinerary
        </a>
        </div>
    </div>

    <div class="cta-trust">
        <p>Tailored experiences</p>
        <p class="cta-trust-dot"></p>
        <p>No hidden fees</p>
        <p class="cta-trust-dot"></p>
        <p>Personal travel support</p>
    </div>
</section>
    <!-- Button -->
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>

</html>
