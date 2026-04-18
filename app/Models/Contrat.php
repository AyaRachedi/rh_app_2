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
        'statut',
    ];

    // Un contrat appartient à un apprenti
    public function apprenti()
    {
        return $this->belongsTo(Apprenti::class);
    }
}