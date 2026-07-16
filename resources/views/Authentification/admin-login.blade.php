@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center">
    <div class="col-md-5">
        <div class="card shadow-lg p-5 rounded-4" style="width: 500px;">
            <div class="card-header bg-white text-center py-3">
                <h2 class="mb-0 fw-bold">Espace Administration</h2>
            </div>
            
            <div class="card-body p-4">
                {{-- Gestion des erreurs --}}
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ url('/admin/login') }}" class="form1">
                    @csrf {{-- Sécurité obligatoire pour chaque formulaire Laravel --}}

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Adresse Email</label>
                        <input type="email" name="email" class="form-control fw-bold" id="email" value="{{ old('email') }}" required autofocus placeholder="email">
                    </div>

                    {{-- CORRECTION : Alignement de l'icône oeil pour l'administration --}}
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Mot de passe</label>
                        <div class="position-relative">
                            <input type="password" name="password" class="form-control rounded-3 pe-5" id="password" required>
                            <span onclick="toggleAdminPassword('password', this)" id="mdp" class="position-absolute end-0 top-50 translate-middle-y me-3" style="cursor: pointer; z-index: 10; user-select: none;">👁️</span>
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Se souvenir de moi</label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3 shadow">S'authentifier</button>
                    </div>
                </form>

                <div class="mt-4 text-center">
                    <a href="{{ url('/login') }}" class="text-xs font-medium text-secondary underline">
                        ← Revenir au portail standard
                    </a>
                </div>
            </div> {{-- CORRECTION : Fermeture manquante de la div card-body --}}
        </div>
    </div>
</div> {{-- CORRECTION : Fermeture manquante de la div d-flex --}}

{{-- SCRIPT JAVASCRIPT : Pour la gestion de l'oeil admin --}}
<script>
function toggleAdminPassword(inputId, iconElement) {
    const input = document.getElementById(inputId);
    
    if (input.type === "password") {
        input.type = "text";
        iconElement.textContent = "🙈";
    } else {
        input.type = "password";
        iconElement.textContent = "👁️";
    }
}
</script>
@endsection
