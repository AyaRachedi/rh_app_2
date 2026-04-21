<?php

namespace App\Http\Controllers;

use App\Models\Suivi;
use App\Models\Apprenti;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SuivisController extends Controller
{
    // Affiche le suivi mensuel d'un apprenti
    public function index(Apprenti $apprenti, Request $request)
    {
        $mois  = $request->mois  ?? now()->month;
        $annee = $request->annee ?? now()->year;

        // Nombre de jours dans le mois
        $nbJours = Carbon::create($annee, $mois)->daysInMonth;

        // Récupère les suivis du mois
        $suivis = Suivi::where('apprenti_id', $apprenti->id)
                       ->where('mois', $mois)
                       ->where('annee', $annee)
                       ->get()
                       ->keyBy('jour');
        // keyBy('jour') → accès facile par numéro de jour
        // ex: $suivis[5] = suivi du jour 5

        // Calcule les totaux
        $totaux = [
            'presents'  => $suivis->where('presence', 'present')->count(),
            'absents'   => $suivis->where('presence', 'absent')->count(),
            'justifies' => $suivis->where('presence', 'justifie')->count(),
            'retards'   => $suivis->where('presence', 'retard')->count(),
        ];

        return view('suivis.index', compact(
            'apprenti',
            'suivis',
            'totaux',
            'mois',
            'annee',
            'nbJours'
        ));
    }

    // Enregistre ou met à jour un jour
    public function store(Request $request, Apprenti $apprenti)
    {
        $request->validate([
            'mois'          => 'required|integer|min:1|max:12',
            'annee'         => 'required|integer',
            'jour'          => 'required|integer|min:1|max:31',
            'presence'      => 'required|in:present,absent,justifie,retard',
            'heure_arrivee' => 'nullable|date_format:H:i',
            'heure_depart'  => 'nullable|date_format:H:i',
            'observation'   => 'nullable|string',
        ]);

        // Vérifie retard automatique
        $presence = $request->presence;
        if ($request->heure_arrivee && $request->heure_arrivee > '08:15') {
            $presence = 'retard';
        }

        // Crée ou met à jour
        Suivi::updateOrCreate(
            [
                'apprenti_id' => $apprenti->id,
                'mois'        => $request->mois,
                'annee'       => $request->annee,
                'jour'        => $request->jour,
            ],
            [
                'presence'      => $presence,
                'heure_arrivee' => $request->heure_arrivee,
                'heure_depart'  => $request->heure_depart,
                'observation'   => $request->observation,
            ]
        );

        return redirect()->route('suivis.index', [
            'apprenti' => $apprenti->id,
            'mois'     => $request->mois,
            'annee'    => $request->annee,
        ])->with('success', 'Suivi enregistré !');
    }
}