<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suivi extends Model
{
    protected $fillable = [
        'apprenti_id',
        'mois',
        'annee',
        'jour',
        'presence',
        'heure_arrivee',
        'heure_depart',
        'observation',
    ];

    // Lié à un apprenti
    public function apprenti()
    {
        return $this->belongsTo(Apprenti::class);
    }

    // Calcule si retard automatiquement
    public function getIsRetardAttribute()
    {
        if ($this->heure_arrivee) {
            return $this->heure_arrivee > '08:15:00';
        }
        return false;
    }
}