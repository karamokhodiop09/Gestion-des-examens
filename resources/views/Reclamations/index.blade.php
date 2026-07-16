@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- Formulaire de réclamation -->
    <div class="col-md-4">
        <div class="card shadow-sm border border-light-subtle rounded-3 p-4 bg-white">
            <h4 class="fw-bold text-dark mb-3">Ouvrir un litige</h4>
            <form action="{{ route('Reclamations.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Sélectionner l'examen</label>
                    <select name="exam_id" class="form-select rounded-3" required>
                        <option value="">-- Choisir l'épreuve --</option>
                        @foreach($exams as $exam)
                            <option value="{{ $exam->id }}">{{ $exam->titre }} ({{ $exam->cours->nom ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Explication / Justification</label>
                    <textarea name="message" class="form-control rounded-3" rows="5" placeholder="Expliquez ici pourquoi la note saisie ne correspond pas..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold rounded-3">Envoyer la demande</button>
            </form>
        </div>
    </div>

    <!-- Historique des réclamations -->
    <div class="col-md-8">
        <div class="card shadow-sm border border-light-subtle rounded-3 p-4 bg-white">
            <h4 class="fw-bold text-dark mb-4">Mes Réclamations</h4>
            @forelse($reclamations as $rec)
                <div class="p-3 mb-3 border rounded-3 bg-light-subtle">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark">{{ $rec->exam->titre }}</span>
                        @if($rec->status === 'en_attente')
                            <span class="badge bg-warning text-dark">En attente</span>
                        @elseif($rec->status === 'traite')
                            <span class="badge bg-success">Validé / Traité</span>
                        @else
                            <span class="badge bg-danger">Rejeté</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark">{{ $rec->exam->titre }}</span>
                        
                        <!-- AFFICHAGE DE LA NOTE CONTESTÉE -->
                        @if($rec->noteContestee)
                            <span class="badge bg-danger-subtle text-danger border fw-bold px-2 py-1">Note actuelle : {{ $rec->noteContestee->note }} / 20</span>
                        @else
                            <span class="badge bg-light text-muted border px-2 py-1 small">Pas de note saisie</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-2"><strong>Mon message :</strong> {{ $rec->message }}</p>
                    @if($rec->reponse_professeur)
                        <div class="p-2 mt-2 bg-white border-start border-primary border-3 rounded text-dark small">
                            👨‍🏫 <strong>Réponse du Professeur :</strong> {{ $rec->reponse_professeur }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-muted text-center py-4">Aucun litige ouvert pour le moment.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
