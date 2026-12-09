# How the Bryvelrisse Website Works

A complete walkthrough of the system: who can do what, every form and its rules, how passwords and logins
are protected, how a booking inquiry travels from the browser to the admin panel, and the limits that stop abuse.
File and function names are given so you can open the code and follow along.

---

## 1. The big picture

Bryvelrisse is an **inquiry-only** booking website. Customers choose a package and send an inquiry;
**nothing is paid online**. A travel consultant reads the inquiry in the admin panel and contacts the customer
within **1–3 working days** to confirm the final price and payment.

| Part | What it does | Where |
|---|---|---|
| Public pages | Home, Destinations, About, Contact, Booking, Terms, Privacy | `index.php`, `pages/` |
| Account pages | Log in / sign up, My Account, Forgot / Reset password | `pages/login.php`, `pages/account.php`, `pages/forgot-password.php`, `pages/reset-password.php` |
| Back-end | Receives forms, checks them, saves to the database, answers in JSON | `back-end/` |
| Admin panel | Inquiries and messages, packages, user accounts | `admin/` |
| Database | MySQL/MariaDB, 11 tables | `database/bryvelrisse_travel.sql` |

Every page works the same way: **the page (HTML) → its JavaScript checks the form → `fetch()` sends it to a
back-end PHP file → PHP checks everything again and saves it → PHP answers in JSON → the page shows the result.**
The JavaScript checks are only for convenience; the PHP checks are the ones that protect the system.

### Who can do what

| Visitor | Can |
|---|---|
| **Guest** (not logged in) | Browse everything, search, send booking inquiries and contact messages, sign up, log in |
| **Customer** (logged in) | Everything a guest can, plus: booking form filled in for them, inquiries saved to "My Account", edit or delete their own inquiries (while allowed), edit profile, change password, profile picture |
| **Admin** | Everything, plus the admin panel: manage inquiries, messages, packages, departures, prices and user accounts |

### The database tables

| Table | Holds |
|---|---|
| `users` | Customers and admins: name, email, phone, **password hash**, role (`customer`/`admin`), active or deactivated, profile picture |
| `packages` | The 30 tour packages (name, destination, days, airline, inclusions, visible or hidden…) |
| `package_departures` | Departure dates of each package, with city and status (`available`, `full` or `closed`) |
| `package_itinerary_days` | Day-by-day itinerary |
| `package_price_tiers` | Prices per person, including group rates ("20+ pax") and options ("Twin sharing") |
| `package_departure_surcharges` | Extra fees for some departure dates |
| `booking_inquiries` | Every booking inquiry |
| `contact_messages` | Every contact-form message |
| `password_resets` | One-time "forgot password" links (only a hash of each link is stored) |
| `login_attempts` | Failed logins, for the lockout |
| `rate_limits` | Recent actions per IP address, to stop spam |

---

## 2. Sessions: how the site remembers who is logged in

File: `back-end/database.php` (every page and back-end file loads it first).

- When someone logs in, PHP stores their **user id, name, email and role** in a *session* on the server.
  The browser only keeps a random session ID in a cookie.
- The cookie is protected:
  - `HttpOnly`: JavaScript cannot read it.
  - `SameSite=Lax`: other websites cannot use it to send forms.
  - `Secure`: on https, it is only sent over https.
  - It ends when the browser is closed.
- **Every request re-checks the account in the database.** If an admin deactivated or deleted the account, or
  the password was changed on another device, the person is signed out on their next click and the login page
  explains why. (The session remembers a fingerprint of the password hash: `password_fingerprint()`.)
- After every login, sign-up and password change, `session_regenerate_id(true)` gives the user a brand-new session
  ID, which defeats *session fixation* attacks.

---

## 3. Passwords

- **Rules (sign-up, reset, change, admin-created accounts):** 8–64 characters, at least one **uppercase**
  letter, one **lowercase** letter and one **number**, and **no spaces**. One function enforces this everywhere:
  `valid_password()` in `back-end/helpers.php`. The sign-up form also shows a live strength meter (`login.js`).
- **Storage:** passwords are never stored. Only a **bcrypt hash** made by `password_hash()` is saved.
  A hash is one-way: nobody, not even the admin, can turn it back into the password. At login,
  `password_verify()` compares the typed password with the hash.
- **Forgotten password:** a reset link (section 6). An admin can also set a new password for a user in
  *Manage Users*.
- **Changing your password** (My Account → Change password) needs your **current password**. After the change,
  every *other* device is signed out. The one you are using stays logged in.

---

## 4. Sign up

Page: `pages/login.php` (tab "Create Account"). Check in the browser: `assets/js/login.js`.
Check on the server: `back-end/signup_back-end.php`.

| Field | Rule |
|---|---|
| First name, Last name | 2–59 characters; letters (including ñ, é…), with a space, dash, apostrophe or dot between words. "Juan P. Dela Cruz", "Ma. Theresa", "O'Neil", "José Rizal Jr." are accepted; digits and symbols are not. |
| Email | A valid email, up to 150 characters, **not already registered**. Saved in lowercase, so `Juan@Mail.com` and `juan@mail.com` are the same account. |
| Phone | A Philippine mobile number. Typing `0917 123 4567`, `917-123-4567` or `+63 917 123 4567` all work; it is saved as `+639171234567`. |
| Password, Confirm | The password rules above; both boxes must match. |

Extra protection:
- **Same-origin check** (`same_origin_post()`): the request must come from this website's own pages, so a form
  hidden on another site cannot create accounts.
- **Limit:** 5 new accounts per hour from the same IP address.

After a successful sign-up the customer is logged in straight away and sent back to where they were (the booking
page or My Account), otherwise to the home page.

---

## 5. Log in, lockout and log out

Page: `pages/login.php`. Server: `back-end/login_back-end.php`.

1. The browser checks that the email looks valid and the password is not empty.
2. The server checks the request came from the site's own login page (same-origin check).
3. **Lockout:** after **5 wrong passwords for the same email** from the same IP, or **20 wrong passwords from one IP
   in total** (against password guessing across many accounts), logins are blocked for **15 minutes**.
   Every failure is recorded in `login_attempts`.
4. The server finds the user by email and checks the password with `password_verify()`.
   - A wrong password **and** an unknown email give the **same message**, "Invalid email or password", so nobody
     can find out which emails are registered. Both take about the same time too.
   - A deactivated account gets "This account has been deactivated. Please contact us."
5. Success: the failed attempts for that email are cleared, a new session ID is created, and the user is sent to the
   **admin dashboard** (admins), the page they came from (account/booking), or the **home page**.

Visiting the login page while already logged in skips it automatically.

**Log out** is a small form in the navbar that POSTs a secret token to `back-end/logout.php`.
Simply opening the logout address does **not** log anyone out, so another website cannot log you out by hiding
that address in an image.

---

## 6. Forgot password and reset

Pages: `pages/forgot-password.php` → `pages/reset-password.php`.

1. The user enters their email. (CSRF token required; at most **5 requests per 15 minutes** per IP.)
2. The answer is **always the same**: "If that email is registered, …". The form cannot be used to discover
   which emails have accounts.
3. If the account exists and is active:
   - a random **64-character token** is made (`random_bytes`);
   - only its **SHA-256 hash** is saved in `password_resets`, with an expiry of **30 minutes**;
   - any older reset link for that user is deleted.
4. The link reaches the user:
   - **On XAMPP** (browsing on the same computer): the link is shown on screen ("Demo mode"), because XAMPP
     cannot send email. It is **never** shown to anyone browsing from another computer.
   - **Online:** the link is **emailed** (`sendResetEmail()`), built from `SITE_URL` in `back-end/config.php`.
     It is never built from the address the visitor typed, which could be faked.
5. On the reset page the user enters the new password twice (same password rules). The server then:
   - saves the new hash;
   - marks the link as **used**, so it **works only once**;
   - clears the login lockout;
   - signs out every other device.
6. Expired, used or fake links show "This reset link is invalid, expired or already used."

---

## 7. My Account

Page: `pages/account.php` + `assets/js/account.js`. Every form here carries a CSRF token.

| Section | What it does / rules |
|---|---|
| **Your details** | Edit full name (same name rule) and phone (PH mobile, or blank). |
| **Profile picture** | JPG, PNG or WebP, up to **2 MB** and 6000×6000 px. The server checks the *real* file type (not just the name), then **re-draws** it as a 400×400 JPEG, which removes hidden data, so a disguised file cannot get through. Pictures are saved in `uploads/avatars/`, where running scripts is blocked. |
| **Change password** | Current password + new password twice (see section 3). |
| **My bookings** | Every inquiry made while logged in, with its status. |

Inquiry status as the customer sees it:
- **Received**: new, not yet handled. The customer may **edit** it (travelers, trip type, budget, phone, notes) or **delete** it.
- **In progress**: a consultant has started on it. It can no longer be edited or deleted online (contact the office).
- **Closed**: finished. It can be deleted from the list.

Deleting is a *soft delete*: the inquiry disappears from the customer's list, but the staff keep the record (the
admin sees "Deleted by the customer"). Customers can only ever change **their own** inquiries; the server checks
the owner on every change.

---

## 8. Finding a trip: Home and Destinations

**Home search bar** (`index.php`, `assets/js/searchbar.js`, server `back-end/search_packages.php`):
1. *Where to?* Typing shows matching destinations from the database (only destinations that have upcoming
   available departures).
2. *When?* The calendar only lets you pick the **real departure dates** of that destination
   (from 1 Dec 2026 and never in the past: `MIN_DEPARTURE_DATE`).
3. *Who?* Adults (at least 1) and children, up to 99 each.
4. *Search* opens the booking page with the destination, date and travelers already filled in.

The search only reads data, and it is protected against SQL injection. Even `%` and `_` typed in the box are
treated as plain text.

**Destinations page** (`pages/destinations.php`, `assets/js/destinations.js`):
- Tabs: All / International / Domestic, plus a search box.
- Every package card shows: days and nights, airline, next departure, and the price per person.
- Packages with group rates also show **"Group rates available: as low as … per person for N+ travelers"**.
- *View package* opens a window with the itinerary, departure dates, inclusions and exclusions, and the price.
- *Book now* opens the booking page for that destination.

---

## 9. The booking inquiry (the main feature)

Page: `pages/booking.php`, script `assets/js/booking.js`, server `back-end/booking_inquiry.php`.
Guests can book without an account. For logged-in customers the contact details are filled in automatically,
and the inquiry is saved to their account.

### Step 1: Trip
Choose a destination, then one of its packages. Each package can be expanded to show its itinerary, **price table**
and inclusions.

### Step 2: Dates
Choose a departure date (filter by departure city and month). Departure surcharges, if any, are shown on each date.
Also choose the **trip type** (Package Tour, Custom Itinerary, Honeymoon, Family, Group, Business), an optional
**budget range**, and optional **notes**.

### Step 3: Travelers
| Field | Rule |
|---|---|
| First / last name | Same name rule as sign-up |
| Email | Valid email |
| Phone | 6–30 characters: digits, spaces, `+ ( ) . -` |
| Adults | 1–99 (− / + buttons) |
| Children | 0–99, **ages 0 to 12**. Child rates depend on the airline and on local/international trips, so they are not deducted in the estimate. |
| **Senior citizens / PWD** | **Required.** Answer *Yes* or *No*. *Yes* asks "How many?", from 1 up to the whole group (adults + children). The step cannot continue without an answer. |

### The price estimate (`calculateEstimate()`)

```
Estimated total = (rate per person + per-person surcharges) × (adults + children) + one-time surcharges
```

How the **rate per person** is chosen (`getRate()`):
- **Packages with real group rates** (11 packages, from the official flyers). Example, *Amore+ Tales of Europe*:
  20+ pax = US$3,288, 25+ = 3,188, 30+ = 3,088, 35+ = 2,988, 40+ = 2,888.
  - The group gets the rate of the biggest group size it has reached (`getGroupPriceFor()`): 27 travelers pay the 25+ rate.
  - A group smaller than every size (for example 4 people) pays the smallest-group rate (20+).
  - The estimate tells the customer how many more travelers reach the next, lower rate
    ("Add 3 more travelers to get the 30+ pax rate…").
- **All other packages**: one price per person for everyone, with **no group discount**.
  - If a package has options (Twin sharing, Comfort Class…), the customer picks one; the cheapest is chosen first.
- No price recorded: "Price on request".

The estimate always says **prices may vary**. Senior citizen, PWD and child discounts are **not** deducted, because
they depend on the airline. The consultant confirms the final price.

### Step 4: Review and send
- Every answer is shown with *Edit* buttons.
- The customer must tick the **consent** box: they understand this is an inquiry, not a confirmed booking, and
  prices may vary.
- *Submit* sends everything with `sendInquiry()`.

### What the server checks, in order (`back-end/booking_inquiry.php`)
1. It must be a POST with a valid **CSRF token**, otherwise it is rejected.
2. **Double-click protection.** Each booking form has its own random `request_token`. If that token was already
   saved, the server answers with the **same inquiry** instead of saving a second copy.
3. **Field checks** (`$errors` array):
   - package and departure IDs;
   - names (`isValidName()`), email, phone;
   - adults 1–99, children 0–99 (`readCount()`);
   - **seniors/PWD present, and not more than the group**;
   - trip type from the fixed list;
   - budget ≤ 80 characters, notes ≤ 5,000;
   - consent.
4. **Limit:** 6 inquiries per hour per IP address.
5. The package must still be **visible** and the departure still **available**, and not in the past.
6. Saved with a **prepared statement**. If the customer is logged in, it is linked to their account.

The customer then sees the success screen: *"A travel consultant will contact you within 1 to 3 working days."*

---

## 10. Contact form

Page: `pages/contact.php`, script `assets/js/contact.js`, server `back-end/contact_submit.php`.

| Field | Rule |
|---|---|
| Full name | Same name rule (2–100 characters) |
| Email | Valid email, ≤ 150 characters |
| Phone | Philippine mobile, formatted automatically as `+63 9171234567` |
| Subject | One of: Tour Inquiry, Booking, Package Pricing, Payments, Refunds, Travel Insurance, Visa Assistance, Custom Itinerary, Other (anything else is rejected) |
| Message | Required, up to 5,000 characters; the example text changes with the subject |

Protection:
- a CSRF token;
- one message every **10 seconds** per visitor;
- **5 messages per 15 minutes** per IP.

Links like `contact.php?concern=booking` pick the subject automatically.

---

## 11. Admin panel

Every admin page starts with `require_admin()`:
- Not logged in: sent to the login page.
- Logged in but not an admin: "Access denied" (403).
- The role is **re-checked in the database on every click**, so an admin who is demoted or deactivated loses
  access immediately.

Every change in the panel is a POST with a CSRF token, followed by a redirect.

**Dashboard** (`admin/dashboard.php`)
- *Booking inquiries*: every inquiry with the package, date, group size, seniors/PWD, contact details and notes.
  - Status: **new → contacted → closed** (the customer sees: Received → In progress → Closed).
  - Inquiries deleted by the customer are still listed, marked "Deleted by the customer".
- *Messages*: contact-form messages. Status: **new → read → closed**.
- Counters show how many items are in each status.

**Manage Packages** (`admin/packages.php`)
- Add or edit packages, **show/hide** them on the website.
- Add departures, and change their status (e.g. *full*); add and remove prices and group rates.
- A package or departure that already has customer inquiries **cannot be deleted** (the database refuses it). The
  admin is told to hide it instead, so no customer record ever loses its package.

**Manage Users** (`admin/users.php`)
- Create accounts (customer or admin), edit name, email, phone and role, and set a new password.
- **Deactivate / reactivate**: a deactivated user is signed out at once and cannot log in; their inquiries are kept.
- **Permanent delete**: only for **deactivated** accounts with **no bookings**.
- Safety rules:
  - you cannot deactivate, demote or delete **yourself**;
  - the **last admin** can never be demoted or deactivated.

---

## 12. Security summary

| Threat | Protection | Where |
|---|---|---|
| SQL injection | Every query with user input is a prepared statement (`?` placeholders); emulated prepares are off | everywhere (`$pdo->prepare`) |
| XSS (injected scripts) | Every value printed in a page goes through `h()` (`htmlspecialchars`); JavaScript uses `textContent`, never `innerHTML`, for data | `back-end/helpers.php`, all pages |
| CSRF (forged forms) | Secret token per form, checked with `hash_equals()`; login and sign-up also check the request's origin | `csrf_token()`, `csrf_valid()`, `same_origin_post()` |
| Password theft | bcrypt hashes only; reset tokens stored as SHA-256 hashes | `password_hash()`, `forgot-password.php` |
| Password guessing | Lockout: 5 per email+IP, 20 per IP, 15 minutes | `login_back-end.php` |
| Spam / flooding | Per-IP limits: 5 sign-ups/hour, 6 inquiries/hour, 5 messages/15 min, 5 reset requests/15 min | `rate_limited()` |
| Session hijacking/fixation | HttpOnly + SameSite cookies, new session ID on login, re-check of the account on every request | `database.php` |
| Email discovery | Same answer for unknown emails at login and at "forgot password" | `login_back-end.php`, `forgot-password.php` |
| Malicious uploads | Real file-type check, re-drawn as JPEG, size limits, scripts blocked in `uploads/` | `account.php`, `uploads/avatars/.htaccess` |
| Private files | `.htaccess` blocks `.sql`, `.md`, config files, `includes/` and `database/`; no folder listings | `.htaccess` |
| Clickjacking etc. | Security headers (X-Frame-Options, nosniff, Referrer-Policy) | `.htaccess` |
| Error details leaking | Errors are written to the server log; visitors only see a friendly message | `error_log()` everywhere, `config.php` |

---

## 13. All limits at a glance

| What | Limit |
|---|---|
| Wrong logins | 5 per email+IP, 20 per IP, then 15 minutes blocked |
| New accounts | 5 per hour per IP |
| Booking inquiries | 6 per hour per IP (double clicks never count twice) |
| Contact messages | 1 per 10 seconds per visitor, 5 per 15 minutes per IP |
| Password reset requests | 5 per 15 minutes per IP |
| Reset link | 30 minutes, works once |
| Adults / children per inquiry | 1–99 / 0–99 |
| Seniors / PWD | required; 0 up to the whole group |
| Profile picture | JPG/PNG/WebP, 2 MB, 6000×6000 px max |
| Booking notes / contact message | 5,000 characters |
| Earliest departure sold | 1 December 2026 (`MIN_DEPARTURE_DATE` in `back-end/database.php`) |
