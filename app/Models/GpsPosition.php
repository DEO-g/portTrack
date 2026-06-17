<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GpsPosition extends Model
{
    protected $fillable = [
        'passage_id',
        'latitude',
        'longitude',
        'vitesse',
        'current_zone'
    ];
}
