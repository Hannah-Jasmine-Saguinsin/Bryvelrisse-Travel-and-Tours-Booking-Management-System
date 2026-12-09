<?php
// destinations.php - shows all our travel packages
//
// Parts of this page:
//   1. "Best Places to Visit" - 4 featured cards (the $featured list below)
//   2. "More Packages" - every active package from the database, with tabs and a search box
//   3. "View package" window - full details, built by assets/js/destinations.js
//      using the $packages data we pass to it at the bottom of the page

require_once __DIR__ . '/../back-end/database.php';
require_once __DIR__ . '/../back-end/helpers.php';

// ---------- 1. Featured cards ----------
$featured = [
    [
        'title' => 'South Korea - Manila Departure', 'alt' => 'South Korea', 'preview' => 'South Korea - Manila Departure',
        'img' => '../assets/images/destination/south-korea2.jpg', 'preview_img' => '../assets/images/packages/packages-korea-out-manila.jpg',
        'tag' => 'Culture', 'region' => 'international',
        'text' => 'Discover K-culture, scenic spots, and vibrant city life with a convenient Manila departure.',
    ],
    [
        'title' => 'Shanghai, China', 'alt' => 'Shanghai, China', 'preview' => 'Shanghai, China',
        'img' => '../assets/images/destiimages/shanghai.jpg', 'preview_img' => '../assets/images/packages/packages-shanghai-china-southern.jpg',
        'tag' => 'Modernity', 'region' => 'international',
        'text' => 'Experience a dynamic city where futuristic skylines meet rich cultural heritage.',
    ],
    [
        'title' => 'Taiwan', 'alt' => 'Taiwan', 'preview' => 'Taiwan',
        'img' => '../assets/images/destiimages/taiwan.jpg', 'preview_img' => '../assets/images/packages/packages-taiwan.jpg',
        'tag' => 'Top Spots', 'region' => 'international',
        'text' => 'Explore popular attractions, vibrant night markets, and must-visit scenic destinations.',
    ],
    [
        'title' => 'Bali, Indonesia', 'alt' => 'Bali, Indonesia', 'preview' => 'Bali, Indonesia',
        'img' => '../assets/images/destiimages/bali.jpg', 'preview_img' => '../assets/images/packages/packages-bali.jpg',
        'tag' => 'Island Escape', 'region' => 'international',
        'text' => 'Enjoy tropical beaches, serene rice terraces, and a vibrant island culture in one unforgettable getaway.',
    ],
];

// ---------- Photos for each destination ----------
// destination name => [card photo, flyer photo, short tag]
$imageMap = [
    'South Korea'          => ['../assets/images/destination/south-korea.jpg', '../assets/images/packages/packages-korea-out-manila.jpg', 'Culture'],
    'Shanghai, China'      => ['../assets/images/destiimages/shanghai.jpg', '../assets/images/packages/packages-shanghai-china-southern.jpg', 'Modernity'],
    'Taiwan'               => ['../assets/images/destiimages/taiwan.jpg', '../assets/images/packages/packages-taiwan.jpg', 'Top Spots'],
    'Bali, Indonesia'      => ['../assets/images/destiimages/bali.jpg', '../assets/images/packages/packages-bali.jpg', 'Island Escape'],
    'Singapore'            => ['../assets/images/destination/singapore.jpg', '../assets/images/packages/packages-singapore-out-manila.jpg', 'City'],
    'Thailand'             => ['../assets/images/destiimages/thailand.jpg', '../assets/images/packages/packages-thailand.jpg', 'Adventure'],
    'Japan'                => ['../assets/images/destiimages/japan.jpg', '../assets/images/packages/packages-tokyo-or-osaka.jpg', 'Tradition'],
    'Vietnam'              => ['../assets/images/destination/vietnam.jpg', '../assets/images/packages/packages-vietnam.jpg', 'Cultural Journey'],
    'Batanes, Philippines' => ['../assets/images/destination/batanes.jpg', '../assets/images/packages/packages-batanes.jpg', 'Nature'],
    'Morocco'              => ['../assets/images/destiimages/morocco.jpg', '../assets/images/packages/packages-morocco.jpg', 'Exotic Escape'],
    'Europe'               => ['../assets/images/destiimages/colosseum.jpg', '../assets/images/packages/packages-amore.jpg', 'Grand Tour'],
    'Eastern Europe'       => ['../assets/images/destiimages/vienna.jpg', '../assets/images/packages/packages-pilgrimage-eastern-europe.jpg', 'Pilgrimage'],
    'Central Asia'         => ['../assets/images/destiimages/central-asia.jpg', '../assets/images/packages/packages-central-asia.jpg', 'Silk Road'],
    'Turkey'               => ['../assets/images/destiimages/turkey.jpg', '../assets/images/packages/packages-turkey.jpg', 'History'],
    'Kenya & Tanzania'     => ['../assets/images/destiimages/kenya.jpg', '../assets/images/packages/packages-kenya-tanzania.jpg', 'Safari'],
    'South Africa'         => ['../assets/images/destiimages/south-africa.jpg', '../assets/images/packages/packages-south-africa.jpg', 'Safari'],
    'Boracay, Philippines' => ['../assets/images/destiimages/boracay.jpg', '../assets/images/packages/packages-boracay.jpg', 'Beach Escape'],
    'Iloilo & Guimaras, Philippines' => ['../assets/images/destiimages/iloilo.jpg', '../assets/images/packages/packages-iloilo.jpg', 'Heritage'],
    'El Nido, Philippines' => ['../assets/images/destiimages/el-nido.jpg', '../assets/images/packages/packages-el-nido.jpg', 'Island Escape'],
    'Harbin, China'        => ['../assets/images/destiimages/harbin.jpg', '../assets/images/destiimages/harbin.jpg', 'Winter Wonder'],
    'Bhutan & Nepal'       => ['../assets/images/destiimages/bhutan.jpg', '../assets/images/packages/packages-bhutan_nepal.jpg', 'Himalayas'],
    'Dubai & Abu Dhabi'    => ['../assets/images/destiimages/dubai.jpg', '../assets/images/packages/packages-dubai.jpg', 'Luxury'],
    'Singapore & Kuala Lumpur' => ['../assets/images/destiimages/kuala-lumpur.jpg', '../assets/images/packages/packages-singapore-and-kuala-lumpur.jpg', 'City Hopping'],
];

// Some packages share a destination but have their own photo (package id => photo)
$packagePhoto = [
    2 => '../assets/images/destiimages/bellissima.jpg', // Bellissima+ (Milan, Interlaken, Lucerne...)
    5 => '../assets/images/destiimages/vatican.jpg',    // Hail, Holy Queen (Rome, Lourdes, Fatima...)
];

$logo = '../assets/images/Bryvelrisse-Logo.png'; // used when a package has no photo yet

// Splits a text with one item per line into an array, skipping empty lines
function splitLines($text)
{
    $result = [];
    foreach (preg_split('/\R/', (string) $text) as $line) {
        $line = trim($line);
        if ($line !== '') {
            $result[] = $line;
        }
    }
    return $result;
}

// ---------- 2. Load the packages from the database ----------
$packages = [];

try {
    // Active packages that still have at least one available departure date
    $sql = "SELECT p.id, p.name, p.destination, p.description, p.duration_days, p.duration_nights,
                   p.region, p.airline, p.min_pax, p.inclusions, p.exclusions
            FROM packages p
            WHERE p.is_active = 1
              AND EXISTS (SELECT 1 FROM package_departures d
                          WHERE d.package_id = p.id AND d.status = 'available'
                            AND d.depart_date >= GREATEST(CURDATE(), ?))
            ORDER BY p.region ASC, p.destination ASC, p.name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([MIN_DEPARTURE_DATE]);
    $packageRows = $stmt->fetchAll();

    // Upcoming departure dates of every package (package id => list of dates)
    $datesByPackage = [];
    $stmt = $pdo->prepare("SELECT package_id, depart_date, return_date, departure_city
                           FROM package_departures
                           WHERE status = 'available' AND depart_date >= GREATEST(CURDATE(), ?)
                           ORDER BY depart_date, departure_city");
    $stmt->execute([MIN_DEPARTURE_DATE]);
    foreach ($stmt->fetchAll() as $row) {
        $datesByPackage[(int) $row['package_id']][] = $row;
    }

    // Day-by-day itinerary of every package
    $daysByPackage = [];
    $stmt = $pdo->query("SELECT package_id, day_label, location, meals, activities
                         FROM package_itinerary_days ORDER BY package_id, day_order");
    foreach ($stmt->fetchAll() as $row) {
        $daysByPackage[(int) $row['package_id']][] = $row;
    }

    // Price shown on the card. A package can have several prices ("20+ pax", "25+ pax" ...).
    // We show the price for the smallest group (the highest per-person price, what a small group pays).
    // If no price has a group size, we show the cheapest one.
    // Packages with real group rates also get a note with their best group rate (the biggest group size).
    $priceByPackage = [];
    $bestGroupRate = [];
    $stmt = $pdo->query("SELECT package_id, group_size_label, amount, currency
                         FROM package_price_tiers WHERE amount IS NOT NULL");
    foreach ($stmt->fetchAll() as $row) {
        $id = (int) $row['package_id'];
        $amount = (float) $row['amount'];

        // Read the group size from labels like "20+ pax"
        $groupSize = null;
        if (preg_match('/(\d+)\s*\+/', (string) $row['group_size_label'], $match)) {
            $groupSize = (int) $match[1];
        }

        // Best group rate: the price of the biggest group size
        if ($groupSize !== null && (!isset($bestGroupRate[$id]) || $groupSize > $bestGroupRate[$id]['size'])) {
            $bestGroupRate[$id] = ['size' => $groupSize, 'amount' => $amount];
        }

        if (!isset($priceByPackage[$id])) {
            $priceByPackage[$id] = ['amount' => $amount, 'currency' => $row['currency'], 'group' => $groupSize];
            continue;
        }

        $current = $priceByPackage[$id];
        $isBetter = false;
        if ($groupSize !== null && ($current['group'] === null || $groupSize < $current['group'])) {
            $isBetter = true; // a smaller group size wins
        } elseif ($groupSize === null && $current['group'] === null && $amount < $current['amount']) {
            $isBetter = true; // no group sizes at all: the cheaper price wins
        }

        if ($isBetter) {
            $priceByPackage[$id] = ['amount' => $amount, 'currency' => $row['currency'], 'group' => $groupSize];
        }
    }

    // Build one array per package with everything the page needs
    foreach ($packageRows as $row) {
        $id = (int) $row['id'];
        $dates = $datesByPackage[$id] ?? [];

        // Photos
        $photo = $logo;
        $flyer = $logo;
        $tag = 'Package';
        $hasPhoto = isset($imageMap[$row['destination']]);
        if ($hasPhoto) {
            $photo = $imageMap[$row['destination']][0];
            $flyer = $imageMap[$row['destination']][1];
            $tag = $imageMap[$row['destination']][2];

            if (isset($packagePhoto[$id])) {
                $photo = $packagePhoto[$id];
            }
            if ($row['destination'] === 'South Korea' && stripos($row['name'], 'Cebu') !== false) {
                $flyer = '../assets/images/packages/packages-korea-out-cebu.jpg';
            }
        }

        // Departure cities, for example "Cebu, Manila"
        $cities = [];
        foreach ($dates as $date) {
            if (!in_array($date['departure_city'], $cities, true)) {
                $cities[] = $date['departure_city'];
            }
        }
        sort($cities);

        // Short description for the card
        $days = (int) $row['duration_days'];
        $text = trim((string) $row['description']);
        if ($text === '') {
            $text = ($days > 0 ? $days . '-day trip' : 'Trip') . ' to ' . $row['destination'];
            $text .= $cities ? '. Departures from ' . implode(', ', $cities) . '.' : '.';
        } elseif (mb_strlen($text) > 160) {
            $text = mb_substr($text, 0, 157) . '...';
        }

        $packages[] = [
            'id'          => $id,
            'title'       => $row['name'],
            'alt'         => $row['destination'],
            'img'         => $photo,
            'preview_img' => $flyer,
            'fallback'    => !$hasPhoto,
            'tag'         => $tag,
            'region'      => $row['region'],
            'text'        => $text,
            'days'        => $days,
            'nights'      => (int) $row['duration_nights'],
            'airline'     => trim((string) $row['airline']),
            'min_pax'     => (int) $row['min_pax'],
            'cities'      => implode(', ', $cities),
            'dep_count'   => count($dates),
            'next_date'   => $dates ? $dates[0]['depart_date'] : null,
            'price'       => $priceByPackage[$id]['amount'] ?? null,
            'currency'    => $priceByPackage[$id]['currency'] ?? 'PHP',
            'group_rate'  => $bestGroupRate[$id] ?? null, // ['size' => 40, 'amount' => 2888] or null
            // Extra details for the "View package" window
            'full' => [
                'itinerary'  => $daysByPackage[$id] ?? [],
                'dates'      => $dates,
                'inclusions' => splitLines($row['inclusions']),
                'exclusions' => splitLines($row['exclusions']),
            ],
        ];
    }
} catch (PDOException $e) {
    error_log('destinations.php could not load packages: ' . $e->getMessage());
}

// Connect each featured card to its real package, so it opens the same "View package" window.
// For South Korea there are two packages, so the one with "Manila" in the name is preferred.
foreach ($featured as $index => $card) {
    $featured[$index]['pkg_id'] = null;

    foreach ($packages as $package) {
        $sameName = strcasecmp($package['alt'], $card['alt']) === 0 || strcasecmp($package['title'], $card['title']) === 0;
        if (!$sameName) {
            continue;
        }

        $bothManila = stripos($card['title'], 'Manila') !== false && stripos($package['title'], 'Manila') !== false;
        if ($featured[$index]['pkg_id'] === null || $bothManila) {
            $featured[$index]['pkg_id'] = $package['id'];
        }
    }
}

// ---------- "Why travel with us" boxes ----------
$values = [
    ['icon' => 'planning-icon.svg',         'title' => 'Curated Itineraries', 'text' => 'Every destination is hand-picked to ensure maximum value and comfort for our travelers.'],
    ['icon' => 'airplane-ticket-icon.svg',   'title' => 'Hassle-Free Booking', 'text' => 'From flights to hotels, we manage all the paperwork and logistics for you.'],
    ['icon' => 'technical-support-icon.svg', 'title' => 'Expert Support',      'text' => 'Get 24/7 travel assistance throughout your entire journey with our dedicated team.'],
    ['icon' => 'discount-icon.svg',          'title' => 'Best Value',          'text' => 'We negotiate the best rates and package deals to make your dream vacation affordable.'],
    ['icon' => 'location-icon.svg',          'title' => 'Local Expertise',     'text' => 'Our team has firsthand knowledge of each destination to provide authentic experiences.'],
    ['icon' => 'diamond-icon.svg',           'title' => 'Premium Quality',     'text' => 'We partner with top-rated accommodations and service providers for your peace of mind.'],
];

// Numbers shown on the filter tabs
$countAll = count($packages);
$countInternational = 0;
$countDomestic = 0;
foreach ($packages as $package) {
    if ($package['region'] === 'international') {
        $countInternational++;
    } else {
        $countDomestic++;
    }
}

// Featured card ("Best Places to Visit")
function renderFeaturedCard($card)
{
    $searchText = strtolower($card['title'] . ' ' . $card['tag'] . ' ' . $card['text']);
    ?>
    <li class="dest-item dest-item--spot" data-region="<?= h($card['region']) ?>" data-search="<?= h($searchText) ?>">
        <button type="button" class="text-card d2-card d2-card--spot"
                <?php if (!empty($card['pkg_id'])): ?>data-package="<?= (int) $card['pkg_id'] ?>"<?php else: ?>data-preview-src="<?= h($card['preview_img']) ?>"<?php endif; ?>
                data-preview-alt="<?= h($card['preview']) ?>" data-destination="<?= h($card['alt']) ?>">
            <img src="<?= h($card['img']) ?>" alt="<?= h($card['alt']) ?>" class="text-card__image" loading="lazy" data-fallback-logo>
            <span class="d2-card__shade" aria-hidden="true"></span>
            <span class="d2-card__tag"><?= h($card['tag']) ?></span>
            <span class="d2-card__info">
                <span class="d2-card__title"><?= h($card['title']) ?></span>
                <span class="d2-card__text"><?= h($card['text']) ?></span>
                <span class="d2-card__cta">View package <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </span>
        </button>
    </li>
    <?php
}

// Package card ("More Packages"): photo, title, key facts, price and buttons
function renderPackageCard($package)
{
    $isInternational = $package['region'] === 'international';
    $regionLabel = $isInternational ? 'International' : 'Domestic';
    $searchText = strtolower($package['title'] . ' ' . $package['alt'] . ' ' . $package['tag'] . ' ' . $package['text'] . ' ' . $package['cities'] . ' ' . $package['airline']);

    $duration = '';
    if ($package['days'] > 0) {
        $duration = $package['days'] . ' days';
        if ($package['nights'] > 0) {
            $duration .= ' / ' . $package['nights'] . ' nights';
        }
    }

    $currencySign = $package['currency'] === 'USD' ? 'US$' : '&#8369;';
    ?>
    <li class="dest-item d2-pkg-item" data-region="<?= h($package['region']) ?>" data-search="<?= h($searchText) ?>">
        <article class="d2-pkg">
            <button type="button" class="d2-pkg__media" data-package="<?= $package['id'] ?>" aria-label="View details of <?= h($package['title']) ?>">
                <img src="<?= h($package['img']) ?>" alt="" class="text-card__image<?= $package['fallback'] ? ' is-fallback' : '' ?>" loading="lazy" data-fallback-logo>
                <span class="d2-pkg__shade" aria-hidden="true"></span>
                <span class="d2-pkg__badge"><?= $regionLabel ?></span>
                <span class="d2-pkg__title"><?= h($package['title']) ?></span>
            </button>
            <div class="d2-pkg__body">
                <ul class="d2-pkg__meta">
                    <?php if ($duration !== ''): ?>
                        <li><i class="fa-regular fa-clock" aria-hidden="true"></i> <?= h($duration) ?></li>
                    <?php endif; ?>
                    <?php if ($package['airline'] !== ''): ?>
                        <li><i class="fa-solid fa-plane" aria-hidden="true"></i> <?= h($package['airline']) ?></li>
                    <?php endif; ?>
                </ul>
                <?php if ($package['next_date']): ?>
                    <p class="d2-pkg__next"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i>Next departure: <strong><?= date('M j, Y', strtotime($package['next_date'])) ?></strong></p>
                <?php endif; ?>
                <p class="d2-pkg__price">
                    <?php if (!empty($package['price'])): ?>
                        <span>Per person, may vary</span> <strong><?= $currencySign ?><?= number_format($package['price']) ?></strong>
                    <?php else: ?>
                        <span>Price on request</span>
                    <?php endif; ?>
                </p>
                <?php if (!empty($package['group_rate'])): ?>
                    <p class="d2-pkg__group">
                        <i class="fa-solid fa-users" aria-hidden="true"></i>
                        Group rates available: as low as <strong><?= $currencySign ?><?= number_format($package['group_rate']['amount']) ?></strong> per person for <?= (int) $package['group_rate']['size'] ?>+ travelers
                    </p>
                <?php endif; ?>
                <div class="d2-pkg__actions">
                    <button type="button" class="d2-btn d2-btn--ghost" data-package="<?= $package['id'] ?>">View package</button>
                    <a href="booking.php?destination=<?= rawurlencode($package['alt']) ?>" class="d2-btn d2-btn--gold">Book now</a>
                </div>
            </div>
        </article>
    </li>
    <?php
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Browse every Bryvelrisse tour package, from Philippine islands to Europe and Asia, with departure dates, inclusions and per-person prices.">
    <title>Destinations | Bryvelrisse Travel and Tours</title>

    <!-- Icons (Font Awesome, stored locally) -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles: global first, then this page -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/destinations.css">

    <!-- Scripts (defer = run after the HTML has loaded) -->
    <script src="../assets/js/navbar.js" defer></script>
    <script src="../assets/js/destinations.js" defer></script>
</head>
<body class="dest2-page">

    <?php
    $activePage = 'destinations';
    $root = '../';
    include __DIR__ . '/../includes/navbar.php';
    ?>

    <main>
        <!-- Split hero -->
        <header class="d2-hero">
            <div class="d2-wrap d2-hero__inner">
                <div>
                    <span class="d2-hero__accent">Wander to wonder</span>
                    <h1>Explore Our <em>Destinations</em></h1>
                    <p>Explore our curated selection of local and international travel packages, planned end to end by people who know the way.</p>
                    <div class="d2-hero__actions">
                        <a href="#all-packages" class="d2-btn d2-btn--gold">Browse packages <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
                    </div>
                    <div class="d2-hero__tagline">Pick, plan, travel</div>
                </div>
                <div class="d2-collage" role="group" aria-label="Destination photos. Select one to view it larger.">
                    <?php foreach (array_slice($featured, 0, 3) as $d) : ?>
                        <button type="button" class="d2-shot" data-full="<?= h($d['preview_img'] ?? $d['img']) ?>" data-fallback="<?= h($d['img']) ?>" data-caption="<?= h($d['alt']) ?>" aria-label="View photo: <?= h($d['alt']) ?>">
                            <img src="<?= h($d['preview_img'] ?? $d['img']) ?>" alt="<?= h($d['alt']) ?>" loading="eager" data-fallback-logo>
                            <span class="d2-shot__label"><i class="fa-solid fa-magnifying-glass-plus" aria-hidden="true"></i><?= h($d['alt']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
                <dialog class="d2-lightbox" id="d2-lightbox" aria-label="Photo viewer">
                    <figure>
                        <img id="d2-lb-img" src="" alt="">
                        <figcaption id="d2-lb-cap"></figcaption>
                        <button type="button" class="d2-lb-btn d2-lb-close" id="d2-lb-close" aria-label="Close photo"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                        <button type="button" class="d2-lb-btn d2-lb-prev" id="d2-lb-prev" aria-label="Previous photo"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
                        <button type="button" class="d2-lb-btn d2-lb-next" id="d2-lb-next" aria-label="Next photo"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
                    </figure>
                </dialog>
            </div>
        </header>

        <!-- Best Places to Visit -->
        <section class="d2-section" id="destination-columns" aria-labelledby="featured-title">
            <div class="d2-wrap">
                <div class="d2-head d2-head--center">
                    <div>
                        <span class="d2-head__hand">Top-rated getaways</span>
                        <h2 id="featured-title">Best places to visit</h2>
                        <p>Our top-rated and most requested getaways.</p>
                    </div>
                </div>
                <ul class="d2-grid d2-spot">
                    <?php foreach ($featured as $d) { renderFeaturedCard($d); } ?>
                </ul>
            </div>
        </section>

        <!-- More Packages -->
        <section class="d2-section d2-section--soft" id="all-packages" aria-labelledby="packages-title">
            <div class="d2-wrap">
                <div class="d2-head d2-head--tools">
                    <div>
                        <span class="d2-head__hand">Every flyer we run</span>
                        <h2 id="packages-title">More packages</h2>
                        <p>International trips, cultural escapes and local getaways. Prices are per-person estimates and may vary.</p>
                    </div>

                    <div class="d2-toolbar">
                        <div class="d2-tabs" role="group" aria-label="Filter packages by region">
                            <button type="button" class="d2-tab" data-filter="all" aria-pressed="true">All <span><?= $countAll ?></span></button>
                            <button type="button" class="d2-tab" data-filter="international" aria-pressed="false">International <span><?= $countInternational ?></span></button>
                            <button type="button" class="d2-tab" data-filter="domestic" aria-pressed="false">Domestic <span><?= $countDomestic ?></span></button>
                        </div>
                        <div class="d2-search">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                            <label for="d2-search-input" class="sr-only">Search packages</label>
                            <input type="search" id="d2-search-input" placeholder="Search packages" autocomplete="off">
                        </div>
                    </div>
                </div>

                <ul class="d2-pkgs" id="dest-grid">
                    <?php foreach ($packages as $d) { renderPackageCard($d); } ?>
                </ul>
                <div class="d2-empty" id="dest-empty" role="status" aria-live="polite">
                    <strong>No packages found</strong>
                    Try a different search or select "All" to see every package.
                </div>
            </div>
        </section>

        <!-- Flyer preview window (opened by assets/js/destinations.js) -->
        <div class="modal-preview" id="destination-preview" aria-hidden="true">
            <button type="button" class="modal-preview__backdrop" aria-label="Close preview"></button>
            <div class="modal-preview__box" role="dialog" aria-modal="true" aria-label="Destination image preview">
                <div class="modal-preview__head">
                    <span class="modal-preview__eyebrow">Package flyer</span>
                    <h3 class="modal-preview__title" id="destination-preview-title"></h3>
                </div>
                <div class="modal-preview__stage">
                    <img src="" alt="" class="modal-preview__img" id="destination-preview-image">
                </div>
                <div class="modal-preview__actions">
                    <a href="booking.php" class="modal-preview__book"><i class="fa-solid fa-plane" aria-hidden="true"></i> Book Now</a>
                    <a href="#" class="modal-preview__download" id="destination-preview-download" download>
                        <i class="fa-solid fa-download" aria-hidden="true"></i> Download
                    </a>
                </div>
                <button type="button" class="modal-preview__close" aria-label="Close preview">&times;</button>
            </div>
        </div>

        <!-- Why choose us -->
        <section class="d2-section why-choose-us" aria-labelledby="why-title">
            <div class="d2-wrap">
                <div class="d2-head d2-head--center">
                    <div>
                        <span class="d2-head__hand">Why travelers trust us</span>
                        <h2 id="why-title">Why choose our packages</h2>
                        <p>The values that drive every journey we plan.</p>
                    </div>
                </div>
                <div class="d2-values">
                    <?php foreach ($values as $v) : ?>
                    <div class="d2-value">
                        <div class="d2-value__icon">
                            <img src="../assets/icons/<?= h($v['icon']) ?>" alt="" aria-hidden="true">
                        </div>
                        <h3><?= h($v['title']) ?></h3>
                        <p><?= h($v['text']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Call to action (full-width background) -->
        <section class="d2-cta" aria-labelledby="cta-title">
            <div class="d2-wrap">
                <span class="d2-cta__hand">Ready when you are</span>
                <h2 id="cta-title">Found a destination you love?</h2>
                <p>Tell us where you want to go and our team will help you plan the trip.</p>
                <div class="d2-cta__actions">
                    <a href="booking.php" class="d2-btn d2-btn--gold"><i class="fa-solid fa-plane" aria-hidden="true"></i> Book a trip</a>
                    <a href="contact.php" class="d2-btn d2-btn--outline">Contact us</a>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <!-- "View package" window. The details inside are filled in by assets/js/destinations.js -->
    <dialog class="d2-pd" id="d2-pd" aria-labelledby="d2-pd-title">
        <button type="button" class="d2-pd__close" id="d2-pd-close" aria-label="Close details"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        <div class="d2-pd__scroll">
            <div class="d2-pd__hero">
                <img id="d2-pd-img" src="" alt="">
                <div class="d2-pd__heroinfo">
                    <div class="d2-pd__chips" id="d2-pd-chips"></div>
                    <h3 class="d2-pd__title" id="d2-pd-title"></h3>
                </div>
            </div>
            <div class="d2-pd__content" id="d2-pd-content"></div>
        </div>
        <div class="d2-pd__foot">
            <button type="button" class="d2-btn d2-btn--outline" id="d2-pd-back">Close</button>
            <a class="d2-btn d2-btn--gold" id="d2-pd-book" href="booking.php">Book now</a>
        </div>
    </dialog>

    <!-- Package details for the "View package" window. assets/js/destinations.js reads this. -->
    <script>
        const packageData = <?= json_encode(array_column($packages, null, 'id'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    </script>

</body>
</html>