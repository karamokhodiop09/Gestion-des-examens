<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfesseurController extends Controller
{

// Méthode existante listProfesseurs()...
public function listProfesseurs()
{
    $professeurs = User::where('role', 'professeur')->get();

    return view('Professeurs.index', compact('professeurs'));
}

public function storeProfesseur(Request $request)
{
    // 1. Validation stricte des données reçues
    $request->validate([
        'name' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'telephone' => 'required|string|max:20',
        'email' => 'required|string|email|max:255|unique:users,email',
    ]);

    // 2. Création du compte avec attribution forcée du rôle 'professeur'
    User::create([
        'name' => $request->name,
        'prenom' => $request->prenom,
        'telephone' => $request->telephone,
        'email' => $request->email,
        'role' => 'professeur', // Rôle forcé
        'password' => Hash::make('Prof@isi2026!'), // Mot de passe par défaut
        'filiere_id' => null, // Un professeur n'est rattaché à aucune filière étudiante
    ]);

    // 3. Retour à la liste avec notification
    return redirect()->route('Professeurs.index')->with('success', 'Le professeur a été enregistré avec succès !');
}

}
