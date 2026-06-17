<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alerte extends Model
{
    protected $fillable = [
        'passage_id',
        'type_alerte',
        'message',
        'statut',
    ];

    public function passage()
    {
        return $this->belongsTo(Passage::class);
    }
}
