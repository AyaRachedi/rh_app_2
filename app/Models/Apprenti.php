<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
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
    // Contrat actif calculé par dates
    public function contratActif()
    {
        $today = now()->toDateString();
        return $this->hasOne(Contrat::class)
            ->whereDate('date_debut', '<=', $today)
            ->whereDate('date_fin', '>=', $today);
    }

    // Suivis de l'apprenti
    public function suivis()
    {
        return $this->hasMany(Suivi::class);
    }
    use HasFactory;
}
