# DEFENSE NOTES (private study sheet)

> **Delete or move this file out of the project folder before you submit.**
> It is for your own review only. (The .htaccess file already blocks `.md` files from the browser,
> but it should not be in the submitted folder.)
>
> For the full explanation of every feature (logins, passwords, validation, booking, admin) see HOW_IT_WORKS.md.
>
> Tip: open each file named here and follow along. Panelists can tell when someone has memorised
> answers and when someone actually understands the code.

---

## 1. System Architecture Overview

### What the system does
Bryvelrisse is an **inquiry-only** booking website. Visitors browse packages and send a booking
inquiry. **Nothing is paid online.** The staff reads each inquiry in the admin panel and contacts the
customer within **1–3 working days** to confirm the final price.

### The three layers

| Layer | What it is | Where it lives |
|---|---|---|
| **Front-end** (what the user sees) | HTML made by PHP pages, styled with CSS, made interactive with JavaScript | `index.php` + `pages/*.php`, `assets/css/`, `assets/js/` |
| **Back-end** (the rules) | PHP files that receive form data, check it, and answer in JSON | `back-end/` |
| **Database** (the memory) | MySQL/MariaDB database `bryvelrisse_travel` | created by `database/bryvelrisse_travel.sql` |

### Folder map
```
index.php                        -> home page (kept in the root so the site opens at the project address)
pages/                           -> the other public pages: about, destinations, booking, contact, login,
                                    account, forgot-password, reset-password, terms, privacy
includes/navbar.php, footer.php  -> shared parts, included by every public page. Each page sets $root
                                    ('' for index.php, '../' for pages/) so the links work from both folders
assets/css/  assets/js/          -> one CSS + one JS file per page (style.css + navbar.css are shared)
assets/images/ fonts/ vendor/    -> pictures, fonts, Font Awesome icons (all local, no internet needed)
back-end/                        -> form handlers + database.php (connection) + helpers.php (security helpers)
admin/                           -> dashboard.php, packages.php, users.php (admins only)
database/                        -> SQL files to import + create_admin.php
```

### How the parts talk to each other (example: the booking page)
1. The browser opens **pages/booking.php**.
2. booking.php connects to the database through **back-end/database.php** (which gives it `$pdo`),
   reads the packages, departures, prices and itineraries, and prints the page.
3. At the bottom of booking.php, one small script hands that data to JavaScript:
   `const bookingData = <?= json_encode([...]) ?>;`
4. **assets/js/booking.js** uses `bookingData` to build the 4 steps without reloading the page.
5. When the user presses *Submit*, `sendInquiry()` sends the form with `fetch()` to
   **back-end/booking_inquiry.php** (written `../back-end/...` because the page is inside `pages/`).
6. booking_inquiry.php checks everything again, saves one row in the `booking_inquiries` table,
   and answers in JSON, e.g. `{"success": true, "inquiry_id": 12}`.
7. booking.js shows the success screen. The admin sees the inquiry in **admin/dashboard.php**.

The contact form (contact.js → `back-end/contact_submit.php`), the login (login.js →
`back-end/login_back-end.php`) and the home page search (searchbar.js → `back-end/search_packages.php`)
all work the same way: **page → JS → fetch() → back-end PHP → JSON reply**.

### Main database tables
- `users`: customers and admins (`role`), passwords stored as **hashes**
- `packages`, `package_departures`, `package_price_tiers`, `package_departure_surcharges`, `package_itinerary_days`: the catalog
- `booking_inquiries`: one row per booking inquiry (includes `adults`, `children`, `seniors_pwd`)
- `contact_messages`: messages from the contact page
- `rate_limits`: remembers recent actions per IP address, to stop spam

### Online hosting
The XAMPP database settings are in `back-end/database.php`. On a web host, `back-end/config.php`
(copied from `config.sample.php`) replaces them with the host's database details, and adds `SITE_URL`
and `MAIL_FROM` for the password-reset email. `.htaccess` blocks private files (`.sql`, `.md`, config files).
- `login_attempts`: failed logins, for the lockout
- `password_resets`: one-time links for *Forgot password*

---

## 2. Step-by-Step Logic Walkthrough (booking inquiry)

File: **assets/js/booking.js**. All the user's choices are kept in one object called `booking`
(destination, package, departure, names, `adults`, `children`, `seniorAnswer`, `seniorCount` …).
`goToStep(n)` shows step *n* and hides the others.

### Step 1: Trip
- The user picks a destination; `showPackages()` lists its packages using `buildPackageCard()`.
- Each card shows a price from `getStartingPrice()` (explained in *The estimate* below).
- `choosePackage()` saves the chosen package in `selectedPackage`.

### Step 2: Dates
- `showDepartures()` lists the departure dates of that package (they can be filtered by city and month).
  `pickDeparture()` saves the chosen one in `selectedDeparture`.
- The user also picks a trip type, an optional budget range and notes.

### Step 3: Travelers (the form inputs and the special rules)
1. **Contact details.** `validateInput(id, checkFunction)` checks first name, last name, email
   and phone. A wrong field gets the `has-error` class (red) and the cursor jumps to it.
2. **Group size.** `setUpCounter()` makes the − / + counters:
   - adults: minimum **1**, maximum **99**
   - children: minimum **0**, maximum **99**
   - The buttons turn off at the limit, so a wrong number cannot be typed.
3. **Children are ages 0–12.** The page says so next to the counter. Child rates depend on the
   airline and on whether the trip is local or international, so the estimate does **not** subtract a
   child discount. The consultant confirms it.
4. **Senior citizens / PWD question (required).**
   - The user must answer **Yes** or **No**: `booking.seniorAnswer` starts as `''` (not answered).
   - The *Next* button (`next3` listener) checks
     `booking.seniorAnswer === 'no' || booking.seniorAnswer === 'yes'`. If neither, it shows
     `#seniorErr` and stops.
   - If **Yes**, a "How many?" counter appears. `updateSeniorQuestion()` keeps the count between
     **1** and the **total number of travelers** (adults + children), so there can never be more
     seniors than people.
   - `getSeniorCount()` returns 0 for "No", or the count for "Yes". This is the value sent to the server.

### The estimate (`calculateEstimate()`)
```
total = (rate per person + per-person surcharges) × number of travelers + one-time surcharges
```
- **Rate** (`getRate()`): every price is per person.
  - **Packages with real group rates** (11 packages, from the official flyers), e.g. Amore+ Tales of
    Europe: 20+ pax = 3,288, 25+ = 3,188, 30+ = 3,088, 35+ = 2,988, 40+ = 2,888.
    `getGroupPriceFor()` picks the biggest group size the group has reached, so 27 travelers pay the
    25+ rate. A group smaller than every size (e.g. 4 people) pays the smallest-group rate (20+ = 3,288).
    `getNextGroupPrice()` finds the next size up, and the estimate says *"Add 3 more travelers to get the
    30+ pax rate"*.
  - **All other packages have no group discount**: the same price for every traveler, so the total just
    adds up per person. If they have several options (twin sharing, Comfort Class…), the user picks one
    (the cheapest by default).
- **Surcharges** (`getSurcharges()`): extra fees of the chosen departure, split into
  "per person" and "once".
- **Travelers** = adults + children.
- If a package has no price yet, the estimate says *price on request*.
- `showEstimate()` prints the result with the note **"Prices may vary"**. Senior, PWD and child
  discounts are **not** subtracted, because they depend on the airline. The consultant confirms the
  final price.

### Step 4: Review and submission
1. `fillReview()` copies every answer into the review panel; the *Edit* buttons go back to a step.
2. The user must tick the consent box (`agreeConsent`).
3. `sendInquiry()` builds the form data and sends it with `fetch('../back-end/booking_inquiry.php')`.
   It includes two tokens:
   - `csrf_token`: proves the form came from our own page
   - `request_token`: stops a double click from saving the inquiry twice
4. **The server checks everything again** (never trust the browser). In order, in
   `back-end/booking_inquiry.php`:
   1. It must be a POST with a valid CSRF token: `csrf_valid('booking_csrf_token', ...)`. If not → error 403.
   2. Duplicate check: the same `request_token` was already saved → it returns the same inquiry id.
   3. Field checks:
      - `readCount('adults', 1)` and `readCount('children', 0)` accept whole numbers up to 99
      - `isValidName()`, plus email, phone and trip type checks
      - **seniors_pwd is required** and must not be more than adults + children
      - consent must be `1`
      - Any error → 422.
   4. `rate_limited($pdo, 'booking', 6, 60)`: at most 6 inquiries per hour per IP address → 429.
   5. The package and departure must still be active and available, and not before
      `MIN_DEPARTURE_DATE` → 409.
   6. A **prepared statement** (`INSERT ... VALUES (?, ?, ...)`) saves the row, then it answers
      `{"success": true, "inquiry_id": ...}`.
5. booking.js shows the success screen (`showSuccessScreen()`): *"A travel consultant will contact you within 1 to 3 working days."*

---

## 3. Five Likely Panelist Questions & Confident Answers

### Q1. "How do you stop SQL injection?"
Every query that uses user input is a **prepared statement** with `?` placeholders. Example from
`back-end/booking_inquiry.php`:
```php
$insert = $pdo->prepare("INSERT INTO booking_inquiries (...) VALUES (?, ?, ?, ...)");
$insert->execute([$userId, $packageId, $departureId, ...]);
```
The database receives the SQL and the values **separately**, so a value like `' OR 1=1 --` is
stored as plain text and never runs as SQL. The connection itself is made once in
`back-end/database.php` (PDO). For output, the `h()` function in `back-end/helpers.php`
(`htmlspecialchars`) escapes text before it is printed, which stops XSS.

### Q2. "What if someone skips your JavaScript and sends a fake request, e.g. 500 seniors?"
The JavaScript checks are only for convenience. The **server repeats every check**. In
`booking_inquiry.php`, `readCount()` rejects anything outside 0–99, and this line rejects more
seniors than travelers:
```php
if ($seniorsPwd === null || (... && $seniorsPwd > $adults + $children)) { $errors[] = 'seniors'; }
```
A request without a valid `csrf_token` is rejected first by `csrf_valid()` (from
`back-end/helpers.php`), which compares tokens with `hash_equals()`.

### Q3. "How are passwords stored? Can the admin see them?"
No. `back-end/signup_back-end.php` saves `password_hash($password, PASSWORD_DEFAULT)` (bcrypt), which is a
one-way hash. At login, `back-end/login_back-end.php` uses `password_verify()`. After 5 failed attempts
(`LOGIN_MAX_FAILURES`, counted in the `login_attempts` table) the login is blocked for 15 minutes
(`LOGIN_WINDOW_MINUTES`). After a successful login,
`session_regenerate_id(true)` gives the user a new session id (against session fixation). Even the
admin cannot read a password; a forgotten password is reset through *forgot-password.php* →
*reset-password.php*, or with `database/create_admin.php` for the admin.

### Q4. "How is the price estimate computed, and why isn't it the final price?"
`calculateEstimate()` in `assets/js/booking.js`:
`(getRate() + per-person surcharges) × (adults + children) + one-time surcharges`.
For the packages that have real group rates ("20+ pax", "25+ pax"…), `getRate()` uses the rate of the
biggest group size the group has reached (`getGroupPriceFor()`), so bigger groups pay less per person;
smaller groups pay the smallest-group rate. Every other package has one price for everyone (no group
discount). It is only an estimate because airfare, hotel and
exchange rates change, and child (0–12), senior and PWD discounts depend on the airline and on whether
the trip is local or international. That is why the page says **"Prices may vary"**, and why the system
is **inquiry-only**: the consultant confirms the final price within 1–3 working days.

### Q5. "How do you prevent spam or double submissions?"
Three layers:
1. **Double click:** booking.php gives every form a random `request_token`. booking_inquiry.php
   stores saved tokens in the session (`$_SESSION['booking_inquiry_results']`); the same token
   returns the existing inquiry instead of creating a second one. The Submit button is also disabled
   while sending (`sendInquiry()`).
2. **Flooding:** `rate_limited($pdo, 'booking', 6, 60)` in `back-end/helpers.php` counts actions per
   IP in the `rate_limits` table, at most 6 inquiries per hour. Sign-up and contact messages use it too.
3. **Fake forms on other websites:** the CSRF token (`csrf_token()` / `csrf_valid()`) must match the
   one in the visitor's session.

### Extra questions to prepare for
- *Why is it inquiry-only?* Prices change and discounts need checking, so a person confirms before
  any payment.
- *How does the admin panel stay private?* Every admin page starts with `require_admin()`
  (`back-end/database.php`), which sends visitors who are not logged in to login.php, refuses non-admins (403), and re-checks
  the role in the database on every page.
- *Why no frameworks?* To show the basics clearly: plain PHP, SQL, HTML, CSS and JavaScript.
- *Does it work without internet?* Yes. Fonts (`assets/fonts`) and icons (`assets/vendor`) are stored
  locally.
