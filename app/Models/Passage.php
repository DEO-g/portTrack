<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Passage extends Model
{
    protected $casts = [
        'heure_entree' => 'datetime',
        'heure_sortie' => 'datetime',
        'date_passage' => 'date',
    ];

    protected $fillable = [
        'camion_id',
        'agent_id',
        'motif',
        'heure_entree',
        'heure_sortie',
        'duree_minutes',
        'date_passage',
        'imei_balise'
    ];

    public function camion()
    {
        return $this->belongsTo(Camion::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}