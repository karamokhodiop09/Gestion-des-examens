<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('authentification.admin-login'); 
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Strictement restreint : on valide l'email/password ET on vérifie que role = 'admin'
        if (Auth::attempt(array_merge($credentials, ['role' => 'admin']), $request->remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Accès refusé. Vous devez être administrateur.',
        ])->onlyInput('email');
    }
}
