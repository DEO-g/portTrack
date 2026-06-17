<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Creneau extends Model
{
    protected $table = 'creneaux';

    protected $fillable = [
        'matricule',
        'nom_chauffeur',
        'telephone',
        'motif',
        'heure_prevue',
        'statut'
    ];

    protected $casts = [
        'heure_prevue' => 'datetime'
    ];
}
