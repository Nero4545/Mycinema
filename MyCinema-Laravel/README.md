# 🎬 MyCinema — Laravel edition

Cinema ticket booking site on **Laravel 12**. Work in progress — the project is built in 4 parts:

1. **Foundation** — Laravel skeleton, database (migrations, models, seeder), booking logic ← *this part*
2. Public site — movie list, movie page, seat selection, booking, e-mail ticket
3. Accounts — login, registration, "My Bookings", cancelling
4. Admin panel — statistics, schedule, movies, sessions, bookings

## Quick start

```bash
composer install
composer run setup      # .env, app key, SQLite db, storage link, migrations + demo data
php artisan serve
```

http://localhost:8000 currently returns the seeded movies as JSON.

```bash
php artisan test
```
