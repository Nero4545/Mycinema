<?php

namespace Database\Factories;

use App\Models\Hall;
use App\Models\Movie;
use App\Models\Screening;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Screening> */
class ScreeningFactory extends Factory
{
    public function definition(): array
    {
        return [
            'movie_id' => Movie::factory(),
            'hall_id' => Hall::factory(),
            'starts_at' => now()->addDays(2)->setTime(19, 0),
            'price' => 10.00,
        ];
    }

    public function past(): static
    {
        return $this->state(['starts_at' => now()->subDay()]);
    }
}
