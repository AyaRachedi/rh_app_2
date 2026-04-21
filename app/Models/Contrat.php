<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contrat extends Model
{
    protected $fillable = [
        'apprenti_id',
        'type_contrat',
        'date_debut',
        'date_fin',
        'cv',
    ];

    // Un contrat appartient à un apprenti
    public function apprenti()
    {
        return $this->belongsTo(Apprenti::class);
    }

    // Calcule le statut automatiquement
    public function getStatutAttribute()
    {
        $today = now()->toDateString();

        if ($today >= $this->date_debut && $today <= $this->date_fin) {
            return 'actif';
        } elseif ($today > $this->date_fin) {
            return 'terminé';
        } else {
            return 'en attente';
        }
    }
}
