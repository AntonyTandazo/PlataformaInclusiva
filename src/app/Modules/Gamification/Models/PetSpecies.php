<?php

namespace App\Modules\Gamification\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetSpecies extends Model
{
    use HasFactory;

    protected $table = 'pet_species';

    protected $fillable = [
        'name',
        'stages',
    ];

    protected $casts = [
        'stages' => 'array',
    ];
}
