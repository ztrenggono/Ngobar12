<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model rayon: satu rayon bisa punya banyak murid.
class Rayon extends Model
{
    use HasFactory;

    protected $fillable = [
        'rayon',
    ];

    public function murids(): HasMany
    {
        return $this->hasMany(Murid::class);
    }
}
