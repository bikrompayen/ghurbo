# Ghurbo — Tourism Management System (v2)

A full PHP + MySQL tourism booking platform with a public site **and** an admin panel: browse destinations, sign up, log in, book a trip (goes to "pending"), and get a ticket-style confirmation once an admin approves it — with a printable receipt.

## File structure

```
GHURBO(TURISM)/
├── config/
│   └── db.php               # PDO connection + require_login() / require_admin() / h()
├── admin/
│   ├── _sidebar.php         # shared admin sidebar (included, not a page)
│   ├── login.php            # admin login (separate from user login)
│   ├── resetpassword.php    # one-time admin password reset (self-deletes)
│   ├── logout.php
│   ├── dashboard.php        # stats: users, bookings, pending, revenue
│   ├── destinations.php     # list + delete destinations
│   ├── destination_form.php # add / edit a destination
│   ├── bookings.php         # approve / reject / delete bookings
│   ├── payments.php         # view payment records
│   └── users.php             # view / delete registered users
├── schema.sql                # tables: users, admins, destinations, bookings, payments, contact_messages
├── index.php                  # homepage: hero + searchable destination grid
├── about.php                  # about page
├── contact.php                # contact form (saves to DB) + map embed
├── signup.php                 # registration (password_hash, validation)
├── login.php                   # user login (password_verify, sessions)
├── logout.php
├── dashboard.php              # logged-in user's stats + bookings list
├── destination.php            # single destination detail page
├── booking.php                 # booking form (date, guests, live total)
├── confirmation.php           # ticket-stub confirmation for a booking
├── receipt.php                 # printable receipt (browser "Print → Save as PDF")
├── style.css                    # shared design system (also styles the admin panel)
├── script.js                     # nav toggle, form checks, live price calc
├── hero.jpg                      # placeholder hero image (swap for a real photo)
└── uploads/                      # destination images uploaded from the admin panel
```

## Setup

1. **Create the database.** If you already have an older `ghurbo_db`, this script safely drops and recreates all tables:
   ```bash
   mysql -u root -p < schema.sql
   ```
   Or via phpMyAdmin: create `ghurbo_db`, select it, go to **Import**, choose `schema.sql`, click **Go**.

   This creates `users`, `admins`, `destinations`, `bookings`, `payments`, `contact_messages`, plus 6 sample trips and one default admin account.

2. **Set your credentials** in `config/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'ghurbo_db');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

3. **Run it.** With XAMPP, drop the whole folder into `htdocs` and visit:
   ```
   http://localhost/ghurbo/index.php
   ```
   (Use whatever folder name you saved it under.) Or with PHP's built-in server from inside the project folder:
   ```bash
   php -S localhost:8000
   ```

## Logging in

**User account:** sign up at `/signup.php` with any email.

**Admin panel:** go to `/admin/login.php` and use the seeded account:
```
Email:    admin@ghurbo.com
Password: Ghurbo@2026

```
Change this password (or add your own admin row) before putting the site anywhere public.

## How it fits together

- **Auth**: `signup.php` / `login.php` hash and verify passwords with `password_hash()` / `password_verify()`, storing `$_SESSION['user_id']`. The admin panel is a completely separate session key (`$_SESSION['admin_id']`) checked by `require_admin()`, so a user login can never access `/admin/`.
- **Booking workflow**: `destination.php` → `booking.php?id=X` inserts a `bookings` row with status **pending** and a matching `payments` row (status **pending**, method "Cash on Arrival") → `confirmation.php` shows "Booking received." An admin then approves or rejects it from `admin/bookings.php`; approving flips the booking to **confirmed** and the payment to **paid**. Once confirmed, the user can view/print a receipt from `receipt.php`.
- **Admin panel** (`/admin/`): dashboard stats, full CRUD on destinations, booking approval queue, payment ledger, and user management — all behind `require_admin()`.
- **Destination images**: the add/edit form accepts a JPG, PNG, GIF, or WEBP upload (max 5 MB), stores it in `uploads/`, and keeps the existing image when no new file is chosen. Make sure `uploads/` is writable by the PHP server.
- **Security**: every query uses PDO prepared statements, all output goes through the `h()` escaping helper, and admin/user sessions are kept separate.
- **Design system**: `style.css` defines the palette/type and the "passport stamp" / "ticket stub" motifs, plus a matching admin theme (sidebar, data tables, status badges).

## Notes / what's simplified

- **Receipts** are generated as a printable HTML page (`receipt.php`) — click "Print / Save as PDF" and use the browser's built-in Save-as-PDF, rather than a server-side PDF library. This avoids requiring Composer/PDF packages on a beginner XAMPP setup.
- **Payments** are recorded and tracked (method, status, amount) but there's no live payment gateway wired in — bookings default to "Cash on Arrival," matching how many local tour operators actually work. Swapping in a real gateway (SSLCommerz, bKash, Stripe) would plug into the same `payments` table.
- **Contact form** and **map** are functional (messages save to `contact_messages`; map uses a keyless Google Maps embed) but there's no admin inbox page yet for messages — easy to add as `admin/messages.php` following the same pattern as `admin/users.php`.
- Replace `hero.jpg` with a real photo for production.
- Prices are stored/displayed in ৳ (BDT); search-and-replace `৳` across the PHP files if you need another currency.
