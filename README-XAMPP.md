# Sri Yoga Vikas Trust — Local XAMPP Package

This is a self-contained **PHP 8.x and MySQL/MariaDB** package for local Windows/XAMPP review. It uses local images, CSS, JavaScript, PHP and MySQL only. It does **not** require Node.js, npm, React, Manus hosting, or a network connection for its local assets and page rendering.

> **Status:** The package is intentionally configured with `noindex,nofollow` and has **not** been published. Use it for owner review and local XAMPP testing only.

## Included reference-aligned website

The package has been rebuilt around the supplied screenshot system: green utility bar; spacious white header; editorial serif headings; desktop navigation; green pill-shaped Book a Class CTA; split hero; benefit strip; programme cards; visual schedule; gallery filters/lightbox; reference-style account shell; and a deep-green multi-column footer.

The filled institute form is integrated into the package. Confirmed identity, address, phone, email, map link, registration number, establishment year, About wording, vision, mission, activities and two instructor records are used. Missing details remain visible as `[CONTENT REQUIRED]`; do not replace them with guesswork. See `CONTENT-SOURCE-REGISTER.md` for the full content decision record.

## Folder destination

Copy the complete `sri-yoga-vikas` folder to:

```text
C:\xampp\htdocs\sri-yoga-vikas\
```

The local site URL is:

```text
http://localhost/sri-yoga-vikas/
```

## Step-by-step setup

| Step | Action |
|---|---|
| 1 | Install XAMPP for Windows, if it is not already installed. |
| 2 | Open the XAMPP Control Panel and start **Apache** and **MySQL**. |
| 3 | Copy the complete `sri-yoga-vikas` folder into `C:\xampp\htdocs\`. |
| 4 | Open `http://localhost/phpmyadmin/` in Chrome or Edge. |
| 5 | Choose **Import**, select `C:\xampp\htdocs\sri-yoga-vikas\database\database.sql`, and click **Import**. |
| 6 | Open `C:\xampp\htdocs\sri-yoga-vikas\config\database.php`. Confirm the normal XAMPP defaults or update them for your local MySQL installation. |
| 7 | Open `http://localhost/sri-yoga-vikas/`. |
| 8 | Open `http://localhost/sri-yoga-vikas/contact.php` and submit a disposable local test enquiry. |

## Database configuration

The starter values are suitable for a typical new XAMPP installation:

```php
const APP_BASE_URL = '/sri-yoga-vikas';
const DB_HOST = 'localhost';
const DB_NAME = 'sri_yoga_vikas';
const DB_USER = 'root';
const DB_PASS = '';
```

If the folder is renamed, update `APP_BASE_URL` to the matching URL path. Do not place database credentials in JavaScript. Optional server-environment overrides `SRI_YOGA_DB_USER` and `SRI_YOGA_DB_PASS` are available only for advanced local testing.

## Local page checklist

| Page | Local URL |
|---|---|
| Home | `http://localhost/sri-yoga-vikas/` |
| About | `http://localhost/sri-yoga-vikas/about.php` |
| Classes | `http://localhost/sri-yoga-vikas/programs.php` |
| Schedule | `http://localhost/sri-yoga-vikas/schedule.php` |
| Teachers | `http://localhost/sri-yoga-vikas/teachers.php` |
| Gallery | `http://localhost/sri-yoga-vikas/gallery.php` |
| Blog | `http://localhost/sri-yoga-vikas/articles.php` |
| Events | `http://localhost/sri-yoga-vikas/events.php` |
| Contact | `http://localhost/sri-yoga-vikas/contact.php` |
| Member Login | `http://localhost/sri-yoga-vikas/login.php` |
| Member Register | `http://localhost/sri-yoga-vikas/register.php` |
| Booking Status | `http://localhost/sri-yoga-vikas/booking-status.php` |
| Direct UPI Pay | `http://localhost/sri-yoga-vikas/pay.php` |
| Admin Portal | `http://localhost/sri-yoga-vikas/admin-login.php` (or `/admin/`) |
| Privacy Policy | `http://localhost/sri-yoga-vikas/privacy.php` |
| Terms of Service | `http://localhost/sri-yoga-vikas/terms.php` |

## Enquiry form checks

The contact form posts to `actions/submit-enquiry.php` and stores valid local submissions in the `contact_enquiries` MySQL/MariaDB table.

1. Submit the form empty and confirm that required browser validation appears.
2. Submit a valid disposable local test message and confirm a success notice appears after redirect.
3. In phpMyAdmin, open database `sri_yoga_vikas`, then table `contact_enquiries`, and confirm one row is present.
4. Submit the identical message again within two minutes and confirm the duplicate safeguard prevents another row.
5. Test an invalid email address and confirm no row is inserted.

The server-side action retains CSRF validation, a hidden honeypot, output escaping, PDO prepared statements, server-side validation, a duplicate-submission window and non-sensitive messages.

## Browser and responsive checks

Check the full desktop header first. Then use Chrome/Edge device emulation at approximately **768px** and **390px** wide. Confirm the mobile menu, gallery filters, fullscreen gallery viewer, ArrowLeft/ArrowRight/Escape gallery controls, form layout, visual schedule grid, and stacked Login/Register cards work as intended. All nine supplied images are in `assets/images/` and are not loaded from Manus storage.

## Optional local command-line validation

If PHP is available in a Windows terminal, run this from the package folder:

```text
php tests/validate-package.php
```

This validates expected routes, local images, SQL schema tokens and enquiry safeguards. It does not replace the phpMyAdmin import and live XAMPP form check.

## Owner approvals still required before publication

| Required decision | Current package behavior |
|---|---|
| Weekly timetable, level, teachers by class, capacity, fees and booking process | The visual layouts remain, with required markers rather than made-up schedule details. |
| Teacher portraits, roles, biographies and additional teacher records | Two data-form qualification records are used; missing cards remain placeholders. |
| Gallery captions/categories/dates/photo counts and event records | Supplied images are used; unconfirmed content remains visibly required. |
| Facebook and Instagram links; opening hours | Not guessed or linked. |
| Privacy, terms, refund, newsletter, payment, cancellation, consent and authentication policies | The relevant content remains marked required; account forms are disabled. |
| Approved official logo artwork | A text-and-monogram fallback is used until the logo asset is supplied. |

For the final verification record, read `XAMPP-VALIDATION-REPORT.md`.
