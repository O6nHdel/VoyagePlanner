<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $guarded = []; // Autorise l'insertion de masse

    // Pour que Laravel traite les dates comme des objets (Carbon)
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function trip() {
        return $this->belongsTo(Trip::class);
    }
}