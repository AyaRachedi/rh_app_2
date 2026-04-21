<?php

namespace App\Http\Controllers;

use App\Models\Contrat;
use App\Models\Apprenti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContratsController extends Controller
{
    // Formulaire ajout contrat pour un apprenti
    public function create(Apprenti $apprenti)
    {
        return view('contrats.create', compact('apprenti'));
    }

    // Enregistrer contrat
    public function store(Request $request, Apprenti $apprenti)
    {
        $request->validate([
            'type_contrat' => 'required',
            'date_debut'   => 'required|date',
            'date_fin'     => 'required|date',
            'cv'           => 'nullable|mimes:pdf|max:5120',
        ]);

        $data = $request->all();
        $data['apprenti_id'] = $apprenti->id;

        // // Désactive l'ancien contrat actif
        // Contrat::where('apprenti_id', $apprenti->id)
        //        ->where('statut', 'actif')
        //        ->update(['statut' => 'terminé']);

        // Upload CV
        if ($request->hasFile('cv')) {
            $data['cv'] = $request->file('cv')
                         ->store('cvs', 'public');
        }

        Contrat::create($data);

        return redirect()->route('apprentis.show', $apprenti->id)
               ->with('success', 'Contrat ajouté avec succès !');
    }

    // Modifier statut contrat
    public function destroy(Contrat $contrat)
    {
        if ($contrat->cv) {
            Storage::disk('public')->delete($contrat->cv);
        }
        $contrat->delete();

        return redirect()->back()
               ->with('success', 'Contrat supprimé avec succès !');
    }
}