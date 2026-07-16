<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reclamation;
use App\Models\Exam;
use App\Models\Answers;

class ReclamationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'etudiant') {
            // L'étudiant voit ses propres réclamations
            $reclamations = Reclamation::where('user_id', $user->id)->with(['exam.cours', 'noteContestee'])->latest()->get();
            // Liste des examens passés pour pouvoir en sélectionner un dans le formulaire
            $exams = Exam::with('cours')->get(); 
            return view('Reclamations.index', compact('reclamations', 'exams'));
        } 
        
        if ($user->role === 'professeur') {
            // Le professeur voit les réclamations des examens QU'IL A CRÉÉS
            $reclamations = Reclamation::whereHas('exam', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->with(['etudiant', 'exam.cours', 'noteContestee'])->latest()->get();

            return view('Reclamations.repondre', compact('reclamations'));
        }

        // Par défaut (ex: Admin) on affiche tout
        $reclamations = Reclamation::with(['etudiant', 'exam.cours'])->latest()->get();
        return view('Reclamations.repondre', compact('reclamations'));
    }

   public function store(Request $request)
{
    $request->validate([
        'exam_id' => 'required|exists:exams,id',
        'message' => 'required|string|max:1000',
    ]);

    $userId = auth()->id();
    $examId = $request->exam_id;

    // Récupérer la note actuelle
    $answer = Answers::where('user_id', $userId)
                     ->where('exam_id', $examId)
                     ->first();

    // CORRECTION : On stocke le résultat EXACTEMENT dans la variable au singulier $reclamation
    $reclamation = Reclamation::create([
        'user_id' => $userId,
        'exam_id' => $examId,
        'answers_id' => $answer ? $answer->id : null,
        'message' => $request->message,
    ]);

    // Récupérer le professeur lié à cet examen
    $professeur = $reclamation->exam->professeur ?? $reclamation->exam->user;

    // Envoi de la notification e-mail au professeur
    if ($professeur && $professeur->email) {
        $professeur->notify(new \App\Notifications\NewReclamationNotification($reclamation));
    }

    return back()->with('success', 'Votre réclamation avec votre note actuelle a bien été envoyée !');
}


    public function repondre(Request $request, Reclamation $reclamation)
{
    // 1. Validation des données du professeur (votre code existant)
    $request->validate([
        'reponse_professeur' => 'required|string|max:1000',
        'status' => 'required|in:traite,rejete',
    ]);

    // 2. Mise à jour de la ligne en base de données (votre code existant)
    $reclamation->update([
        'reponse_professeur' => $request->reponse_professeur,
        'status' => $request->status,
    ]);

    // 3. NOUVEAU : Récupérer le compte de l'étudiant à l'origine de la demande
    $etudiant = $reclamation->etudiant;

    // 4. NOUVEAU : Envoyer la notification email à l'étudiant
    if ($etudiant && $etudiant->email) {
        $etudiant->notify(new \App\Notifications\ReclamationStatutedNotification($reclamation));
    }

    return back()->with('success', 'Réponse enregistrée et transmise par email à l\'étudiant avec succès !');
}
    
}
