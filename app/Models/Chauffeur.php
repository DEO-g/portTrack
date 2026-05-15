<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chauffeur extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'telephone'
    ];

    public function camions()
    {
        return $this->hasMany(Camion::class);
    }
}