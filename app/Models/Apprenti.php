<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apprenti extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'email',
        'telephone',
        'specialite',
        'niveau',
        'photo',
        'statut',
    ];

    // Un apprenti a plusieurs contrats
    public function contrats()
    {
        return $this->hasMany(Contrat::class);
    }

    // Contrat actif seulement
    public function contratActif()
    {
        return $this->hasOne(Contrat::class)
                    ->where('statut', 'actif');
    }
}