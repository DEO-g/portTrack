<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentActivity extends Model
{
    protected $fillable = [
        'user_id',
        'session_debut',
        'session_fin',
        'matricules_traites',
        'nb_operations'
    ];

    protected $casts = [
        'session_debut' => 'datetime',
        'session_fin' => 'datetime',
        'matricules_traites' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
