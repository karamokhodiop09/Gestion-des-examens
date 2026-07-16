@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">✏️ Modifier la Salle</h2>
            <p class="text-muted small mb-0">Mise à jour des informations de l'espace de cours</p>
        </div>
        <a href="{{ route('Salles.index') }}" class="btn btn-light border btn-sm fw-bold">&larr; Retour</a>
    </div>

    <div class="card border border-light-subtle rounded-4 shadow-sm bg-white p-4">
        <form action="{{ route('Salles.update', $salle->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nom" class="form-label fw-bold small text-secondary">Nom ou Libellé de la salle</label>
                <input type="text" name="nom" id="nom" class="form-control rounded-3" value="{{ old('nom', $salle->nom) }}" required>
            </div>

            <div class="mb-4">
                <label for="capacite" class="form-label fw-bold small text-secondary">Capacité d'accueil maximale (places)</label>
                <input type="number" name="capacite" id="capacite" class="form-control rounded-3" value="{{ old('capacite', $salle->capacite) }}" min="1">
            </div>

            <div class="d-flex gap-2 pt-2">
                <a href="{{ route('Salles.index') }}" class="btn btn-light border flex-grow-1 fw-bold rounded-3">Annuler</a>
                <button type="submit" class="btn btn-success flex-grow-1 fw-bold rounded-3">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
@endsection
