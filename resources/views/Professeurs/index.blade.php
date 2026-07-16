@extends('layouts.app')

@section('content')
<div class="container-fluid py-4" style="max-width: 1200px;">
    
    <!-- En-tête minimaliste avec bouton d'ajout -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">👨‍🏫 Corps Enseignant</h2>
            <p class="text-muted small mb-0">Liste globale et suivi des professeurs de la plateforme</p>
        </div>
        <div class="d-flex gap-2">
            <!-- NOUVEAU : Bouton pour ouvrir le Modal d'ajout de professeur -->
            <button type="button" class="btn btn-success px-4 fw-bold rounded-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#addProfesseurModal">
                + Ajouter un professeur
            </button>
            <div class="bg-light text-secondary border px-3 py-2 rounded-3 small fw-bold shadow-sm d-flex align-items-center">
                Total : {{ $professeurs->count() }} enseignant(s)
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Affichage des erreurs de validation spécifiques au modal --}}
    @if($errors->any())
        <div class="alert alert-danger rounded-3 shadow-sm mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tableau des Professeurs -->
    <div class="card border border-light-subtle rounded-3 shadow-sm bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="ps-4">N°</th>
                        <th>Nom & Prénom</th>
                        <th>Adresse Email</th>
                        <th>Téléphone</th>
                        <th>Examens Créés</th>
                        <th width="15%" class="text-end pe-4">Date d'inscription</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($professeurs as $index => $prof)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 35px; height: 35px; font-size: 14px;">
                                        {{ strtoupper(substr($prof->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark text-uppercase">{{ $prof->name }}</span> 
                                        <span class="text-secondary">{{ $prof->prenom }}</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="text-dark">{{ $prof->email }}</span></td>
                            <td>
                                <span class="text-muted font-monospace">{{ $prof->telephone ?? 'Non renseigné' }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1">
                                    📝 {{ $prof->exams->count() }} épreuve(s)
                                </span>
                            </td>
                            <td class="text-end pe-4 text-muted small">
                                {{ $prof->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <span class="fs-2 d-block mb-2">👨‍🏫</span>
                                Aucun professeur n'est inscrit dans le système pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL DE CRÉATION MANUELLE DE PROFESSEUR   -->
<!-- ========================================== -->
<div class="modal fade" id="addProfesseurModal" tabindex="-1" aria-labelledby="addProfesseurModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="modal-title fw-bold text-dark" id="addProfesseurModalLabel">Enregistrer un nouvel enseignant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('Professeurs.store') }}" method="POST" class="p-4 pt-2">
                @csrf
                <div class="modal-body p-0 mb-4">
                    <div class="mb-3">
                        <label for="modal_prenom" class="form-label fw-bold small text-secondary">Prénom <span class="text-danger">*</span></label>
                        <input type="text" name="prenom" id="modal_prenom" class="form-control rounded-3" value="{{ old('prenom') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="modal_name" class="form-label fw-bold small text-secondary">Nom de famille <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="modal_name" class="form-control rounded-3" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="modal_email" class="form-label fw-bold small text-secondary">Adresse Email (Identifiant) <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="modal_email" class="form-control rounded-3" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="modal_telephone" class="form-label fw-bold small text-secondary">Numéro de téléphone <span class="text-danger">*</span></label>
                        <input type="text" name="telephone" id="modal_telephone" class="form-control rounded-3" value="{{ old('telephone') }}" required>
                    </div>
                    
                    <p class="text-muted small mb-0 mt-3">💡 Par défaut, le mot de passe provisoire sécurisé affecté au compte sera : <strong>Prof@isi2026!</strong></p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light border flex-grow-1 fw-bold rounded-3" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success flex-grow-1 fw-bold rounded-3">Créer le compte prof</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
