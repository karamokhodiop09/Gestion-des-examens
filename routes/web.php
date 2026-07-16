<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\UserLoginController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\ExamenController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ReclamationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use Illuminate\Http\Request;

// --- Routes publiques (accessibles sans connexion) ---

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    // Inscription
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

    // Connexion Utilisateur Classique
    Route::get('/login', [UserLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UserLoginController::class, 'login'])->middleware('throttle:5,1');

    // Connexion Administrateur
    Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'login'])->middleware('throttle:5,1');

    // Mot de passe oublié / réinitialisation
    Route::get('/forgot_passwords', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot_passwords', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset_passwords/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset_passwords', [ForgotPasswordController::class, 'resetPassword'])->name('password.update')->middleware('throttle:5,1');
});

// --- Routes protégées (accessibles UNIQUEMENT après connexion) ---

Route::middleware(['auth'])->group(function () {
    
    // Dashboard logique
    Route::get('/dashboard', function () {
        $filieres = \App\Models\Filiere::all();
        $labels = [];
        $tauxReussite = [];

        foreach ($filieres as $filiere) {
            $labels[] = $filiere->nom;

            $totalNotes = \App\Models\Answers::whereHas('Exams.cours', function($query) use ($filiere) {
                $query->where('filiere_id', $filiere->id);
            })->count();

            $notesReussies = \App\Models\Answers::whereHas('Exams.cours', function($query) use ($filiere) {
                $query->where('filiere_id', $filiere->id);
            })->where('note', '>=', 12)->count();

            $pourcentage = $totalNotes > 0 ? round(($notesReussies / $totalNotes) * 100, 2) : 0;
            $tauxReussite[] = $pourcentage;
        }

        // $examensCount = \App\Models\Exam::where('user_id', auth()->id())->count();
        // $examens = \App\Models\Exam::where('user_id', auth()->id())->with('cours')->get();
        $user = auth()->user();

if ($user->role === 'admin') {
    // L'administrateur voit absolument tous les examens de l'établissement
    $examensCount = \App\Models\Exam::count();
    $examens = \App\Models\Exam::with('cours')->latest()->get();
} 
elseif ($user->role === 'professeur') {
    // Le professeur voit les examens qui lui ont été attribués par l'admin
    $examensCount = \App\Models\Exam::where('user_id', $user->id)->count();
    $examens = \App\Models\Exam::where('user_id', $user->id)->with('cours')->latest()->get();
} 
else {
    // L'étudiant voit les examens qui appartiennent à SA FILIÈRE
    // (Liaison magique : l'examen appartient à un cours, qui lui-même appartient à la filière de l'étudiant)
    $examens = \App\Models\Exam::whereHas('cours', function($query) use ($user) {
        $query->where('filiere_id', $user->filiere_id);
    })->with('cours')->latest()->get();
    
    $examensCount = $examens->count();
}
        $allStudents = \App\Models\User::where('role', 'etudiant')->with(['answers', 'filiere'])->get();

        $valides = [];
        $nonValides = [];

        foreach ($allStudents as $student) {
            $average = $student->answers->avg('note');
            $student->moyenne_generale = $average !== null ? round($average, 2) : null;

            if ($student->moyenne_generale !== null) {
                if ($student->moyenne_generale >= 10) {
                    $valides[] = $student;
                } else {
                    $nonValides[] = $student;
                }
            }
        }

        return view('dashboard', [
            'chartLabels' => json_encode($labels),
            'chartData' => json_encode($tauxReussite),
            'examsCount' => $examensCount,
            'exams' => $examens,
            'studentsValides' => $valides, 
            'studentsNonValides' => $nonValides 
        ]);
    })->name('dashboard');

    // Gestion des Examens & Épreuves
    Route::get('/examens', [ExamenController::class, 'index'])->name('Exams.index');
    Route::get('/examens/creer', [ExamenController::class, 'create'])->name('Exams.create');
    Route::post('/examens', [ExamenController::class, 'store'])->name('Exams.store');
    Route::get('/examens/{exam}/modifier', [ExamenController::class, 'edit'])->name('Exams.edit');
    Route::put('/examens/{exam}', [ExamenController::class, 'update'])->name('Exams.update');
    Route::delete('/examens/{exam}', [ExamenController::class, 'destroy'])->name('Exams.destroy');

    // Saisie et annuaire étudiants
    Route::get('/gestion-etudiants', [ExamenController::class, 'studentDirectory'])->name('Exams.students.index');
    Route::get('/api/etudiants-par-filiere', [ExamenController::class, 'apiGetStudentsByFiliere'])->name('api.students.filter');
    Route::get('/examens/saisie-notes', [ExamenController::class, 'showStudentCopy'])->name('notes.saisie');
    Route::post('/enregistrer-notes-collectives', [ExamenController::class, 'saveAllNotes'])->name('notes.save_all');
    Route::get('/mes-resultats', [StudentController::class, 'myResults'])->name('Etudiants.resultats');

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Ressources Nettoyées (Une seule ligne suffit par ressource pour générer les URLs propres)
    Route::resource('filieres', FiliereController::class)->names([
        'index' => 'Filieres.index',
        'store' => 'Filieres.store',
        'destroy' => 'Filieres.destroy'
    ]);

    Route::resource('courses', CoursController::class)->names([
        'index' => 'Cours.index',
        'store' => 'Cours.store',
        'destroy' => 'Cours.destroy'
    ]);

    // CORRECTION CRITIQUE : Alignement de l'URL d'enregistrement avec votre formulaire (/admin/salles/store)
    Route::resource('salles', SalleController::class);
        Route::get('/salles', [SalleController::class, 'index'])->name('Salles.index');
        Route::get('/salles/{salle}/modifier', [SalleController::class, 'edit'])->name('Salles.edit');
        Route::put('/salles/{salle}', [SalleController::class, 'update'])->name('Salles.update');
        Route::post('/admin/salles/store', [SalleController::class, 'store'])->name('Salles.store');
        Route::delete('/salles/{salle}', [SalleController::class, 'destroy'])->name('Salles.destroy');
        
        // Liste des professeurs (Admin unique)
        Route::get('/professeurs', [ProfesseurController::class, 'listProfesseurs'])->name('Professeurs.index');

        // NOUVEAU : Route pour intercepter le formulaire d'ajout du professeur
        Route::post('/professeurs/store', [ProfesseurController::class, 'storeProfesseur'])->name('Professeurs.store');

        Route::get('/reclamations', [ReclamationController::class, 'index'])->name('Reclamations.index');
        Route::post('/reclamations/store', [ReclamationController::class, 'store'])->name('Reclamations.store');
        Route::post('/reclamations/{reclamation}/repondre', [ReclamationController::class, 'repondre'])->name('Reclamations.repondre');


});
        // Routes de récupération de mot de passe oubliés
        Route::get('/forgot_passwords', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/forgot_passwords', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('/reset_passwords/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset_passwords', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');