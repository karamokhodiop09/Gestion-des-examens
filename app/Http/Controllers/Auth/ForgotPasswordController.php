<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    // 1. Afficher la page où l'on entre son email
    public function showLinkRequestForm()
    {
        return view('Authentification.forgot_passwords');
    }

    // 2. Traiter l'envoi du lien de réinitialisation
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        // Créer un jeton (token) unique et sécurisé
        $token = Str::random(64);

        // Stocker le jeton en base de données avec l'heure de création
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        // Envoyer l'email (Simulé dans vos logs en local d'après votre config .env)
        $actionUrl = url('/reset_passwords/' . $token . '?email=' . urlencode($request->email));
        
        Mail::raw("Bonjour, cliquez sur ce lien pour réinitialiser votre mot de passe : " . $actionUrl, function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('🔒 Réinitialisation de votre mot de passe - ISI EXAMS');
        });

        return back()->with('success', 'Le lien de réinitialisation a été consigné dans le système !');
    }

    // 3. Afficher le formulaire de saisie du NOUVEAU mot de passe
    public function showResetForm($token, Request $request)
    {
        return view('Authentification.reset_passwords', ['token' => $token, 'email' => $request->email]);
    }

    // 4. Mettre à jour le mot de passe en base de données
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Vérifier la validité du jeton
        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Ce jeton de réinitialisation est invalide ou a expiré.']);
        }

        // Mettre à jour le mot de passe de l'utilisateur
        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Supprimer le jeton utilisé
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Votre mot de passe a été modifié avec succès ! Vous pouvez vous connecter.');
    }
}
