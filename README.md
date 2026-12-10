# Bryvelrisse Travel and Tours – Booking Inquiry System

A website for Bryvelrisse Travel and Tours. Visitors can browse tour packages, look up departure dates,
and send a **booking inquiry**. No payment happens online: the staff reviews each inquiry in the admin
panel and contacts the customer within 1–3 working days.

Built with plain PHP, MySQL/MariaDB, HTML, CSS and JavaScript (no frameworks). Everything, fonts and
icons included, is stored in the project, so it also works without internet.

For a full explanation of how the system works (logins, passwords, validation, booking, admin),
see **HOW_IT_WORKS.md**.

## Folder structure

```
index.php       home page (stays in the root so the site opens at the project address)
pages/          the other public pages: about, destinations, booking, contact, login, account, ...
admin/          admin panel: dashboard, packages, users
back-end/       PHP files that receive the forms (they answer in JSON) + database.php, helpers.php
                config.sample.php: template for the online settings (see "Putting it online")
includes/       navbar.php and footer.php, shared by the public pages (they use $root, see navbar.php)
assets/
    css/        one stylesheet per page + style.css (shared) and navbar.css
    js/         one script per page
    images/     photos used on the pages
    fonts/      Montserrat, Caveat, Playfair Display (with their OFL license)
    icons/      small SVG icons used on the pages
    vendor/     Font Awesome (local copy)
database/       bryvelrisse_travel.sql (the whole database) and the create_admin.php tool
                old/: the earlier step-by-step SQL files, kept for reference only
uploads/        profile pictures uploaded by users
.htaccess       security rules (blocks private files, sends old page addresses to pages/)
```

## Running it on XAMPP (your computer)

1. Copy the project folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin (http://localhost/phpmyadmin):
    1. Click **New**, name the database `bryvelrisse_travel`, choose `utf8mb4_unicode_ci`, click **Create**.
    2. With that database selected, open **Import**, choose `database/bryvelrisse_travel.sql`, click **Import**.
4. Create an admin account (run this from the project folder):

    ```
    C:\xampp\php\php.exe database\create_admin.php you@example.com "YourPassword1"
    ```

    The password needs 8–64 characters, with an uppercase letter, a lowercase letter and a number.
5. Open the site, for example
   `http://localhost/Bryvelrisse-Travel-and-Tours-Booking-Management-System/`.
   Admins who log in are taken to `admin/dashboard.php`.

The XAMPP database settings (localhost, root, no password) are in `back-end/database.php`.
On XAMPP, "Forgot password" shows the reset link on screen, because XAMPP cannot send email.

## Putting it online (web hosting)

Any normal PHP hosting works (Hostinger, cPanel hosts, InfinityFree, etc.).
**Needs:** PHP 7.4 or newer (8.x recommended) and MySQL 5.7+ or MariaDB 10.3+. The standard PHP extensions
`pdo_mysql`, `mbstring` and `fileinfo` must be on (they almost always are); `gd` is used for profile pictures if available.

1. **Create the database.** In the hosting control panel, open *MySQL Databases*: create a database and a
   database user, and give the user ALL privileges on that database. Write down the database name,
   user name and password (hosts usually add a prefix, like `u123456_bryvelrisse`).
2. **Import the tables.** Open phpMyAdmin from the control panel, select the new database, open **Import**
   and choose `database/bryvelrisse_travel.sql`.
3. **Settings file.** In `back-end/`, copy `config.sample.php` to a new file called `config.php`, and fill in:
    - `$DB_HOST`, `$DB_NAME`, `$DB_USER`, `$DB_PASS`: from step 1
    - `SITE_URL`: the address of the website, e.g. `https://www.yoursite.com` (no `/` at the end)
    - `MAIL_FROM`: an email address on your domain (create one in the control panel), used for password reset emails

   `config.php` contains a password: never share it or upload it to GitHub (it is already in `.gitignore`).
4. **Upload the files** into the website folder (usually `public_html`), with the File Manager or FTP.
   Upload everything **except**: `.git/`, `DEFENSE_NOTES.md`, and the pictures inside `uploads/avatars/`
   (keep the folder itself with its `index.html` and `.htaccess`).
5. **Make the uploads folder writable** if your host asks: `uploads/avatars` should be 755 (some hosts need 775).
6. **Create the admin account:**
    - With SSH (Terminal) access: `php database/create_admin.php you@example.com "YourPassword1"`
    - Without SSH: sign up on the website like a customer, then in phpMyAdmin run
      `UPDATE users SET role = 'admin' WHERE email = 'you@example.com';` and log in again.
7. **Turn on HTTPS.** Activate the free SSL certificate in the control panel. When `https://` works, open
   `.htaccess` and remove the `#` in front of the two HTTPS lines, so every visitor uses the secure address.
8. **Test it** (see "Quick test" below), including *Forgot password*: the email should arrive within a few
   minutes (check the spam folder).

**If something goes wrong:**

| Problem | Fix |
|---|---|
| "The site is temporarily unavailable" | The database details in `back-end/config.php` are wrong. |
| Error 500 on every page | The host does not allow `Options -Indexes`: put a `#` in front of that line in `.htaccess`. |
| Old links like `/about.php` show 404 | The host has no mod_rewrite. Use the `pages/...` addresses. |
| Reset emails never arrive | Check `MAIL_FROM` is an address on your own domain; some free hosts block `mail()`. |
| Profile picture upload fails | Make `uploads/avatars` writable (755 or 775). |

## Quick test

- Home page: search "Japan", pick a date and the number of travelers, then press Search.
- Booking page: choose a package and a departure date, fill in the traveler details
  (including the senior citizen / PWD question), and send the inquiry.
- Admin dashboard: the inquiry appears in the list; change its status.
- Contact page: send a message; it appears under *Messages* in the admin dashboard.
- Account page: edit your details, change your password, upload a profile picture.
- Log out, use *Forgot password*, and log in with the new password.
