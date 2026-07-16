@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Liste des Examens</h2>
</div>

<div class="mt-4 d-flex justify-content-between align-items-center">
    <a href="{{ route('Exams.create') }}" class="btn btn-primary px-5 shadow-lg rounded-pill py-2 fw-bold">
        + Créer un examen
    </a>
    <a href="{{ url('/examens/saisie-notes') }}" class="btn btn-warning text-dark px-5 shadow-lg rounded-pill py-2 fw-bold">
    Enregistrer les Notes
</a>

</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Titre</th>
                    <th>Date & Heure</th>
                    <th>Matières</th>
                    <th>Durée</th>
                    <th>Actions</th>
                </tr>
            </thead>
                        <tbody>
                @forelse($exams as $exam)
                    <tr>
                        <td><strong>{{ $exam->titre }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($exam->date_examen)->format('d/m/Y H:i') }}</td>
                        <td>{{ $exam->cours->nom ?? 'Aucun cours' }}</td>
                        <td>{{ $exam->duree }} min</td>
                        <td>
                        
                             <a href="{{ route('Exams.edit', $exam->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                            
                            <!-- <a href="#" class="btn btn-sm btn-danger">Supprimer</a> -->
                             <form action="{{ route('Exams.destroy', $exam->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet examen ?')">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            Aucun examen n'a été créé pour le moment.
                        </td>
                    </tr>
                    {{-- SUPPRIMEZ LE BOUTON QUI ETAIT ICI --}}
                @endforelse
            </tbody>


        </table>
    </div>
</div>
@endsection
