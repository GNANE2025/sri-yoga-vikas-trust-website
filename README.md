# Sri Yoga Vikas Trust — Website & Member Management System

[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat&logo=php&logoColor=white)](#prerequisites)
[![Database](https://img.shields.io/badge/MySQL-5.7%2B%20%2F%20MariaDB%2010.4%2B-4479A1?style=flat&logo=mysql&logoColor=white)](#database-setup)
[![Environment](https://img.shields.io/badge/Server-Apache%20%2F%20XAMPP-F3702A?style=flat&logo=apache&logoColor=white)](#local-development-setup)
[![Bilingual](https://img.shields.io/badge/Language-English%20%7C%20Telugu-16a34a?style=flat)](#localization--bilingual-support)

A comprehensive, production-grade web portal and administrative management system developed for **Sri Yoga Vikas Trust**, a wellness and yoga institution located in Rajam, Andhra Pradesh, India (Registration No: `8/BKIV/24`, Est. 2022).

---

## 📌 Project Overview

The website provides public institutional presence, class schedules, program catalogs, photo galleries, upcoming events, and contact enquiry intake. In addition, it features an Amazon-inspired member portal with 1-click mobile OTP sign-in, self-service class bookings with UPI payment verification, security settings, and an administrative dashboard for trust staff to manage members, bookings, fee collections, content, and visitor analytics.

---

## 🚀 Key Features

### Public Portal
- **Modern Responsive Design**: Mobile-first design with smooth scroll transitions, hero banners, and benefit highlights.
- **Bilingual Support (English & Telugu)**: Seamless language toggling with persistent cookies and session states (`is_telugu()`).
- **Program Catalog & Timetables**: Dynamic listing of yoga programs (Ashtanga, Pranayama, Meditation, Yoga Therapy, Kids Soft Skills) with weekly class timetable filtering.
- **Interactive Photo Gallery**: Category-filtered gallery with modal lightbox and keyboard navigation.
- **Events & Community Camps**: Registration and information on institutional workshops and community wellness camps.
- **Direct Class Booking & UPI Verification**: Booking flow with automated seat tracking, dynamic QR code generation, and UTR reference submission.
- **Real-Time Booking Status**: Live tracking pass and Server-Sent Events (SSE) updates for instant booking status confirmation.

### Member Portal & Authentication
- **Multi-Method Login**: Standard password login alongside 1-click mobile SMS/WhatsApp OTP login.
- **Robust Forgot Password Workflow**: 3-step wizard with masked contact info, 6-digit auto-advancing segmented inputs, anti-brute force attempt limits (5 attempts), 60-second resend cooldown timer, multi-channel switching (SMS/WhatsApp &harr; Email), and password strength analysis.
- **Member Security Center**: Self-service profile updates, phone/email OTP verification, and optional Two-Factor Authentication (2FA).

### Administrative Management (Admin Portal)
- **Executive Analytics Dashboard**: Overview cards for total revenue, active members, pending bookings, new enquiries, and daily visitor metrics.
- **Class Booking & Attendance Manager**: Approve, reject, or mark bookings as completed with automated seat counter synchronization.
- **Fee Collection & Payment Ledger**: Track UPI transactions, cash collections, bank transfers, and generate payment receipts.
- **Content Management System (CMS)**: Manage programs, instructors, weekly timetable schedules, upcoming events, photo galleries, and student reviews.
- **Live Enquiry Polling**: Real-time AJAX polling for incoming contact messages with reply logging.

---

## 🛠️ Technology Stack

| Layer | Technology |
|---|---|
| **Backend** | Native PHP 8.1+ (Strict types `declare(strict_types=1)`) |
| **Database** | MySQL 5.7+ or MariaDB 10.4+ (InnoDB, `utf8mb4_unicode_ci`) |
| **Web Server** | Apache 2.4+ (with `mod_rewrite` enabled via `.htaccess`) |
| **Frontend** | Semantic HTML5, Vanilla CSS3 (Custom properties, grid, flexbox), Vanilla ES6+ JavaScript |
| **Email Service** | Custom SMTP socket client (`includes/smtp.php`) supporting TLS/SSL |
| **SMS/OTP Gateway** | Multi-driver engine supporting WhatsApp 1-Click, Fast2SMS (India), and Twilio |
| **Local Environment** | XAMPP for Windows / Linux / macOS |

---

## 📂 Folder Structure Overview

```text
sri-yoga-vikas/
├── .htaccess                   # Apache URL rewrite and security directives
├── actions/                    # Form processing and AJAX controller scripts
│   ├── book-class.php          # Class booking submission handler
│   ├── check-booking-status.php# JSON endpoint for booking status lookup
│   ├── member-login.php        # Member password authentication
│   ├── member-logout.php       # Member session termination
│   ├── process-forgot-password.php # OTP password reset controller
│   ├── process-otp-login.php   # Mobile OTP login & registration handler
│   ├── process-upi-booking.php # UPI UTR submission handler
│   ├── register.php            # New member registration handler
│   ├── send-verification-otp.php # Security settings OTP dispatcher
│   ├── stream-booking-status.php # Server-Sent Events (SSE) status stream
│   ├── submit-enquiry.php      # Contact enquiry submission handler
│   ├── update-member-security.php # Password and 2FA toggles
│   └── verify-security-otp.php # Security settings OTP verification
├── admin/                      # Administrative control portal
│   ├── actions/                # Admin backend CRUD handlers
│   ├── api/                    # Admin AJAX polling endpoints
│   ├── includes/               # Admin header, footer, and auth guards
│   ├── analytics.php           # Visitor analytics and pageview stats
│   ├── bookings.php            # Class booking approval and management
│   ├── enquiries.php           # Contact form enquiry inbox
│   ├── events.php              # Event publishing management
│   ├── fees.php                # Payment tracking and fee ledger
│   ├── gallery.php             # Photo album management
│   ├── index.php               # Admin executive dashboard
│   ├── members.php             # Student and member roster
│   ├── programs.php            # Yoga program curriculum editor
│   ├── schedule.php            # Weekly timetable editor
│   ├── teachers.php            # Instructor profile management
│   └── testimonials.php        # Student reviews moderation
├── assets/                     # Static media and design assets
│   ├── css/                    # Modular stylesheets (admin, site, pay, motion)
│   ├── images/                 # Institute photography and brand graphics
│   ├── js/                     # Client-side scripts and motion controllers
│   └── uploads/                # User and admin uploaded media
├── config/                     # Application configuration
│   ├── database.php            # Database connection credentials and PDO factory
│   ├── mail.php                # SMTP email server configuration
│   └── sms.php                 # SMS/OTP gateway driver configuration
├── database/                   # Database schemas and baseline seeds
│   └── database.sql            # Complete database schema and initial data
├── docs/                       # Comprehensive technical and user documentation
├── includes/                   # Reusable templates, helpers, and services
│   ├── footer.php              # Global public website footer
│   ├── functions.php           # Core application utility functions
│   ├── header.php              # Global navigation, language bar, and head tags
│   ├── otp_service.php         # OTP generation, delivery, and verification service
│   └── smtp.php                # Pure-PHP socket SMTP transport implementation
├── storage/                    # Log files, previews, and runtime caches
│   └── logs/                   # Audit logs (otp.log, sms_gateway.log)
├── tests/                      # Automated health checks and package validators
└── [Public Pages]              # index.php, about.php, login.php, pay.php, etc.
```

---

## 💻 Local Development Setup (XAMPP)

### 1. Prerequisites
- [XAMPP](https://www.apachefriends.org/) with PHP 8.1 or higher and MySQL/MariaDB.
- Modern web browser (Chrome, Edge, Firefox, Safari).

### 2. Installation Steps
1. **Clone or Copy Repository**:
   Place the project directory directly into your XAMPP web root:
   ```text
   C:\xampp\htdocs\sri-yoga-vikas\
   ```
2. **Start Services**:
   Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. **Import Database**:
   - Open phpMyAdmin: `http://localhost/phpmyadmin/`
   - Create a new database named `sri_yoga_vikas` with collation `utf8mb4_unicode_ci`.
   - Click the **Import** tab, choose `database/database.sql` from the project root, and click **Import**.
4. **Configure Database Connection**:
   Check `config/database.php` and update if your MySQL credentials differ from standard XAMPP defaults:
   ```php
   define('APP_BASE_URL', '/sri-yoga-vikas');
   define('DB_HOST', '127.0.0.1');
   define('DB_PORT', '3306'); // or 3308 depending on your setup
   define('DB_NAME', 'sri_yoga_vikas');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
5. **Launch Application**:
   Navigate to the local URL in your browser:
   ```text
   http://localhost/sri-yoga-vikas/
   ```

---

## 🔐 Default Login Credentials

> [!WARNING]
> Change default administrative credentials immediately upon deploying to any staging or production server.

### Administrator Account
- **Portal URL**: `http://localhost/sri-yoga-vikas/admin-login.php`
- **Username**: `admin`
- **Password**: `admin123`
- **Role**: `super_admin`

### Member Portal (Demo User)
- **Portal URL**: `http://localhost/sri-yoga-vikas/login.php`
- **Mobile OTP Access**: Enter mobile number `9014063431` or any valid 10-digit number.
- **Local OTP Helper**: In local development, an auto-fill helper card appears on-screen showing the 6-digit code with a 1-click **Auto-Fill** button.

---

## 📚 Complete Documentation Index

Extensive technical guides and architectural specifications are located in the [`docs/`](docs/00-documentation-index.md) folder:

| Document | Description |
|---|---|
| [**00. Documentation Index**](docs/00-documentation-index.md) | Table of contents and documentation directory map |
| [**01. Project Overview**](docs/01-project-overview.md) | Objectives, audience, trust details, and system features |
| [**02. System Architecture**](docs/02-system-architecture.md) | Architectural tiers, runtime flow, and Mermaid diagram |
| [**03. Folder Structure**](docs/03-folder-structure.md) | Comprehensive file dictionary and purpose descriptions |
| [**04. Database Documentation**](docs/04-database-documentation.md) | Schema specification, entity relationships, and indexes |
| [**05. Authentication Flow**](docs/05-authentication-flow.md) | Login, registration, password recovery, and session guards |
| [**06. Membership Registration & OTP**](docs/06-membership-registration-and-otp.md) | OTP generation, rate limiting, and gateway integration |
| [**07. Pages and Features**](docs/07-pages-and-features.md) | Functional guide for every public route and page module |
| [**08. Admin Dashboard**](docs/08-admin-dashboard.md) | Administrative workflows, bookings, fees, and CMS control |
| [**09. API Endpoints**](docs/09-api-endpoints.md) | Internal JSON endpoints, SSE streams, and payloads |
| [**10. Configuration & Environment**](docs/10-configuration-and-environment.md) | Environment variables, database, SMTP, and SMS options |
| [**11. Installation & Deployment**](docs/11-installation-and-deployment.md) | Step-by-step production deployment to Apache/cPanel/VPS |
| [**12. Security Documentation**](docs/12-security-documentation.md) | OWASP defenses, rate limiting, CSRF, and data sanitization |
| [**13. Testing Guide**](docs/13-testing-guide.md) | Quality assurance test matrices and manual test procedures |
| [**14. Troubleshooting**](docs/14-troubleshooting.md) | Diagnostic solutions for common database, mail, and web issues |

---

## 📄 License & Credits

- **Organization**: Sri Yoga Vikas Trust (Yoga & Fitness Center), Rajam, Vizianagaram District, Andhra Pradesh, India.
- **Founder & Head Teacher**: K. Srinivasarao (M.Sc. Yoga & Consciousness).
- **Instructor**: K. Sowndarya (PG Diploma in Yoga).
- **Proprietary Notice**: Developed specifically for Sri Yoga Vikas Trust. All institutional imagery, logos, and trust branding are property of Sri Yoga Vikas Trust.
