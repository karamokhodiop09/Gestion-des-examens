<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam; 
use App\Models\User;
use App\Models\Filiere;
use Illuminate\Support\Facades\Auth;
use App\Models\Answers;

class ExamenController extends Controller
{
    // 1. Afficher la liste des examens
    public function index(Request $request) {
        if (Auth::check() && Auth::user()->role === 'etudiant') {
            return redirect('/dashboard')->with('error', 'Accès interdit aux étudiants.');
        }

        if (Auth::user()->role === 'admin') {
            $exams = Exam::with('cours')->latest()->get();
        } else {
            $exams = Exam::where('user_id', Auth::id())->with('cours')->latest()->get();
        }

        return view('Exams.index', compact('exams'));
    }

    // 2. Afficher le formulaire de saisie de notes collectives
    public function showStudentCopy(Request $request) {
        $filieres = Filiere::all();

        $students = User::where('role', 'etudiant')
            ->with('filiere')
            ->when($request->filled('filiere_id'), function ($query) use ($request) {
                return $query->where('filiere_id', $request->filiere_id);
            })
            ->orderBy('name', 'asc')
            ->get();

        if (Auth::user()->role === 'admin') {
            $exams = Exam::with('cours')->get();
        } else {
            $exams = Exam::where('user_id', Auth::id())->with('cours')->get();
        }

        return view('Exams.copy', compact('students', 'exams', 'filieres'));
    }

    // 3. Afficher le formulaire de création d'examen (CORRIGÉ)
    public function create() {
        $cours = \App\Models\Cours::all(); 
        $professeurs = User::where('role', 'professeur')->get();

        return view('Exams.create', compact('cours', 'professeurs'));
    }

    // 4. Enregistrer un examen (CORRIGÉ)
    public function store(Request $request) {
        $request->validate([
            'titre' => 'required|string|max:255',
            'date_examen' => 'required',
            'duree' => 'required|integer',
            'cours_id' => 'required|exists:cours,id',
            'user_id' => 'required|exists:users,id', 
            'salle_id' => 'nullable|exists:salles,id', 
        ]);

        Exam::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'date_examen' => $request->date_examen,
            'duree' => $request->duree,
            'cours_id' => $request->cours_id,
            'salle_id' => $request->filled('salle_id') ? $request->salle_id : null,
            'user_id' => $request->user_id, 
        ]);

        return redirect()->route('Exams.index')->with('success', 'L\'examen a été créé avec succès et attribué au professeur !');
    }

    // 5. Répertoire initial des étudiants
    public function studentDirectory() {
        $filieres = Filiere::all();
        $students = User::where('role', 'etudiant')->with('filiere')->orderBy('name', 'asc')->get();
        
        return view('Exams.students_index', compact('students', 'filieres'));
    }

    // 6. Filtrage API dynamique des étudiants
    public function apiGetStudentsByFiliere(Request $request) {
        $query = User::where('role', 'etudiant')->with('filiere')->orderBy('name', 'asc');

        if ($request->filled('filiere_id')) {
            $query->where('filiere_id', $request->filiere_id);
        }

        return response()->json($query->get());
    }

    // 7. Enregistrer toutes les notes
    public function saveAllNotes(Request $request) {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'notes' => 'required|array',
        ]);

        $examId = $request->exam_id;
        $compteur = 0;

        foreach ($request->notes as $studentId => $noteValue) {
            if ($noteValue === null || $noteValue === '') {
                continue;
            }

            if ($noteValue < 0 || $noteValue > 20) {
                return back()->withErrors(['error' => 'Les notes doivent impérativement être comprises entre 0 et 20.']);
            }

            Answers::updateOrCreate(
                [
                    'exam_id' => $examId,
                    'user_id' => $studentId
                ],
                [
                    'note' => $noteValue
                ]
            );
            $compteur++;
        }

        return redirect()->route('Exams.index')->with('success', "Opération réussie ! $compteur note(s) ont été enregistrées.");
    }

    // Modifier
    public function edit(Exam $exam) {
        return view('Exams.edit', compact('exam'));
    }

    // Mettre à jour
    public function update(Request $request, Exam $exam) {
        $exam->update($request->all());
        return redirect()->route('Exams.index')->with('success', 'Examen mis à jour !');
    }

    // Supprimer
    public function destroy(Exam $exam) {
        $exam->delete();
        return back()->with('success', 'Examen supprimé définitivement.');
    }
}
