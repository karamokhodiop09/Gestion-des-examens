<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Filiere;
use App\Models\User;
use App\Models\Exam;

class FiliereController extends Controller
{
    // Afficher toutes les filières
    public function index() {
        $filieres = Filiere::all();
        return view('Filieres.index', compact('filieres'));
    }

    // Enregistrer une nouvelle filière
    public function store(Request $request) {
        $request->validate(['nom' => 'required|unique:filieres|max:255']);
        Filiere::create($request->all());
        return back()->with('success', 'Filière ajoutée !');
    }

    // Supprimer une filière
    public function destroy(Filiere $filiere) {
        $filiere->delete();
        return back()->with('success', 'Filière supprimée.');
    }
}
