# 🎬 MyCinema — Laravel edition

Cinema ticket booking site rebuilt on **Laravel 12** (the original was plain PHP + PDO).
Same look and features: movie list with search and genre filter, sessions per movie,
interactive seat map with premium rows, guest or account booking, e-mail ticket with QR
code, "My Bookings", and an admin panel (statistics, weekly schedule, movies, sessions,
bookings).

## Requirements

- PHP 8.2+ with `pdo_sqlite` (or `pdo_mysql`), `mbstring`, `openssl`, `fileinfo`
- Composer 2

Laragon / XAMPP already have everything.

## Quick start

```bash
composer install
composer run setup      # .env, app key, SQLite db, storage link, migrations + demo data
php artisan serve
```

Open http://localhost:8000

| Account | E-mail | Password |
|---|---|---|
| Admin | `admin@mycinema.test` | `password` |
| User  | `user@mycinema.test`  | `password` |

### Using MySQL instead of SQLite

In `.env` set `DB_CONNECTION=mysql` and fill in `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`,
`DB_PASSWORD`, create the empty database, then run `php artisan migrate:fresh --seed`.

### Sending real e-mails (Brevo)

By default tickets are written to `storage/logs/laravel.log`. To send them, put your Brevo
SMTP credentials in `.env` (see the comments in `.env.example`) and set `MAIL_MAILER=smtp`.

## Tests

```bash
php artisan test
```

30 PHPUnit tests: pages, search, booking (price calculation, double-booking protection,
max 10 seats, guest registration inside the booking), cancelling, auth, admin access
and CRUD.

## What changed compared to the plain-PHP version

| Plain PHP | Laravel |
|---|---|
| `public/*.php` pages with SQL inside | Controllers in `app/Http/Controllers`, routes in `routes/web.php` |
| `includes/functions.php` + `$pdo` | Eloquent models in `app/Models` (`Movie`, `Hall`, `Screening`, `Seat`, `Booking`, `User`) |
| `cinema_db.sql` dump | Migrations in `database/migrations` + seeder `database/seeders/DatabaseSeeder.php` |
| HTML mixed with PHP | Blade templates in `resources/views` with a shared layout |
| `$_SESSION['user']`, manual password checks | Laravel Auth (`auth` / `guest` middleware), `admin` middleware |
| Hand-written CSRF token | `@csrf` on every form, checked automatically |
| `if (!$name) die(...)` | Form Request validation with error messages next to the form |
| cURL call to Brevo API | `TicketMail` Mailable + any mail driver (log, SMTP, …) |
| Posters as BLOBs in the database | Files in `public/images/posters` and `storage/app/public/posters` |
| `tests/run_tests.php` | PHPUnit feature + unit tests in `tests/` |
| DB password in `includes/db.php` | Everything secret lives in `.env` (git-ignored) |

Other notes:

- Cinema "sessions" are called **screenings** in the code, because Laravel already uses
  a `sessions` table for login sessions. In the UI they are still called sessions.
- One booking = one order with several seats (the original stored one row per seat).
  The seat list is saved on the booking, so cancelled bookings keep their history.
- Seats are reserved with a conditional `UPDATE … WHERE status = 'available'` inside a
  transaction, so two people can never buy the same seat.
- Customers can cancel their own upcoming bookings; admins can cancel any booking.
- The booking confirmation page uses a **signed URL**, so guests can open it but nobody
  can view someone else's booking by changing the ID.

## Project structure

```
app/
  Http/Controllers/        MovieController, BookingController, MyBookingsController
  Http/Controllers/Admin/  DashboardController, MovieController, ScreeningController, BookingController
  Http/Controllers/Auth/   LoginController, RegisterController
  Http/Middleware/         EnsureUserIsAdmin
  Http/Requests/           StoreBookingRequest, MovieRequest, ScreeningRequest
  Mail/TicketMail.php
  Models/
  Services/BookingService.php   booking + cancelling logic
database/migrations, seeders, factories
public/css, public/images/posters
resources/views/           layouts, movies, bookings, auth, admin, emails
routes/web.php
tests/Feature, tests/Unit
```
