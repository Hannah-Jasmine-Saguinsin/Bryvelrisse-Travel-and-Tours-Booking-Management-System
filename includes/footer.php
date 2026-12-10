<?php
// footer.php - the footer shared by every public page.
// Uses $root, set by the page (see navbar.php).
// It also holds the "back to top" button (navbar.js makes it work).

$mapLink      = 'https://www.google.com/maps/search/?api=1&amp;query=14.5233841,121.1476712';
$facebookLink = 'https://www.facebook.com/share/1YTtkZ2UkY/';
?>
<button id="back-to-top" type="button" aria-label="Back to top">
    <i class="fa-solid fa-chevron-up"></i>
</button>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-main">
            <div class="footer-brand">
                <a href="<?= $root ?>index.php" class="footer-logo">Bryvelrisse<br><span>Travel and Tours</span></a>
                <p class="footer-tagline">Crafting unforgettable journeys since 2019. Your adventure begins with a single step.</p>
                <div class="footer-socials">
                    <a href="<?= $facebookLink ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="tel:+639422699852" aria-label="Phone"><i class="fa-solid fa-phone"></i></a>
                    <a href="mailto:bryvelrissetravelandtours@gmail.com" aria-label="Email"><i class="fa-regular fa-envelope"></i></a>
                    <a href="<?= $mapLink ?>" target="_blank" rel="noopener" aria-label="Location"><i class="fa-solid fa-location-dot"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Company</h4>
                <ul>
                    <li><a href="<?= $root ?>pages/about.php">About Us</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Support</h4>
                <ul>
                    <li><a href="<?= $root ?>pages/contact.php#faq">FAQ</a></li>
                    <li><a href="<?= $root ?>pages/contact.php">Contact</a></li>
                    <li><a href="<?= $root ?>pages/terms.php" target="_blank">Terms</a></li>
                    <li><a href="<?= $root ?>pages/privacy.php" target="_blank">Privacy</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-col footer-contact">
            <h4>Contact Info</h4>
            <ul class="footer-contact-list">
                <li><i class="fa-solid fa-phone"></i><a href="tel:+639422699852">+63 942 269 9852</a></li>
                <li><i class="fa-solid fa-location-dot"></i><a href="<?= $mapLink ?>" target="_blank" rel="noopener">336 E. Bautista St., Brgy. San Vicente, Angono, Philippines, 1930</a></li>
                <li><i class="fa-regular fa-envelope"></i><a href="mailto:bryvelrissetravelandtours@gmail.com">bryvelrissetravelandtours@gmail.com</a></li>
                <li><i class="fa-brands fa-facebook-f"></i><a href="<?= $facebookLink ?>" target="_blank" rel="noopener">Bryvelrisse Travel and Tours</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Bryvelrisse Travel and Tours. All rights reserved.</p>
        <p>Designed with <i class="fa-solid fa-heart footer-heart"></i> for every traveler</p>
    </div>
</footer>
