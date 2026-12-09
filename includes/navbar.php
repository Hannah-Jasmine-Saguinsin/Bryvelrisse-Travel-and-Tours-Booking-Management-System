<?php
// navbar.php - the top menu shared by every public page.
// How to use: set $activePage and $root before including this file, for example (in pages/about.php):
//     $activePage = 'about';
//     $root = '../';   // the way back to the project folder ('' for index.php)
//     include __DIR__ . '/../includes/navbar.php';
// The page must already have loaded back-end/database.php (that starts the session).

if (!isset($activePage)) {
    $activePage = '';
}
if (!isset($root)) {
    $root = '';
}

// Is someone logged in? Then we show "Account" instead of "Log In".
$isLoggedIn = !empty($_SESSION['user_id']);

// The menu links: page key => [file, text shown]
$menuLinks = [
    'home'         => [$root . 'index.php', 'Home'],
    'destinations' => [$root . 'pages/destinations.php', 'Destinations'],
    'about'        => [$root . 'pages/about.php', 'About'],
    'contact'      => [$root . 'pages/contact.php', 'Contact'],
];
?>
<nav class="navigation">
    <a href="<?= $root ?>index.php" class="logo">
        <img src="<?= $root ?>assets/images/Bryvelrisse-Logo.png" alt="Bryvelrisse Travel and Tours" class="logo-img">
    </a>

    <div class="nav-links">
        <?php foreach ($menuLinks as $key => $link): ?>
            <?php if ($key === $activePage): ?>
                <a href="<?= $link[0] ?>" class="active" aria-current="page"><?= $link[1] ?></a>
            <?php else: ?>
                <a href="<?= $link[0] ?>"><?= $link[1] ?></a>
            <?php endif; ?>
        <?php endforeach; ?>

        <a href="<?= $root ?>pages/booking.php" class="btn-booking"<?= $activePage === 'booking' ? ' aria-current="page"' : '' ?>>
            <i class="fa-solid fa-plane nav-icon" aria-hidden="true"></i> Booking
        </a>

        <?php if ($isLoggedIn): ?>
            <a href="<?= $root ?>pages/account.php" class="btn-login"<?= $activePage === 'account' ? ' aria-current="page"' : '' ?>>
                <i class="fa-solid fa-circle-user nav-icon" aria-hidden="true"></i> Account
            </a>
        <?php else: ?>
            <a href="<?= $root ?>pages/login.php" class="btn-login">
                <i class="fa-solid fa-user nav-icon" aria-hidden="true"></i> Log In
            </a>
        <?php endif; ?>
    </div>

    <!-- Hamburger button, only visible on small screens (see navbar.js) -->
    <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">
        <i class="fa-solid fa-bars"></i>
    </button>
</nav>
