# MyCinema — funktsionaalsuste dokumentatsioon

MyCinema on kino piletite broneerimise veebirakendus, mis on ümber kirjutatud lihtsast PHP-projektist Laravel 12 raamistikku.
Selles dokumendis on kirjeldatud iga funktsionaalsus eraldi: mida see teeb ja millised kasutajaliidese (frontend), serveripoolse (backend) ja andmebaasi osad selles osalevad.

**Tehnoloogiad**

| Kiht | Tehnoloogia |
|---|---|
| Frontend | Blade-mallid, CSS (`public/css`), JavaScript (kohtade valik) |
| Backend | PHP 8.2+, Laravel 12 (kontrollerid, Form Request valideerimine, teenusklass, Gate, middleware, Mailable) |
| Andmebaas | SQLite (vaikimisi) või MySQL, Laravel migratsioonid ja Eloquent mudelid |
| Testid | PHPUnit (`tests/Feature`, `tests/Unit`) |

Käivitamise juhend on failis [`README.md`](../README.md).

---

## Andmebaasi struktuur

Migratsioonid: `database/migrations/0001_01_01_000000_create_users_table.php` ja `database/migrations/2026_01_01_000001_create_cinema_tables.php`.

| Tabel | Sisu | Olulised väljad |
|---|---|---|
| `users` | kasutajad | `name`, `email` (unikaalne), `password` (räsi), `role` (`user` / `admin`) |
| `halls` | kinosaalid | `name`, `total_rows`, `seats_per_row` |
| `movies` | filmid | `title`, `description`, `genre`, `duration`, `release_date`, `poster` |
| `screenings` | seansid | `movie_id`, `hall_id`, `starts_at`, `price` |
| `seats` | iga seansi kohad | `screening_id`, `row_number`, `seat_number`, `type` (`standard` / `premium`), `status` (`available` / `booked`), `booking_id` |
| `bookings` | broneeringud | `user_id` (külalisel tühi), `screening_id`, `name`, `email`, `seat_list` (JSON), `total_price`, `status` (`confirmed` / `cancelled`) |

Seosed: film → seansid; saal → seansid; seanss → kohad ja broneeringud; broneering → kohad; kasutaja → broneeringud.
Tabelis `seats` on unikaalne võti (`screening_id`, `row_number`, `seat_number`), nii et sama kohta ei saa ühes seansis kaks korda olla.

Testandmed lisab `database/seeders/DatabaseSeeder.php` (admin `admin@mycinema.test`, tavakasutaja `user@mycinema.test`, parool `password`, saalid, filmid, seansid ja näidisbroneeringud).

---

## 1. Filmide nimekiri ja otsing

**Mida teeb:** avalehel kuvatakse kõik filmid, eraldi plokis tänased filmid ning žanrid. Filme saab otsida pealkirja järgi.

| Kiht | Osad |
|---|---|
| Frontend | `resources/views/movies/index.blade.php`, `layouts/app.blade.php`, `partials/nav.blade.php`, `public/css/index.css` |
| Backend | `MovieController@index`; mudeli `Movie` otsingu scope `search()` ja `Screening::upcoming()` |
| Andmebaas | `movies`, `screenings` (tulevaste seansside arv loetakse päringuga `withCount`) |
| Marsruut | `GET /` (`home`), otsing `GET /?search=...` |

**Kuidas kontrollida:** ava avaleht, sisesta otsingusse filmi nimi. Test: `tests/Feature/PublicPagesTest.php`.

---

## 2. Filmi leht ja seansid

**Mida teeb:** näitab filmi kirjeldust, žanrit, kestust, plakatit ja kõiki tulevasi seansse koos saali ja hinnaga.

| Kiht | Osad |
|---|---|
| Frontend | `resources/views/movies/show.blade.php`, `public/css/movie.css` |
| Backend | `MovieController@show`, `Movie::upcomingScreenings()` |
| Andmebaas | `movies`, `screenings`, `halls` |
| Marsruut | `GET /movies/{movie}` (`movies.show`) |

**Kuidas kontrollida:** vajuta avalehel filmi kaardile. Test: `tests/Feature/PublicPagesTest.php`.

---

## 3. Kohtade valik ja broneerimine

**Mida teeb:** kasutaja näeb saali skeemi, valib vabad kohad (kuni 10 korraga) ja broneerib need. Esimesed 2 rida on premium-kohad, mis maksavad 20% rohkem. Broneerida saab:
- sisselogitud kasutajana;
- külalisena (nimi + e-post);
- külalisena koos uue konto loomisega (nimi + e-post + parool).

Kui kaks inimest valivad sama koha samal hetkel, õnnestub broneering ainult ühel: teine saab veateate ja peab uuesti valima.

| Kiht | Osad |
|---|---|
| Frontend | `resources/views/bookings/create.blade.php` (saali skeem, JavaScript kohtade valimiseks ja hinna arvutamiseks), `public/css/booking.css` |
| Backend | `BookingController@create` ja `@store`; valideerimine `StoreBookingRequest`; äriloogika `App\Services\BookingService::book()` |
| Andmebaas | `seats` (staatus muutub `available` → `booked`), `bookings` (uus rida, kohtade koopia väljal `seat_list`), vajadusel `users` (uus konto) |
| Marsruudid | `GET /screenings/{screening}/book`, `POST /screenings/{screening}/book` (piirang 20 päringut minutis) |

**Kuidas see töötab:** `BookingService` teeb kõik ühe andmebaasi tehingu (transaction) sees. Kohad lukustatakse (`lockForUpdate`) ja muudetakse broneerituks tingimusega `WHERE status = 'available'`. Kui uuendatud ridu on vähem kui valitud kohti, siis keegi jõudis ette ja kogu tehing tühistatakse. Hind arvutatakse serveris (`Screening::priceFor()`), mitte brauseris.

**Kuidas kontrollida:** vali filmi lehel seanss, märgi kohad, täida vorm ja kinnita. Testid: `tests/Feature/BookingTest.php`, `tests/Unit/ScreeningPriceTest.php`.

---

## 4. Broneeringu kinnitus ja pilet e-postiga

**Mida teeb:** pärast broneerimist näeb kasutaja kinnituslehte ja saab e-kirja piletiga (film, aeg, saal, kohad, summa ja QR-kood).
Kinnitusleht on kaitstud allkirjastatud lingiga, seega ei saa võõrast broneeringut vaadata lihtsalt ID-d muutes.

| Kiht | Osad |
|---|---|
| Frontend | `resources/views/bookings/confirmed.blade.php`, e-kirja mallid `emails/ticket.blade.php` ja `emails/ticket-text.blade.php` |
| Backend | `BookingController@confirmed`, `App\Mail\TicketMail`, middleware `signed`, `URL::signedRoute()` |
| Andmebaas | `bookings` (loetakse broneeringu andmed ja `seat_list`), `screenings`, `movies`, `halls` |
| Marsruut | `GET /bookings/{booking}/confirmed` (ainult allkirjastatud lingiga) |

E-kiri saadetakse Laraveli Mail-süsteemiga; arenduses kirjutatakse see logisse, päris saatmiseks saab seadistada Brevo SMTP (vt `README.md`).

**Kuidas kontrollida:** tee broneering ja vaata kinnituslehte ning `storage/logs/laravel.log` faili. Test: `tests/Feature/BookingTest.php`.

---

## 5. Registreerimine, sisselogimine ja väljalogimine

**Mida teeb:** kasutaja saab luua konto, sisse logida ja välja logida. Parool salvestatakse räsina. Sisselogimiskatseid on piiratud (10 minutis).

| Kiht | Osad |
|---|---|
| Frontend | `resources/views/auth/login.blade.php`, `auth/register.blade.php`, navigatsioon `partials/nav.blade.php` |
| Backend | `Auth\LoginController` (`show`, `login`, `logout`), `Auth\RegisterController` (`show`, `store`), middleware `guest` ja `auth` |
| Andmebaas | `users`, `sessions` |
| Marsruudid | `GET/POST /login`, `GET/POST /register`, `POST /logout` |

**Kuidas kontrollida:** registreeri uus kasutaja, logi välja ja uuesti sisse. Test: `tests/Feature/AuthTest.php`.

---

## 6. Minu broneeringud ja tühistamine

**Mida teeb:** sisselogitud kasutaja näeb oma broneeringuid ja statistikat (aktiivsed broneeringud, piletite arv, kulutatud summa, tulevased seansid). Tulevase seansi broneeringu saab tühistada; siis vabanevad kohad teistele.
Tühistada saab ainult enda, veel tühistamata ja veel algamata seansi broneeringut (Gate `cancel-booking`).

| Kiht | Osad |
|---|---|
| Frontend | `resources/views/bookings/mine.blade.php` |
| Backend | `MyBookingsController@index` ja `@cancel`, `BookingService::cancel()`, Gate `AppServiceProvider`-is |
| Andmebaas | `bookings` (staatus → `cancelled`), `seats` (staatus → `available`, `booking_id` → `NULL`) |
| Marsruudid | `GET /my-bookings`, `PATCH /my-bookings/{booking}/cancel` |

**Kuidas kontrollida:** logi sisse kasutajaga `user@mycinema.test`, ava „My Bookings“ ja tühista broneering. Test: `tests/Feature/MyBookingsTest.php`.

---

## 7. Administraatori töölaud ja kava

**Mida teeb:** administraator näeb kogutulu, broneeringute, filmide, kasutajate ja tulevaste seansside arvu, filmide edetabelit ning viimaste päevade tulu. Kava lehel on päeva seansid koos täituvusega.
Admin-osa on kaitstud middleware'iga `admin`: tavakasutaja saab vastuseks 403.

| Kiht | Osad |
|---|---|
| Frontend | `resources/views/admin/layout.blade.php`, `admin/dashboard.blade.php`, `admin/schedule.blade.php` |
| Backend | `Admin\DashboardController@index` ja `@schedule`, `App\Http\Middleware\EnsureUserIsAdmin` |
| Andmebaas | koondpäringud (`SUM`, `COUNT`, `GROUP BY`) tabelitest `bookings`, `movies`, `users`, `screenings`, `seats` |
| Marsruudid | `GET /admin`, `GET /admin/schedule` |

**Kuidas kontrollida:** logi sisse kasutajaga `admin@mycinema.test` ja ava `/admin`. Test: `tests/Feature/AdminTest.php`.

---

## 8. Filmide haldus (admin)

**Mida teeb:** administraator saab filme lisada, muuta ja kustutada ning üles laadida plakati (jpg, png, webp, avif, kuni 4 MB). Filmi kustutamisel kustutatakse ka plakat.

| Kiht | Osad |
|---|---|
| Frontend | `resources/views/admin/movies/index.blade.php` (nimekiri + vorm) |
| Backend | `Admin\MovieController` (`index`, `store`, `edit`, `update`, `destroy`), valideerimine `MovieRequest` |
| Andmebaas | `movies` (seotud seansid kustuvad kaskaadiga) |
| Marsruudid | `GET/POST /admin/movies`, `GET /admin/movies/{movie}/edit`, `PUT/PATCH/DELETE /admin/movies/{movie}` |

**Kuidas kontrollida:** lisa admin-paneelis uus film koos plakatiga ja vaata, et see ilmub avalehele. Test: `tests/Feature/AdminTest.php`.

---

## 9. Seansside haldus (admin)

**Mida teeb:** administraator saab seansse lisada, muuta ja kustutada. Uue seansi loomisel genereeritakse saali mõõtude järgi automaatselt kõik kohad (`Screening::generateSeats()`). Kui seansil on juba broneeritud kohti, ei saa seda teise saali tõsta.

| Kiht | Osad |
|---|---|
| Frontend | `resources/views/admin/screenings/index.blade.php` |
| Backend | `Admin\ScreeningController` (`index`, `store`, `edit`, `update`, `destroy`), valideerimine `ScreeningRequest` |
| Andmebaas | `screenings`, `seats` (luuakse automaatselt), `halls`, `movies` |
| Marsruudid | `GET/POST /admin/screenings`, `GET /admin/screenings/{screening}/edit`, `PUT/PATCH/DELETE /admin/screenings/{screening}` |

**Kuidas kontrollida:** lisa uus seanss ja ava selle broneerimisleht: saali skeem peab olema olemas. Test: `tests/Feature/AdminTest.php`.

---

## 10. Broneeringute haldus (admin)

**Mida teeb:** administraator näeb kõiki broneeringuid ja saab broneeringu tühistada; kohad vabanevad.

| Kiht | Osad |
|---|---|
| Frontend | `resources/views/admin/bookings/index.blade.php` |
| Backend | `Admin\BookingController@index` ja `@destroy`, `BookingService::cancel()` |
| Andmebaas | `bookings`, `seats` |
| Marsruudid | `GET /admin/bookings`, `DELETE /admin/bookings/{booking}` |

**Kuidas kontrollida:** tühista admin-paneelis broneering ja vaata, et koht on broneerimislehel jälle vaba. Test: `tests/Feature/AdminTest.php`.

---

## Testid

Kõik testid käivitatakse käsuga:

```bash
php artisan test
```

| Testifail | Mida kontrollib |
|---|---|
| `tests/Feature/FoundationTest.php` | testandmed, kohtade genereerimine, `BookingService` broneerimine ja tühistamine |
| `tests/Feature/PublicPagesTest.php` | avaleht, otsing, filmi leht |
| `tests/Feature/BookingTest.php` | broneerimine, topeltbroneeringu vältimine, kinnitusleht, e-kiri |
| `tests/Feature/AuthTest.php` | registreerimine, sisse- ja väljalogimine |
| `tests/Feature/MyBookingsTest.php` | oma broneeringud ja tühistamine |
| `tests/Feature/AdminTest.php` | admin-õigused, filmide, seansside ja broneeringute haldus |
| `tests/Unit/ScreeningPriceTest.php` | premium-koha hinna arvutus |
