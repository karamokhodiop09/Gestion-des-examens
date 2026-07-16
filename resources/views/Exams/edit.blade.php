@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Modifier l'examen : {{ $exam->titre }}</h4>
            </div>
            <div class="card-body">
                
                <form action="{{ route('Exams.update', $exam->id) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Indispensable pour la modification dans Laravel --}}

                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre de l'examen</label>
                        <input type="text" name="titre" class="form-control" value="{{ $exam->titre }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $exam->description }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_examen" class="form-label">Date et heure</label>
                            {{-- On formate la date pour qu'elle soit compatible avec le calendrier HTML --}}
                            <input type="datetime-local" name="date_examen" class="form-control" 
                                   value="{{ date('Y-m-d\TH:i', strtotime($exam->date_examen)) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="duree" class="form-label">Durée (en minutes)</label>
                            <input type="number" name="duree" class="form-control" value="{{ $exam->duree }}" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('Exams.index') }}" class="btn btn-secondary px-5 shadow-lg rounded-pill py-2 fw-bold">Annuler</a>
                        <button type="submit" class="btn btn-warning text-white px-5 shadow-lg rounded-pill py-2 fw-bold">Mettre à jour l'examen</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
