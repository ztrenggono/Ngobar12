<?php

namespace Database\Factories;

use App\Enums\JenisKelamin;
use App\Models\Rayon;
use App\Models\Rombel;
use Illuminate\Database\Eloquent\Factories\Factory;

// Bikin data murid palsu buat testing.
class MuridFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nis' => fake()->unique()->numerify('########'),
            'nama' => fake()->name(),
            'rombel_id' => Rombel::factory(),
            'rayon_id' => Rayon::factory(),
            'alamat' => fake()->address(),
            'no_telp' => '+628'.fake()->numerify('##########'),
            'jenis_kelamin' => fake()->randomElement(JenisKelamin::cases())->value,
        ];
    }
}
