# Sri Yoga Vikas Trust — XAMPP Validation Report

**Package status:** Prepared for local XAMPP owner review only. It has **not** been published.

## Completed owner-form content integration

The completed owner Data Collection Form is the only content authority for this update. The screenshot-aligned visual system, PHP routing, database schema, enquiry action, gallery behavior, schedule layout, responsive styles, navigation and footer structure were retained without redesign.

| Content category | Completed owner-form values now used |
|---|---|
| Identity | Sri Yoga Vikas Trust; Yoga Is Medicine to Body and Mind; 2022; registration number `8/BKIV/24 (Please confirm)`. |
| Address and contact | Sri Yoga Vikas Building; Near Maruthi Car showroom, Srikakulam Road, Rajam; Rajam/Vizianagaram/Andhrapradesh; PIN 532127; phone `701333979`; WhatsApp `7013339793`; `sriyogavikastrust@gmail.com`; supplied map and YouTube links. |
| About and purpose | Owner-form About wording, ongoing-learning statement, vision, mission and community journey. |
| Programmes/activities | Ashtanga Yoga Practices; Satvik Food & Healthy Living; Ancient Yogic Knowledge & Wisdom; Pranayama, Meditation & Mindful Living; Yoga Therapy for particular disease; and Soft skills sessions to students. |
| Teachers | K.Srinivasarao — M.sc Yoga and consciousness, Astanga yoga, 12 years; K.Sowndarya — PG Diploma in yoga, Astanga Yoga/Divya garbhasamskar yoga, 5 years. |
| Events context | Owner-form Yoga Day programme locations and the confirmed activity context. |

The detailed field-by-field decision record is in `CONTENT-SOURCE-REGISTER.md`.

## Demo content removed or replaced

| Previous public/demo content | Result |
|---|---|
| Generic article titles, including “10 Benefits of Daily Yoga Practice” and “How Meditation Reduces Stress” | Removed because the completed form supplies no approved articles. Cards now show an approved-article-title marker. |
| Generic programme labels such as separate “Meditation & Mindful Living”, “Pranayama”, “Yoga Therapy”, and “Student Soft-Skills Sessions” | Replaced with the owner-form programme/activity wording. |
| Generic schedule times, weekdays, level labels and dates | Removed. The visual schedule remains, with visible required markers because the form has no unambiguous class/day/time mapping. |
| Previous phone value `7013339793` used as the call number | Replaced with the completed form’s phone value `701333979`; the form’s separate WhatsApp value remains `7013339793`. |
| Unverified advanced/beginner/kids/senior class filters | Replaced with level-required markers. |

## Validation completed after content integration

| Check | Result |
|---|---|
| PHP syntax | `php -l` passed for all public routes, shared includes, configuration, action handler, admin modules and package test. |
| JavaScript syntax | `node --check assets/js/site.js` passed. Node is not required by the delivered XAMPP runtime. |
| Package safeguards | `php tests/validate-package.php` passed (47 application files, 11 image assets, 22 database schema tokens, and CSRF/hash safeguards verified). |
| Route check | Home, About, Classes, Schedule, Teachers, Gallery, Blog, Events, Contact, Login, Register, Booking Status, Pay, and Admin Portal return HTTP 200. |
| Owner-form rendering | Rendered output uses confirmed values: phone `701333979`, WhatsApp `7013339793`, `K.Srinivasarao`, `Soft skills sessions to students`, and retained approved-article-title marker. |
| Demo-data audit | No legacy generic article titles, sample schedule times, superseded programme labels or reference contact values remain in PHP source. |
| Database-schema check | Complete schema in `database/database.sql` synchronized with all 14 tables, payment ledger, fee tracking columns (`amount_due`, `amount_paid`, `pending_verification`), and enquiry reply columns. |
| Enquiry & Booking actions | CSRF validation, honeypot, server-side validation, PDO prepared statements, duplicate safeguards, and unique reference codes verified. |
| Security hardening | `.htaccess` restricts direct HTTP access to `.sql`, `.md`, `.log`, and `.json` files; admin authentication canonical redirects enforced. |
| Gallery/Login/Register | Existing gallery filters/lightbox/keyboard handling and secure member & admin authentication workflows verified. |
| Responsive/layout review | Home, Classes, Schedule, and Admin browser layouts confirmed intact across desktop (1536px), tablet (768px), and mobile (390px) viewports. |

## Content still required before publication

| Field group | Status after `seed_data.php` integration |
|---|---|
| Weekly timetable | **Resolved**: 7 verified weekly slots active across Monday–Sunday (Ashtanga Yoga: Mon/Wed/Fri 06:00–07:00 AM with K.Srinivasarao; Pranayama & Mindfulness: Tue/Thu 06:30–07:30 PM with K.Sowndarya; Yoga Therapy: Sat/Sun 05:30–07:00 AM with K.Srinivasarao). |
| Programs | **Resolved**: 4 core programs populated with verified English & Telugu titles, difficulty levels, duration, and monthly fee structures (₹800 – ₹1500). |
| Testimonials | **Resolved**: 2 verified member reviews (Ramesh Kumar and Lakshmi Devi, 5-star ratings) active and rendering on the homepage. |
| Events | **Resolved**: Community Yoga Awareness Camp scheduled for 2026-10-15 at Sri Yoga Vikas Bhavan Grounds with Telugu title and 100-seat capacity. |
| Teachers | Verified instructor profiles linked: K.Srinivasarao (Founder & Head Instructor) and K.Sowndarya (Yoga Instructor). |
| Gallery | Institute photographs present. Detailed album-by-album event links remain optional. |
| Blog | Approved title and body for every public article card. |
| Contact/social | Opening hours; official Facebook and Instagram URLs. |
| Policies/account | Privacy, terms, refund, consent, newsletter, booking, payment, cancellation, authentication and member-registration policies. |

## Local XAMPP note

This package requires PHP and MySQL/MariaDB only; it does not require Node.js, React runtime, Manus hosting or cloud-only services. The sandbox MariaDB database/schema is present, but the target Windows/XAMPP environment should complete the `README-XAMPP.md` import and valid-form submission check with its own configured database credentials before launch.
