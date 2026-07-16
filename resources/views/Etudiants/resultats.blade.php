@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <h2  class="fw-bold text-center fs-1 text-uppercase">Liste des Résultats</h2>
        <div>
            <button onclick="window.print()" class="btn btn-primary shadow-sm">Imprimer / PDF</button>
            <span class="badge bg-secondary p-2 ms-2">Filière : {{ $user->filiere->nom ?? 'Général' }}</span>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">N°</th>
                        <th>Matière / Cours</th>
                        <th>Examen</th>
                        <th>Note Finale</th>
                        <th>Mention</th>
                        <th>Décision</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $index => $exam)
                        @php
                            // Récupération de la note chargée par la relation directe
                            $studentAnswer = $exam->answers->first();
                            $noteSur20 = $studentAnswer ? $studentAnswer->note : null;

                            // Calcul des mentions conditionnelles
                            if ($noteSur20 !== null) {
                                if ($noteSur20 >= 16) { $mention = 'Très Bien'; $mentionClass = 'bg-success text-white'; }
                                elseif ($noteSur20 >= 14) { $mention = 'Bien'; $mentionClass = 'bg-info text-dark'; }
                                elseif ($noteSur20 >= 12) { $mention = 'Assez Bien'; $mentionClass = 'bg-warning text-dark'; }
                                elseif ($noteSur20 >= 10) { $mention = 'Passable'; $mentionClass = 'bg-light text-dark border'; }
                                else { $mention = 'Insuffisant'; $mentionClass = 'bg-danger text-white'; }

                                $decision = $noteSur20 >= 10 ? 'Admis' : 'Ajourné';
                                $decisionClass = $noteSur20 >= 10 ? 'text-success fw-bold' : 'text-danger fw-bold';
                            } else {
                                $mention = 'En attente'; $mentionClass = 'bg-secondary text-white';
                                $decision = 'Non délibéré'; $decisionClass = 'text-muted italic';
                            }
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $exam->cours->nom ?? 'Matière' }}</strong></td>
                            <td>{{ $exam->titre }}</td>
                            <td>
                                @if($noteSur20 !== null)
                                    <span class="fs-5 fw-bold">{{ number_format($noteSur20, 2) }}</span> <span class="text-muted">/ 20</span>
                                @else
                                    <span class="text-muted small">Pas encore noté</span>
                                @endif
                            </td>
                            <td><span class="badge {{ $mentionClass }}">{{ $mention }}</span></td>
                            <td class="{{ $decisionClass }}">{{ $decision }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Aucun examen n'est programmé pour votre filière.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
