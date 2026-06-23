<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiostarConfig extends Model
{
    protected $fillable = [
        'ville_id',
        'etablissement_id',
        'sqlsrv_host',
        'database',
        'biostar_username',
        'biostar_password',
        'offset_minutes',
    ];

    protected $casts = [
        'biostar_password' => 'encrypted',
        'offset_minutes' => 'integer',
    ];
}

