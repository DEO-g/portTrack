<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Camion extends Model
{
    protected $fillable = [
        'immatriculation',
        'chauffeur_id'
    ];

    public function chauffeur()
    {
        return $this->belongsTo(Chauffeur::class);
    }

    public function passages()
    {
        return $this->hasMany(Passage::class);
    }
}