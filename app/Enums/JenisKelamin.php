<?php

namespace App\Enums;

// Pilihan jenis kelamin biar nilainya konsisten dan nggak typo.
enum JenisKelamin: string
{
    case LakiLaki = 'Laki-Laki';
    case Perempuan  = 'Perempuan';

    public static function values(): array
    {
        return array_map(fn (self $jenisKelamin) => $jenisKelamin->value, self::cases());
    }

    public function label(): string
    {
        return $this->value;
    }
}
