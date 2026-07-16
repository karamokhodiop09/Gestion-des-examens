<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cours;
use App\Models\Filiere;

class CoursController extends Controller
{
     public function index()
{
    $courses = \App\Models\Cours::with(['filiere', 'salle'])->get(); // Récupère les cours avec filières et salles
    $filieres = \App\Models\Filiere::all(); // Pour le scroller des filières
    $salles = \App\Models\Salle::all();  // <-- À AJOUTER : Pour alimenter le nouveau scroller des salles

    return view('Cours.index', compact('courses', 'filieres', 'salles'));
}


   public function store(Request $request) 
{
    // 1. Validation des données du cours en incluant la salle
    $request->validate([
        'nom' => 'required|string|max:255',
        'filiere_id' => 'required|exists:filieres,id',
        'salle_id' => 'nullable|exists:salles,id' // Optionnel (nullable) mais doit exister dans la table salles
    ]);

    // 2. Enregistrement sécurisé du cours en base de données
    \App\Models\Cours::create([
        'nom' => $request->nom,
        'filiere_id' => $request->filiere_id,
        'salle_id' => $request->salle_id // Assigne l'ID de la salle sélectionnée
    ]);

    // 3. Redirection avec message de succès
    return back()->with('success', 'Le cours a été créé avec succès et la salle a été attribuée !');
}


    public function destroy(Cours $course) {
        $course->delete();
        return back()->with('success', 'Cours supprimé.');
    }
}
