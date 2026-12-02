<?php

namespace Database\Seeders;

use App\Models\Rayon;
use Illuminate\Database\Seeder;

// Ngisi daftar rayon awal ke database; firstOrCreate biar nggak dobel.
class RayonSeeder extends Seeder
{
    public function run(): void
    {
        $rayons = [
            'Tarogong Kaler 1',
            'Tarogong Kaler 2',
            'Tarogong Kaler 3',
            'Kadungora',
            'Banyuresmi/Leles',
            'Garut Tengah',
            'Al Ikrom 1',
            'Al Ikrom 2',
            'Al Ikrom 3',
            'Al Ikrom 4',
            'Al Ikrom 5',
            'Al Ikrom 6',
            'Al Ikrom 7',
            'Tidak Tahu',
        ];

        foreach ($rayons as $rayon) {
            Rayon::firstOrCreate(['rayon' => $rayon]);
        }
    }
}
