<div align="center">

# ✦ HireSwipe
### Efficient recruitment processes

A modern, swipe-inspired recruitment platform connecting ambitious people with the teams they belong on.

**PHP 8 · MySQL · HTML · CSS · JavaScript · Responsive UI**

</div>

---

## ✨ About the project

HireSwipe makes early-stage hiring feel less like paperwork and more like discovering the right fit. Job seekers explore opportunities one card at a time. Employers discover candidates, manage vacancies and invite people to interview. When both sides show interest—or a candidate accepts an invitation—HireSwipe creates an interview record with an external meeting link.

The application is built for the Phase 1 client brief and supports two workspaces under one account: **Job Seeker** and **Employer**.

## 🎯 What you can do

### Account & access
- Create an account using your own email, phone number and password.
- Sign in and sign out using a shared authentication flow.
- Passwords are stored as secure PHP password hashes, never plain text.
- CSRF protection, session ID regeneration and server-side validation.
- One account can hold both an employer and a job-seeker profile.
- Switch workspaces without signing out; create the second profile when prompted.

### Job seeker workspace
- Complete a guided profile with personal details, location, qualification, experience, salary expectations and work preferences.
- Select industries and add up to five tickets/certificates.
- Upload a profile picture and PDF CV.
- Discover jobs and choose **Interested** or **Not interested**.
- Rejected jobs stay out of the discovery feed.
- Search and apply to more jobs.
- Review invitations and accept or decline them.
- View interviews and open the meeting link.

### Employer workspace
- Set up a company profile, location, industry, position and company logo.
- Create, edit and soft-delete job posts.
- Discover candidates and accept or reject them.
- Search people and jobs by keyword.
- Invite candidates to a selected job.
- Review applicants and manage invitation outcomes.
- View interviews and open the meeting link.

### Shared features
- In-app notifications and notification preferences.
- Profile editing, including picture/logo and CV replacement.
- Trial and plan selection screen (no payment processing in Phase 1).
- Responsive navigation for desktop and mobile.
- Location picker using Leaflet and OpenStreetMap.
- Interview links generated for accepted invitations and mutual interest.

## 🧰 Technology

| Layer | Technology |
|---|---|
| Backend | Core PHP 8 (procedural) |
| Database | MySQL / MariaDB with PDO |
| Frontend | HTML5, CSS3, JavaScript |
| Map | Leaflet + OpenStreetMap |
| Interview room | External Jitsi meeting URL |
| Local server | XAMPP / Apache |

## 🚀 Run locally with XAMPP

### 1. Requirements
- PHP 8.1 or newer recommended
- MySQL 8 or MariaDB 10.5+
- PHP extensions: `pdo_mysql`, `fileinfo`, `session`
- Apache and MySQL enabled in XAMPP

### 2. Place the project

1. Download or clone this repository.
2. Extract/copy the `HireSwipe` folder into `C:\xampp\htdocs\`.
3. Confirm the entry file is `C:\xampp\htdocs\HireSwipe\index.php`.

### 3. Create the database

1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/phpmyadmin`.
3. Select **Import** and import `database/hireswipe.sql`.
4. The SQL script creates the `hireswipe` database, tables, indexes and industry reference data.

> **No demo accounts are included.** The database intentionally contains no pre-created users, passwords, candidate profiles or job posts. Register your own account in the application.

### 4. Configure database access

Copy `app/config.php` to `app/config.local.php` and edit the local copy:

```php
<?php
return [
    'db_host' => '127.0.0.1',
    'db_name' => 'hireswipe',
    'db_user' => 'root',
    'db_pass' => '', // Set the password configured in your MySQL server.
    'base_url' => '', // Leave blank for automatic folder detection.
    'debug' => false,
];
```

Do not commit `app/config.local.php`. It is excluded by `.gitignore` and blocked from direct web access.

### 5. Upload permissions

The web server must be able to write inside `uploads/`. The project creates its `cvs`, `logos` and `profiles` folders when needed. On Windows/XAMPP, normal folder permissions usually work. On Linux/macOS, grant write access to the Apache/PHP user for `uploads/` only.

### 6. Open HireSwipe

Visit:

```text
http://localhost/HireSwipe/
```

Choose **Create an account**, register with your own details, select a role and finish the profile setup.

## 🧭 URL and path handling

All application links and redirects are generated through one URL helper. With `base_url` left blank, HireSwipe detects the folder from `SCRIPT_NAME`, so the same code supports installations such as:

- `http://localhost/HireSwipe/`
- `http://localhost/projects/HireSwipe/`
- `http://localhost/` (when installed at the document root)

If the app is behind a reverse proxy or mounted under a custom URL prefix, set `base_url` in `app/config.local.php` to that prefix (for example `/HireSwipe`). Avoid hardcoding `/index.php` at the domain root in application links.

## 🗂️ Project structure

```text
HireSwipe/
├── app/
│   ├── bootstrap.php       # Database, sessions, URL, CSRF and helper functions
│   └── config.php          # Safe configuration template
├── assets/
│   ├── app.js              # Frontend interactions and map setup
│   └── style.css           # Responsive visual system
├── database/
│   └── hireswipe.sql       # Schema, indexes and industry reference data
├── docs/
│   └── USER_GUIDE.md       # Main user journeys
├── uploads/                # Private runtime upload storage (not source files)
├── index.php               # Application routes, actions and screens
├── .gitignore
├── .htaccess
└── README.md
```

## 🔐 Security and data notes

- PDO prepared statements are used for database operations.
- Passwords use `password_hash()` and `password_verify()`.
- POST actions require a CSRF token.
- User-provided output is escaped before rendering.
- Uploads are MIME-checked and size-limited (images: 1 MB; CV: 5 MB).
- Upload filenames are randomized; executable PHP is denied inside uploads.
- Job deletion is a soft delete so existing application/interview history can remain.
- Keep `config.local.php` and uploaded personal documents out of GitHub.
- Use HTTPS and a strong database password before any public deployment.

## 📌 Phase 1 scope and assumptions

Included: registration, sign-in/out, role selection and switching, guided profiles, job CRUD, job/candidate discovery, accept/reject, applications, invitations, interviews, notifications, profile editing, uploads and plan selection.

Not included (per the brief): online payments, invoicing, built-in video calling, chat, Facebook login, non-English localization, native mobile apps, admin panel or analytics dashboard. OTP/SMS and Google sign-in are not represented as real services in this build. Plan selection records the selected plan only; it does not charge money. Plan prices and salary currency were not specified, so none are invented.

The client brief requests sample users for demonstration, but this repository follows the project owner's explicit instruction to ship **no demo accounts**. Use two self-registered accounts to demonstrate employer-to-seeker workflows.

## 🧪 Verification status

Checks performed for this package:
- PHP syntax lint across all PHP files.
- Static review of the shared URL helper and application links.
- Static review of POST action names against their handlers.
- SQL review for schema and reference data; no demo user inserts are present.
- ZIP integrity check after packaging.

**Not verified in this build environment:** live MySQL signup/sign-in/sign-out, browser sessions, uploads, map tiles, and complete employer/seeker journeys. This environment does not have the PHP `pdo_mysql` extension or a running MySQL server. These checks must be completed in XAMPP using the acceptance steps below; this README does not claim they have passed.

## ✅ Local acceptance checklist

1. Register a new user; try invalid email, short password, mismatched password and duplicate email.
2. Sign out, sign in with the new credentials, then sign out again.
3. Complete an employer profile with a logo and create, edit and soft-delete jobs.
4. Register a second account as a job seeker; verify experience greater than or equal to age is rejected; upload a picture and PDF CV.
5. Reject one job and confirm it does not return. Apply to another and confirm it appears under the employer's Applied list.
6. Invite the seeker from the employer workspace; accept and decline invitations from the seeker workspace and confirm the employer sees the result.
7. Test mutual interest and verify the interview appears for both accounts with a meeting link.
8. Create the second role under one account and switch roles without signing out.
9. Change notification preferences and verify they persist after sign-out/sign-in.
10. Test at mobile width and desktop width; try invalid file types and oversized uploads.

## 🤝 GitHub workflow

```bash
git init
git add .
git commit -m "Build HireSwipe Phase 1 recruitment platform"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/HireSwipe.git
git push -u origin main
```

Before pushing, verify that `app/config.local.php` and real uploaded CVs/profile images are not staged.

---

<div align="center">

Made for better matches, clearer hiring and more meaningful work. ✦

</div>
