<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = ['matricule', 'first_name', 'last_name', 'promotion_id', 'ville_id', 'group_id'];
}

