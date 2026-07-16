<?php
namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Answers;

class StudentController extends Controller
{
    public function dashboard() {
    // On récupère tous les examens créés par le prof
    $examens = \App\Models\Exam::all(); 
    
    // On les envoie à la vue dashboard
    return view('dashboard', compact('examens'));
    }
    // Affiche la page de l'examen avec ses questions
    // public function showExam(Exam $exam) {
    //     // On charge les questions liées à cet examen
    //     $exam->load('questions');
        // return view('Etudiants.passer_exam', compact('exam'));
    // }

    // Enregistre toutes les réponses d'un coup
    // public function submitExam(Request $request, Exam $exam) {
    //     // $request->responses contient un tableau [question_id => texte_reponse]
    //     foreach ($request->responses as $question_id => $text) {
    //         Answer::create([
    //             'user_id' => Auth::id(),
    //             'question_id' => $question_id,
    //             'answer_text' => $text,
    //         ]);
    //     }

    //     return redirect()->route('dashboard')->with('success', 'Examen terminé et envoyé !');
    // }

    public function myResults() {
    $user = auth()->user();

    $exams = \App\Models\Exam::whereHas('cours', function($query) use ($user) {
        $query->where('user_id', $user->id);
    })->with(['cours', 'answers' => function($query) use ($user) {
        $query->where('user_id', $user->id);
    }])->get();

    return view('Etudiants.resultats', compact('exams', 'user'));
}

public function showExam(Exam $exam) {
    if (Auth::user()->role === 'professeur') {
        return redirect('/dashboard')->with('error', 'Un professeur ne peut pas passer d\'examen.');
    }
    $exam->load('questions');
            return view('Etudiants.passer_exam', compact('exam'));

    // return view('Etudiants.take_exam', compact('exam'));
}

public function listProfesseurs()
{
    // Récupère uniquement les utilisateurs ayant le rôle professeur
    $professeurs = \App\Models\User::where('role', 'professeur')->get();
    
    return view('Professeurs.index', compact('professeurs'));
}


}

