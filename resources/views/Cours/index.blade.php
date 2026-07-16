@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Formulaire d'ajout de cours -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-center text-white fw-bold">Nouveau Cours</div>
            <div class="card-body">
                <form action="{{ route('Cours.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nom du cours</label>
                        <input type="text" name="nom" class="form-control" placeholder="Ex: Laravel 10" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Filière associée</label>
                        <select name="filiere_id" class="form-select" required>
                            <option value="">-- Sélectionner --</option>
                            @foreach($filieres as $filiere)
                                <option value="{{ $filiere->id }}">{{ $filiere->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- MODIFICATION : Ajout du menu scroller pour associer une Salle au Cours --}}
                    <div class="mb-4">
                        <label for="salle_id" class="form-label fw-bold">Salle associée par défaut</label>
                        <select name="salle_id" id="salle_id" class="form-select">
                            <option value="">-- Choisir une salle (Optionnel) --</option>
                            @if(isset($salles) && $salles->count() > 0)
                                @foreach($salles as $salle)
                                    <option value="{{ $salle->id }}">
                                        {{ $salle->nom }} (Capacité : {{ $salle->capacite ?? 'N/A' }} pl)
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    @if(Auth::user()->role === 'admin')
                        <button type="submit" class="btn btn-success px-5 shadow-lg rounded-pill py-2 fw-bold w-100">Enregistrer</button>     
                    @else
                        <button class="btn btn-success px-5 shadow-lg rounded-pill py-2 fw-bold w-100" disabled>
                            Aperçu (Étudiants)
                        </button>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Liste des cours -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-center fs-1 text-lowercase">Liste des Cours par Filière</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr style="background: black;">
                            <th><strong>Cours</strong></th>
                            <th><strong>Filière</strong></th>
                            {{-- MODIFICATION : Colonne pour afficher la salle --}}
                            <th><strong>Salle</strong></th>
                            <th class="text-end"><strong>Actions</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                        <tr>
                            <td><strong>{{ $course->nom }}</strong></td>
                            <td><span class="badge bg-secondary">{{ $course->filiere->nom ?? 'N/A' }}</span></td>
                            {{-- MODIFICATION : Affichage dynamique de la salle liée --}}
                            <td>
                                @if($course->salle)
                                    <span class="badge bg-info text-dark">🏛️ {{ $course->salle->nom }}</span>
                                @else
                                    <span class="text-muted small fst-italic">Non assignée</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <form action="{{ route('Cours.destroy', $course->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    @if(Auth::user()->role === 'admin')
                                        <button class="btn btn-outline-danger px-5 shadow-lg rounded-pill py-2 fw-bold">Supprimer</button>
                                    @else
                                        <button class="btn btn-outline-secondary px-5 shadow-lg rounded-pill py-2 fw-bold w-100" disabled>
                                            Supprimer
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
