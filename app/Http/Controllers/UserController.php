<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Liste des chargés RH
    public function index()
    {
        $users = User::where('role', 'user')->get();
        return view('users.index', compact('users'));
    }

    // Ajouter un chargé RH
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => 'user',
        ]);

        return redirect()->route('users.index')
               ->with('success', 'Chargé RH ajouté avec succès !');
    }

    // Supprimer un chargé RH
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')
               ->with('success', 'Chargé RH supprimé avec succès !');
    }
}