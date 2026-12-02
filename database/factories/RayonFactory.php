<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

// Bikin data rayon palsu buat testing.
class RayonFactory extends Factory
{
    public function definition(): array
    {
        return [
            'rayon' => fake()->unique()->city(),
        ];
    }
}
