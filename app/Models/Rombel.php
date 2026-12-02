<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model rombel: satu rombel bisa punya banyak murid.
class Rombel extends Model
{
    use HasFactory;

    protected $fillable = [
        'rombel',
    ];

    public function murids(): HasMany
    {
        return $this->hasMany(Murid::class);
    }
}
