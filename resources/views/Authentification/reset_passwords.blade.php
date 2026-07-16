@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center py-5">
    <div class="card shadow-lg p-5 rounded-4" style="width: 500px;">
        <div class="card-header bg-white text-center border-0 pb-3">
            <h4 class="mb-0 fw-bold text-dark">Réinitialisation</h4>
            <p class="text-muted small mt-1 mb-0">Définissez votre nouveau mot de passe sécurisé.</p>
        </div>
        <div class="card-body p-0 pt-3">
            <form method="POST" action="{{ url('/reset_passwords') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="mb-3">
                    <label for="password" class="form-label fw-bold small text-secondary">Nouveau mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control rounded-3 py-2" required placeholder="Minimum 8 caractères">
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-bold small text-secondary">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control rounded-3 py-2" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-success fw-bold py-2 rounded-3 shadow-sm">Mettre à jour le mot de passe</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
