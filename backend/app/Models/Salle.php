<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    protected $fillable = ['name', 'etablissement_id', 'ville_id', 'devices'];

    protected $casts = [
        'devices' => 'array',
    ];
}

