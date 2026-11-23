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

        // Same films as the original project; posters live in public/images/posters.
        $movies = collect([
            [1, 'Fast & Furious 10', 'Dom Toretto and his family face their most lethal opponent yet.', 'Action', 145, '2023-05-19', 'jpg'],
            [2, 'Barbie', 'Comedy about the life of Barbie in the real world.', 'Comedy', 114, '2023-07-21', 'jpg'],
            [3, 'Dune: Part Two', 'Epic sci-fi continuation of the Dune saga.', 'Sci-Fi', 166, '2024-03-01', 'jpg'],
            [4, 'Star Wars: Episode II - Attack of the Clones', 'A forbidden romance and a secret clone army.', 'Action, Sci-Fi', 142, '2002-05-16', 'jpg'],
            [5, 'Star Wars: Episode I - The Phantom Menace', 'Two Jedi escape a hostile blockade.', 'Sci-Fi', 136, '1999-05-19', 'jpg'],
            [6, 'Star Wars: Episode III - Revenge of the Sith', 'The Clone Wars near their end as a new threat emerges.', 'Action, Sci-Fi', 140, '2005-05-19', 'jpg'],
            [7, 'Star Wars: Episode V - The Empire Strikes Back', 'Luke trains with Yoda while the Empire hunts his friends.', 'Action, Sci-Fi', 124, '1980-05-21', 'webp'],
            [8, 'A House of Dynamite', 'A single missile launch starts a race to find out who is responsible.', 'Thriller', 112, '2025-10-24', 'jpg'],
            [9, 'Алиса в Стране чудес', '15-летняя Алиса попадает в Страну чудес, где солнце всегда в зените и нет времени.', 'Fantasy', 108, '2010-03-05', 'webp'],
            [10, 'Borat', 'Kazakh TV reporter Borat is sent to the United States to report on the greatest country in the world.', 'Comedy', 84, '2006-11-03', 'avif'],
            [11, 'The Hangover', 'Three buddies wake up after a bachelor party in Las Vegas with no memory of the night and the groom missing.', 'Comedy', 100, '2009-06-05', 'jpg'],
            [12, "You Don't Mess with the Zohan", 'An Israeli commando fakes his death to become a hair stylist in New York.', 'Comedy, Action', 113, '2008-06-06', 'webp'],
        ])->map(fn ($m) => Movie::create([
            'title' => $m[1],
            'description' => $m[2],
            'genre' => $m[3],
            'duration' => $m[4],
            'release_date' => $m[5],
            'poster' => "images/posters/{$m[0]}.{$m[6]}",
        ]));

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
