<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cours;
use App\Models\Filiere;
use App\Models\Salle; // <-- CORRECTION 1 : Importation obligatoire du modèle Salle

class SalleController extends Controller
{
    public function index() {
    // On récupère les salles simplement sans charger de relations pour le moment
    $salles = Salle::all(); 
    
    return view('Salles.index', compact('salles')); 
}


    public function store(Request $request) {
        // CORRECTION 4 : Validation logique des champs envoyés par le formulaire
        $request->validate([
            'nom' => 'required|string|max:255|unique:salles,nom', // Évite deux salles avec le même nom
            'capacite' => 'nullable|integer|min:1'
        ]);

        // Enregistrement en base de données
        Salle::create([
            'nom' => $request->nom,
            'capacite' => $request->capacite
        ]);

        return back()->with('success', 'Salle ajoutée avec succès !');
    }

    // CORRECTION 5 : Utilisation du typage exact pour la suppression (Singulier respecté)
    public function destroy(Salle $salle) {
        $salle->delete();
        return back()->with('success', 'Salle supprimée avec succès.');
    }

    // Affiche le formulaire d'édition
public function edit(Salle $salle)
{
    // Attention au "S" majuscule de votre dossier Salles
    return view('Salles.edit', compact('salle'));
}

// Traite la requête de modification
public function update(Request $request, Salle $salle)
{
    $request->validate([
        'nom' => 'required|string|max:255|unique:salles,nom,' . $salle->id,
        'capacite' => 'nullable|integer|min:1'
    ]);

    $salle->update($request->all());

    return redirect()->route('Salles.index')->with('success', 'La salle a été mise à jour avec succès !');
}

}
