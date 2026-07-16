@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-center fs-1 text-uppercase">Liste des Resultats</h2>
        <a href="{{ route('Exams.index') }}" class="btn btn-secondary btn-sm">&larr; Retour</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- FORMULAIRE DE FILTRAGE (Méthode GET qui recharge la page pour filtrer) -->
    <div class="card shadow-sm mb-4 border-primary">
        <div class="card-body bg-light">
            <form action="{{ route('notes.saisie') }}" method="GET" id="filter-form" class="row g-3">
                
                <!-- Sélection de l'Examen -->
                <div class="col-md-6">
                    <label for="exam_id" class="form-label fw-bold text-primary">Étape 1 : Sélectionnez l'Examen à noter</label>
                    <select name="exam_id" id="exam_id" class="form-select form-select-lg" onchange="document.getElementById('filter-form').submit()">
                        <option value="">-- Choisir une épreuve dans la liste --</option>
                        @if(isset($exams) && $exams->count() > 0)
                            @foreach($exams as $examItem)
                                <option value="{{ $examItem->id }}" {{ request('exam_id') == $examItem->id ? 'selected' : '' }}>
                                    {{ $examItem->titre }} ({{ $examItem->cours->nom ?? 'Matière inconnue' }})
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <!-- Sélection de la Filière -->
                <div class="col-md-6">
                    <label for="filiere_id" class="form-label fw-bold text-primary">Filtrer par Filière</label>
                    <select name="filiere_id" id="filiere_id" class="form-select form-select-lg" onchange="document.getElementById('filter-form').submit()">
                        <option value="">-- Toutes les filières --</option>
                        @if(isset($filieres) && $filieres->count() > 0)
                            @foreach($filieres as $filiereItem)
                                <option value="{{ $filiereItem->id }}" {{ request('filiere_id') == $filiereItem->id ? 'selected' : '' }}>
                                    {{ $filiereItem->nom }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

            </form>
        </div>
    </div>

    <!-- FORMULAIRE D'ENREGISTREMENT DES NOTES (Méthode POST) -->
    <form action="{{ route('notes.save_all') }}" method="POST">
        @csrf
        
        {{-- IMPORTANT : On transmet en cache l'ID de l'examen sélectionné pour la sauvegarde --}}
        <input type="hidden" name="exam_id" value="{{ request('exam_id') }}">

        <!-- Étape 2 : Grille des Étudiants -->
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Étape 2 : Saisissez les notes de la classe</div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">N°</th>
                            <th>Nom & Prénom</th>
                            <th>Email</th>
                            <th>Filière</th>
                            <th width="20%">Note Finale / 20</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="text-uppercase fw-bold">{{ $student->name }} {{ $student->prenom }}</td>
                                <td>{{ $student->email }}</td>
                                <td><span class="badge bg-secondary">{{ $student->filiere->nom ?? 'Général' }}</span></td>
                                <td>
                                    <input type="number" name="notes[{{ $student->id }}]" step="0.25" min="0" max="20" class="form-control" placeholder="Ex: 12.5" required>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    @if(request('filiere_id'))
                                        Aucun étudiant inscrit dans cette filière.
                                    @else
                                        Veuillez sélectionner un examen pour afficher les étudiants.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($students->count() > 0 && request('exam_id'))
                <div class="card-footer bg-white text-center py-3">
                    <button type="submit" class="btn btn-success px-5 shadow-lg rounded-pill py-2 fw-bold" onclick="return confirm('Voulez-vous vraiment enregistrer ces notes ?')">
                         Enregistrer les Notes
                    </button>
                </div>
            @endif
        </div>
    </form>
</div>
@endsection
