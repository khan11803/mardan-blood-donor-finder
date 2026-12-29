# Mardan Blood Donor Finder

A web application that solves a real local problem: when a patient in Mardan
urgently needs blood, families waste hours calling people one by one. This
system keeps one central donor list — search by blood group and area, see only
donors who are available and eligible, and contact them directly.

Built as a BS Computer Science semester project (Web Development) at
UET Mardan by Usman Akbar, Aamir Muhammad and Muhammad Jamal.

## Features

- **Donor search** by blood group and area, with red-cell compatibility
  matching (an A+ patient also sees A-, O+ and O- donors), sorting and
  pagination
- **Automatic eligibility filter** — unavailable donors, and donors who gave
  blood within the last 90 days, are hidden from search
- **Donor accounts** — registration, profile, availability toggle, donation
  history, matching open requests and notifications
- **Blood requests** — requesters (and guests) post urgent requests; matching
  eligible donors are listed and notified in-system
- **Blood camps** — upcoming camps with venue, area and directions, plus
  admin camp management
- **Donor verification** — new donors stay Pending until an admin approves
  them; only Verified donors appear in public search
- **Admin panel** — dashboard charts (donors by group/area, requests by
  status), donor CRUD, verification queue and request management
- **Registration protection** — live field validation, offline math captcha,
  duplicate phone/email checks, and selfie/ID-card image checks
  (browser canvas + server-side GD; final decision stays with the admin)

## Tech stack

PHP (MVC, PDO with prepared statements) · MySQL (7 tables) · HTML/CSS ·
vanilla JavaScript · XAMPP — no CDN, runs fully offline

## Run it locally (XAMPP)

1. Copy this folder into `C:\xampp\htdocs\blooddonor`
2. Start Apache and MySQL in XAMPP
3. In phpMyAdmin, create a database named `blood_donor` and import
   `database.sql`
4. Open `http://localhost/blooddonor`

Database settings live in `config/database.php` (XAMPP defaults: user `root`,
no password; override with `DB_DSN` / `DB_USER` / `DB_PASS` environment
variables).

> Seed data uses clearly fake demo phone numbers (`0300-000000x`), and the
> seeded user accounts ship without usable passwords. To enable an admin
> login, generate a bcrypt hash and update the admin row:
>
> ```bash
> php -r "echo password_hash('your-password', PASSWORD_BCRYPT);"
> ```
> ```sql
> UPDATE users SET password = '<hash>' WHERE role = 'admin';
> ```

## Project structure

```
index.php            Front controller / router
config/database.php  PDO connection + blood-group compatibility map
app/Controllers/     Request handling
app/Models/          Donor, User, BloodRequest and supporting models
app/Views/           Pages (search, register, requests, camps, admin…)
assets/css, assets/js  Styling and live validation
database.sql         Schema + demo seed data
```
