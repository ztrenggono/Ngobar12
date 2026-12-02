<?php

namespace App\Models;

use App\Enums\JenisKelamin;
use App\Support\PhoneNumber;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model murid: nyimpen data murid, relasi ke rombel/rayon, dan rapihin no. telepon.
class Murid extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis',
        'nama',
        'rombel_id',
        'rayon_id',
        'alamat',
        'no_telp',
        'jenis_kelamin',
    ];

    protected function casts(): array
    {
        return [
            'nis' => 'string',
            'jenis_kelamin' => JenisKelamin::class,
        ];
    }

    protected function noTelp(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): string => PhoneNumber::normalize($value),
        );
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }
}
