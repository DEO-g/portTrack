<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaliseGps extends Model
{
    protected $table = 'balises_gps';

    protected $fillable = [
        'imei',
        'statut'
    ];
}
