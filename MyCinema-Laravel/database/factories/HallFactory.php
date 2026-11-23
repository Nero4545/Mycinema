<?php

namespace Database\Factories;

use App\Models\Hall;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Hall> */
class HallFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Hall '.fake()->unique()->numberBetween(1, 99),
            'total_rows' => 5,
            'seats_per_row' => 8,
        ];
    }
}
