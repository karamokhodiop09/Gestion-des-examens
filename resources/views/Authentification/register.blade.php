@extends('layouts.app') {{-- On réutilise toujours notre squelette --}}

@section('content')
<div class="d-flex justify-content-center align-items-center py-4">
    <div class="col-md-6">
        <div class="card shadow-lg p-5 rounded-4" style="width: 500px; margin: auto;">
            <div class="card-header bg-white text-center mb-4 fw-bold">
                <h4 class="mb-0 fw-bold text-uppercase tracking-wide text-primary">
                    Créer un compte {{ request('role') === 'professeur' ? 'Professeur' : 'Étudiant' }}
                </h4>
            </div>
            <div class="card-body p-4">
                
                {{-- Affichage des erreurs si le formulaire est mal rempli --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf {{-- Sécurité obligatoire --}}

                    <input type="hidden" name="role" value="{{ request('role', 'etudiant') }}">

                    {{-- Champ Prénom --}}
                    <div class="mb-3">
                        <label for="prenom" class="form-label fw-bold">Prénom <span class="text-danger">*</span></label>
                        <input type="text" name="prenom" class="form-control rounded-3 @error('prenom') is-invalid @enderror" id="prenom" value="{{ old('prenom') }}" required>
                        @error('prenom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    {{-- Champ Nom --}}
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3" id="name" value="{{ old('name') }}" required autofocus>
                    </div>

                    {{-- Sélection de la Filière --}}
                    @if(request('role') !== 'professeur')
                        <div class="mb-3">
                            <label for="filiere_id" class="form-label fw-bold">Votre Filière <span class="text-danger">*</span></label>
                            <select name="filiere_id" id="filiere_id" class="form-select @error('filiere_id') is-invalid @enderror" required>
                                <option value="">-- Choisir votre filière --</option>
                                @foreach($filieres as $filiere)
                                    <option value="{{ $filiere->id }}" {{ old('filiere_id') == $filiere->id ? 'selected' : '' }}>
                                        {{ $filiere->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('filiere_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    {{-- Champ Téléphone --}}
                    <div class="mb-3">
                        <label for="telephone" class="form-label fw-bold">Téléphone <span class="text-danger">*</span></label>
                        <input type="text" name="telephone" class="form-control rounded-3 @error('telephone') is-invalid @enderror" id="telephone" value="{{ old('telephone') }}" required>
                        @error('telephone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Adresse Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control rounded-3" id="email" value="{{ old('email') }}" required>
                    </div>

                    {{-- CORRECTION : Mot de passe avec oeil ajusté --}}
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Mot de passe <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input type="password" name="password" class="form-control rounded-3 pe-5" id="password" required>
                            <span onclick="toggleRegisterPassword('password', this)" class="position-absolute end-0 top-50 translate-middle-y me-3" style="cursor: pointer; z-index: 10; user-select: none;">👁️</span>
                        </div>
                    </div>

                    {{-- CORRECTION : Confirmation du mot de passe avec oeil ajusté --}}
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-bold">Confirmer le mot de passe <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input type="password" name="password_confirmation" class="form-control rounded-3 pe-5" id="password_confirmation" required>
                            <span onclick="toggleRegisterPassword('password_confirmation', this)" class="position-absolute end-0 top-50 translate-middle-y me-3" style="cursor: pointer; z-index: 10; user-select: none;">👁️</span>
                        </div>
                    </div>

                    {{-- Champ Code Secret --}}
                    @if(request('role') === 'professeur')
                        <div class="mb-4 p-3 bg-light border rounded-3">
                            <label for="secret_code" class="form-label text-primary font-weight-bold fw-bold">Code d'invitation Professeur <span class="text-danger">*</span></label>
                            <input type="text" name="secret_code" id="secret_code" class="form-control" placeholder="Code professeur requis" required>
                            <small class="text-muted d-block mt-1">Ce code secret vous est fourni par la scolarité / l'administration.</small>
                        </div>
                    @endif

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm">S'inscrire</button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <p class="mb-0">Déjà un compte ? <a href="{{ route('login') }}" class="fw-bold">Se connecter</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT JAVASCRIPT : Pour faire fonctionner le masquage/affichage --}}
<script>
function toggleRegisterPassword(inputId, iconElement) {
    const input = document.getElementById(inputId);
    
    if (input.type === "password") {
        input.type = "text";
        iconElement.textContent = "🙈"; // Change l'icône quand le texte est visible
    } else {
        input.type = "password";
        iconElement.textContent = "👁️"; // Remet l'icône de base
    }
}
</script>
@endsection
