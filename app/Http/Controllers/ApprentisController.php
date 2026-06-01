<?php

namespace App\Http\Controllers;

use App\Models\Apprenti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApprentisController extends Controller
{
    // Liste
    public function index()
    {
        // $apprentis = Apprenti::latest()->get();
        $apprentis = Apprenti::simplePaginate(10);

        return view('apprentis.index', compact('apprentis'));
        $query = Apprenti::query();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', '%' . $search . '%')
                    ->orWhere('prenom', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('specialite', 'like', '%' . $search . '%');
            });
        }

        // Filtre statut
        if ($request->filled('statut')) {
            $statut = $request->statut;
            $today  = now()->toDateString();

            if ($statut === 'actif') {
                $query->whereHas('contratActif');
            } elseif ($statut === 'inactif') {
                $query->doesntHave('contratActif');
            }
        }

        // Filtre niveau
        if ($request->filled('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        $apprentis = $query->latest()->paginate(10)->withQueryString();

        return view('apprentis.index', compact('apprentis'));
    }

    // Formulaire ajout
    public function create()
    {
        return view('apprentis.create');
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'nom'          => 'required',
            'prenom'       => 'required',
            'date_naissance' => 'required|date',
            'email'        => 'required|email|unique:apprentis',
            'telephone'    => 'required',
            'specialite'   => 'required',
            'niveau'       => 'required',
            'photo'        => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        // Upload photo
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('photos', 'public');
        }

        Apprenti::create($data);

        return redirect()->route('apprentis.index')
            ->with('success', 'Apprenti ajouté avec succès !');
    }

    // Détails
    public function show(Apprenti $apprenti)
    {
        return view('apprentis.show', compact('apprenti'));
    }

    // Formulaire modification
    public function edit(Apprenti $apprenti)
    {
        return view('apprentis.edit', compact('apprenti'));
    }

    // Modifier
    public function update(Request $request, Apprenti $apprenti)
    {
        $request->validate([
            'nom'          => 'required',
            'prenom'       => 'required',
            'date_naissance' => 'required|date',
            'email'        => 'required|email|unique:apprentis,email,' . $apprenti->id,
            'telephone'    => 'required',
            'specialite'   => 'required',
            'niveau'       => 'required',
            'photo'        => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        // Upload photo
        if ($request->hasFile('photo')) {
            if ($apprenti->photo) {
                Storage::disk('public')->delete($apprenti->photo);
            }
            $data['photo'] = $request->file('photo')
                ->store('photos', 'public');
        }

        $apprenti->update($data);

        return redirect()->route('apprentis.index')
            ->with('success', 'Apprenti modifié avec succès !');
    }

    // Supprimer
    public function destroy(Apprenti $apprenti)
    {
        if ($apprenti->photo) {
            Storage::disk('public')->delete($apprenti->photo);
        }
        $apprenti->delete();

        return redirect()->route('apprentis.index')
            ->with('success', 'Apprenti supprimé avec succès !');
    }
}
