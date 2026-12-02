<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

// Bikin data rombel palsu buat testing.
class RombelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'rombel' => fake()->unique()->bothify('XII PPLG ##'),
        ];
    }
}
