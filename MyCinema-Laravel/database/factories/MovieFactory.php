<?php

namespace Database\Factories;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Movie> */
class MovieFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'description' => fake()->paragraph(),
            'genre' => fake()->randomElement(['Action', 'Comedy', 'Drama', 'Sci-Fi']),
            'duration' => fake()->numberBetween(80, 180),
            'release_date' => fake()->date(),
        ];
    }
}
