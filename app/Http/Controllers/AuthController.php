<?php

namespace App\Http\Controllers;

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Affiche le formulaire d'inscription
    public function showRegister() {
    $filieres = \App\Models\Filiere::all();
    
    return view('Authentification.register', compact('filieres'));
    }


    // Traite l'inscription
    

        public function register(Request $request) {
    // 2. Logique de détermination du rôle
    // On définit 'etudiant' par défaut
    $userRole = 'etudiant';

    $profSecretHash = env('PROF_SECRET_HASH');

    if ($request->filled('secret_code')) {
        if (! $profSecretHash || ! Hash::check($request->secret_code, $profSecretHash)) {
            return back()->withErrors([
                'secret_code' => 'Le code professeur est invalide.',
            ])->onlyInput(['prenom', 'name', 'email', 'telephone', 'filiere_id']);
        }

        $userRole = 'professeur';
    }

    // 2. Validation habituelle
    $request->validate([
        'prenom' => 'required|string|max:255',
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'telephone' => 'required|string|max:20',
        'filiere_id' => $userRole === 'professeur' ? 'nullable' : 'required|exists:filieres,id',
        'password' => 'required|string|min:8|confirmed',
    ]);


    // 3. Création de l'utilisateur avec le rôle déterminé
    $user = User::create([
        'prenom' => $request->prenom,
        'name' => $request->name,
        'email' => $request->email,
        'telephone' => $request->telephone,
        'filiere_id' => $request->filiere_id,
        'password' => Hash::make($request->password),
        'role' => $userRole, 
    ]);

    Auth::login($user);

    // Message personnalisé selon le rôle pour le dashboard
    $message = ($userRole === 'professeur') 
                ? 'Bienvenue, Professeur !' 
                : 'Inscription réussie, bonne chance pour vos examens !';
        
        return redirect('/dashboard')->with('success', 'Votre compte a été créé avec succès !');
    }

    // Affiche le formulaire de connexion
    public function showLogin() {
        return view('Authentification.login');
    }

    // Traite la connexion
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->role === 'administrateur') {
        return redirect()->route('dashboard');
    
        }else{ return redirect()->intended('dashboard');
        }
        }

        return back()->withErrors([
            'email' => 'Les identifiants ne correspondent pas.',
        ]);
    }

    // Déconnexion
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
