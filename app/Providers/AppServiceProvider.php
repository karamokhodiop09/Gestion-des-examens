<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Reclamation;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Partager le compteur de réclamations sur toutes les vues Blade
        View::composer('layouts.app', function ($view) {
            $count = 0;

            if (Auth::check()) {
                $user = Auth::user();

                if ($user->role === 'professeur') {
                    // Compte uniquement les nouvelles réclamations des examens créés par CE professeur
                    $count = Reclamation::where('status', 'en_attente')
                        ->whereHas('exam', function($query) use ($user) {
                            $query->where('user_id', $user->id);
                        })->count();
                } elseif ($user->role === 'admin') {
                    // L'admin voit le total général des réclamations en attente
                    $count = Reclamation::where('status', 'en_attente')->count();
                }
            }

            $view->with('reclamationsEnAttenteCount', $count);
        });
    }
}
