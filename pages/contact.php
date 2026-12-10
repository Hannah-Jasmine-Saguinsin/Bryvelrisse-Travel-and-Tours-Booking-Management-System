<?php
require_once __DIR__ . '/../back-end/database.php';
require_once __DIR__ . '/../back-end/helpers.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact Bryvelrisse Travel and Tours. Call +63 942 269 9852, email us or send a message, and a travel consultant will contact you within 1 to 3 working days.">
    <title>Contact | Bryvelrisse Travel and Tours</title>
    <meta name="csrf-token" content="<?= h(csrf_token('contact_csrf')) ?>">

    <!-- Icons (Font Awesome, stored locally) -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles: global first, then this page -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/contact.css">

    <!-- Scripts (defer = run after the HTML has loaded) -->
    <script src="../assets/js/navbar.js" defer></script>
    <script src="../assets/js/contact.js" defer></script>
</head>
<body>
    <?php
    $activePage = 'contact';
    $root = '../';
    include __DIR__ . '/../includes/navbar.php';
    ?>

    <main id="main">

    <!--Hero + Contact Form-->
    <section class="hero-contact" id="hero">
        <!-- Background image via CSS; overlay done in CSS -->
        <div class="hero-overlay"></div>

        <div class="hero-content reveal">
            <span class="hero-eyebrow">We'd love to hear from you</span>
            <h1 class="hero-title">Get in Touch<br><em>With Us</em></h1>
            <p class="hero-sub">Send us a message and a travel consultant will contact you within 1 to 3 working days. Prefer to talk? Call <a href="tel:+639422699852" class="hero-phone">+63 942 269 9852</a>.</p>
        </div>

        <!-- ── Main Contact Form Card ── -->
        <div class="contact-wrapper reveal reveal-delay-1">

            <!-- LEFT: form -->
            <div class="contact-form-card">
                <h2 class="card-title">Send Us a Message</h2>

                <form id="mainForm" novalidate>
                    <div class="form-row">
                        <div class="form-group" data-field="fullName">
                            <label for="fullName">Full Name <span class="req">*</span></label>
                            <div class="input-wrap">
                                <i class="fa-regular fa-user input-icon"></i>
                                <input type="text" id="fullName" name="fullName" placeholder="Enter your name" autocomplete="name">
                            </div>
                            <span class="err-msg"></span>
                        </div>
                        <div class="form-group" data-field="email">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <div class="input-wrap">
                                <i class="fa-regular fa-envelope input-icon"></i>
                                <input type="email" id="email" name="email" placeholder="youremail@email.com" autocomplete="email">
                            </div>
                            <span class="err-msg"></span>
                        </div>
                    <div class="form-group" data-field="phone">
                     <label for="phone">Phone Number <span class="req">*</span></label>
                        <div class="input-wrap">
                        <i class="fa-solid fa-phone input-icon"></i>
                            <input type="tel" id="phone" name="phone" placeholder="+63 9XX XXX XXXX" autocomplete="tel">
                        </div>
                         <span class="err-msg"></span>
                    </div>
                    </div>

                    <div class="form-group" data-field="subject">
                        <label for="subject">Subject <span class="req">*</span></label>
                        <div class="input-wrap select-wrap">
                            <i class="fa-solid fa-tag input-icon"></i>  
                            <select id="subject" name="subject">
                                <option value="">— Select a subject —</option>
                                <option value="Tour Inquiry">Tour Inquiry</option>
                                <option value="Booking">Booking</option>
                                <option value="Package Pricing">Package Pricing</option>
                                <option value="Payments">Payments</option>
                                <option value="Refunds">Refunds / Cancellations</option>
                                <option value="Travel Insurance">Travel Insurance</option>
                                <option value="Visa Assistance">Visa / Passport Assistance</option>
                                <option value="Custom Itinerary">Custom Itinerary</option>
                                <option value="Other">Other</option>
                            </select>
                            <i class="fa-solid fa-chevron-down select-caret"></i>
                        </div>
                        <span class="err-msg"></span>
                    </div>

                    <div class="form-group" data-field="message">
                        <label for="message">Message <span class="req">*</span></label>
                        <textarea id="message" name="message" rows="5" placeholder="Tell us about your dream trip — destinations, dates, group size, special requests…"></textarea>
                        <span class="err-msg"></span>
                    </div>

                    <div class="form-feedback success" id="mainSuccess" role="alert">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Your message was sent! A travel consultant will contact you within 1 to 3 working days.</span>
                    </div>
                    <div class="form-feedback error" id="mainError" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span id="mainErrorMsg">Please fix the highlighted fields.</span>
                    </div>

                    <button type="submit" class="btn-primary" id="mainSubmit">
                        <span class="btn-label"><i class="fa-solid fa-paper-plane"></i>&nbsp; Send Message</span>
                        <span class="btn-spinner"><i class="fa-solid fa-circle-notch fa-spin"></i></span>
                    </button>
                </form>
            </div>

            <!-- RIGHT: contact info + socials -->
            <div class="contact-info-panel">
                <h2 class="panel-title">Contact Info</h2>
                <p class="panel-sub">Reach us directly through any of the channels below.</p>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="info-text">
                        <span class="info-label">Phone</span>
                        <a href="tel:+639422699852">+63 942 269 9852</a>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fa-regular fa-envelope"></i></div>
                    <div class="info-text">
                        <span class="info-label">Email</span>
                        <a href="mailto:bryvelrissetravelandtours@gmail.com">bryvelrissetravelandtours@gmail.com</a>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fa-regular fa-clock"></i></div>
                    <div class="info-text">
                        <span class="info-label">Office Hours</span>
                        <span>Mon – Fri, 8:00 AM – 6:00 PM</span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="info-text">
                        <span class="info-label">Location</span>
                        <span>336 E. Bautista St.,<br>Brgy. San Vicente,<br> Angono, Philippines, 1930</span>
                    </div>
                </div>

                <div class="socials-row">
                    <a href="https://www.facebook.com/share/1YTtkZ2UkY/" target="_blank" rel="noopener" class="social-btn facebook" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="mailto:bryvelrissetravelandtours@gmail.com" class="social-btn email" aria-label="Email">
                        <i class="fa-regular fa-envelope"></i>
                    </a>
                    <a href="tel:+639422699852" class="social-btn phone" aria-label="Phone">
                        <i class="fa-solid fa-phone"></i>
                    </a>
                    <a href="https://www.google.com/maps/place/336+E+Bautista+St,+Angono,+1930+Rizal/@14.5233892,121.1428003,17z/data=!3m1!4b1!4m6!3m5!1s0x3397c6955a4ae49d:0xab32088e8de36c2d!8m2!3d14.5233841!4d121.1476712!16s%2Fg%2F11f776jr0_?entry=ttu&g_ep=EgoyMDI2MDQxMi4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener" class="social-btn location" aria-label="Location">
                        <i class="fa-solid fa-location-dot"></i>
                    </a>
                </div>
            </div>

        </div><!-- /contact-wrapper -->
    </section>


    <!--(FAQ)-->
    <section class="faq-section" id="faq">
        <div class="section-header reveal">
            <span class="section-eyebrow">Got questions?</span>
            <h2 class="section-title">Frequently Asked<br>Questions</h2>
            <div class="title-bar"></div>
        </div>

        <div class="faq-list reveal">
            <div class="faq-item">
                <button class="faq-question" aria-expanded="false">
                    <span>How do I book a tour?</span>
                    <i class="fa-solid fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>Send an inquiry through our <a href="booking.php">booking form</a> or the contact form above, email us, call us, or message our Facebook page Bryvelrisse Travel and Tours. Within 1 to 3 working days a travel consultant will contact you, then we finalise everything by phone or at a meeting: the package, dates, final price and payment. Prices on the website are estimates and may vary.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" aria-expanded="false">
                    <span>What payment methods are accepted?</span>
                    <i class="fa-solid fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>We accept bank transfers (BDO, BPI, Metrobank), GCash, PayMaya, and major credit/debit cards. For international bookings, we also accept PayPal. A deposit may be required to confirm your reservation.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" aria-expanded="false">
                    <span>Can I cancel or reschedule my booking?</span>
                    <i class="fa-solid fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p> All packages cannot be transferred or exchanged. Any changes after vouchers are issued are treated as cancellation and will have charges. Customers must provide a correct email and accept it as the main way to receive booking details and vouchers, and the company is not responsible if these are not received.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" aria-expanded="false">
                    <span>Do you offer travel insurance?</span>
                    <i class="fa-solid fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>Yes! We offer travel insurance assistance as part of our services. We partner with reputable insurance providers to help cover trip cancellations, medical emergencies, lost baggage, and more. Ask us about adding insurance to your package.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" aria-expanded="false">
                    <span>Can you assist with visa and passport applications?</span>
                    <i class="fa-solid fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>Absolutely. Our team provides visa application guidance and documentation assistance for various countries. While we cannot guarantee visa approval, we'll help make sure your application is complete and accurate. Passport renewal assistance is also available.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" aria-expanded="false">
                    <span>Are your tour packages customizable?</span>
                    <i class="fa-solid fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>Yes! Every traveler is different. We offer fully customizable itineraries, so you can choose your own destinations, travel dates, accommodation type, activities, and group size. Just get in touch and we'll tailor a package that suits your budget and preferences perfectly.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" aria-expanded="false">
                    <span>Do you handle group tours and corporate travel?</span>
                    <i class="fa-solid fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>Yes! We specialize in group tours, team outings, and corporate travel arrangements. We manage everything from transport and accommodation to itinerary planning and on-ground coordination. Special rates apply for groups of 10 or more.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" aria-expanded="false">
                    <span>What destinations do you cover?</span>
                    <i class="fa-solid fa-plus faq-icon"></i>
                </button>
                <div class="faq-answer">
                    <p>We cover both domestic Philippine destinations (Palawan, Siargao, Batanes, Cebu, and more) and international destinations across Asia, Europe, and beyond.</p>
                </div>
            </div>
        </div>
    </section>



    <!--(CTA Section)-->
    <section class="cta-section" id="cta">
        <div class="cta-overlay"></div>
        <div class="cta-content reveal">
            <span class="hero-eyebrow">Your adventure awaits</span>
            <h2 class="cta-title">Ready to Start<br>Your Journey?</h2>
            <p class="cta-sub">From pristine beaches to mountain peaks, we turn your dream destination into lasting memories.</p>
            <div class="cta-buttons">
                <a href="destinations.php#destination-columns" class="btn-cta primary">
                    <i class="fa-solid fa-compass"></i> Explore Packages
                </a>
                <a href="#hero" class="btn-cta outline" id="bookNowBtn">
                    <i class="fa-solid fa-calendar-check"></i> Book Now
                </a>
            </div>
        </div>
    </section>

    <!-- Button -->
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
