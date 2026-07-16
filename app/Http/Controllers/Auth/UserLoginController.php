<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserLoginController extends Controller
{
     public function showLoginForm()
    {
        if (Auth::check()) {
        return Auth::user()->role === 'admin' ? redirect('/dashboard') : redirect('/dashboard');
        }
        return view('authentification.user-login'); // Votre vue personnalisée utilisateur
    }

    public function login(Request $request)
{
    // 1. Validation des identifiants saisis
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // 2. On tente la connexion globale (Email + Mot de passe)
    if (Auth::attempt($credentials, $request->remember)) {
        $request->session()->regenerate();
        
        // 3. Récupération de l'utilisateur connecté
        $user = Auth::user();

        // Sécurité : On refuse l'accès si un Administrateur tente d'utiliser ce formulaire standard
        if ($user->role === 'admin') {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Les administrateurs doivent utiliser le portail d\'administration dédié.',
            ])->onlyInput('email');
        }

        // 4. Redirection dynamique et intelligente selon le rôle vers le bon espace
        return redirect()->intended('/dashboard');
    }

    // Si les identifiants sont incorrects
    return back()->withErrors([
        'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
    ])->onlyInput('email');
}


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
