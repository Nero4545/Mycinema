<?php

namespace Database\Seeders;

use App\Models\Hall;
use App\Models\Movie;
use App\Models\Screening;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => env('ADMIN_EMAIL', 'admin@mycinema.test'),
            'password' => env('ADMIN_PASSWORD', 'password'),
            'role' => 'admin',
        ]);

        $demo = User::create([
            'name' => 'Demo User',
            'email' => 'user@mycinema.test',
            'password' => 'password',
        ]);

        $halls = collect([
            ['name' => 'Hall 1', 'total_rows' => 8, 'seats_per_row' => 12],
            ['name' => 'Hall 2', 'total_rows' => 10, 'seats_per_row' => 15],
        ])->map(fn ($h) => Hall::create($h));

        // New films (plus one classic). Posters live in public/images/posters/<slug>.jpg;
        // if a poster file is missing, the placeholder image is shown instead.
        $movies = collect([
            ['avengers-doomsday', 'Avengers: Doomsday', 'The Avengers reunite to stop Doctor Doom before he tears the multiverse apart.', 'Action, Sci-Fi', 149, '2026-12-18'],
            ['dune-part-three', 'Dune: Part Three', 'Years after taking the throne, Emperor Paul Atreides has to live with the holy war he started.', 'Sci-Fi', 151, '2026-12-18'],
            ['spider-man-brand-new-day', 'Spider-Man: Brand New Day', 'Peter Parker keeps protecting a New York that no longer remembers who he is.', 'Action', 144, '2026-07-31'],
            ['the-odyssey', 'The Odyssey', 'After the Trojan War, Odysseus spends years fighting monsters and gods on his way home.', 'Adventure, Fantasy', 172, '2026-07-17'],
            ['hunger-games-sunrise-on-the-reaping', 'The Hunger Games: Sunrise on the Reaping', 'Twenty-four years before Katniss, young Haymitch Abernathy is sent into the 50th Hunger Games.', 'Action, Sci-Fi', 158, '2026-11-20'],
            ['backrooms', 'Backrooms', 'A therapist walks into an endless maze of empty rooms to find her missing patient.', 'Horror, Sci-Fi', 110, '2026-05-29'],
            ['street-fighter', 'Street Fighter', 'In 1993, the world\'s best fighters are pulled into a tournament with a dangerous secret behind it.', 'Action', 119, '2026-10-16'],
            ['scary-movie', 'Scary Movie', 'The old gang is hunted by a masked killer again, and no horror movie is safe from parody.', 'Comedy, Horror', 96, '2026-06-05'],
            ['the-holy-mountain', 'The Holy Mountain', 'A thief follows a mysterious alchemist and seven powerful strangers on a journey to a sacred mountain in search of immortality.', 'Fantasy, Drama', 114, '1973-11-29'],
            ['resident-evil', 'Resident Evil', 'An ordinary delivery run turns into one long night of survival in Raccoon City.', 'Horror', 95, '2026-09-18'],
        ])->map(function ($m) {
            $poster = "images/posters/{$m[0]}.jpg";

            return Movie::create([
                'title' => $m[1],
                'description' => $m[2],
                'genre' => $m[3],
                'duration' => $m[4],
                'release_date' => $m[5],
                'poster' => file_exists(public_path($poster)) ? $poster : null,
            ]);
        });

        // Screenings for the next 7 days, 4 time slots per hall per day.
        $slots = ['12:00', '15:30', '18:45', '21:30'];
        $prices = ['12:00' => 7.50, '15:30' => 8.50, '18:45' => 10.00, '21:30' => 9.50];
        $i = 0;

        for ($day = 0; $day < 7; $day++) {
            foreach ($halls as $hall) {
                foreach ($slots as $slot) {
                    Screening::create([
                        'movie_id' => $movies[$i++ % $movies->count()]->id,
                        'hall_id' => $hall->id,
                        'starts_at' => today()->addDays($day)->setTimeFromTimeString($slot),
                        'price' => $prices[$slot],
                    ]);
                }
            }
        }

        // A couple of demo bookings so the statistics page isn't empty.
        $service = app(BookingService::class);
        Screening::upcoming()->orderBy('starts_at')->take(3)->get()->each(function (Screening $s) use ($service, $demo) {
            $seatIds = $s->seats()->where('row_number', 4)->limit(2)->pluck('id')->all();
            $service->book($s, $seatIds, $demo->name, $demo->email, $demo);
        });
    }
}
