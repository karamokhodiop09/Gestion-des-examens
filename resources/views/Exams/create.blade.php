@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 600px;">
    <div class="card shadow-sm border border-light-subtle rounded-3 p-4 bg-white">
        <h2 class="fw-bold mb-4 text-dark fs-3">📝 Créer un nouvel Examen</h2>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('Exams.store') }}" method="POST">
            @csrf

            {{-- Champ Titre --}}
            <div class="mb-3">
                <label for="titre" class="form-label fw-bold small text-secondary">Titre de l'épreuve</label>
                <input type="text" name="titre" id="titre" class="form-control rounded-2" value="{{ old('titre') }}" required placeholder="Ex: Examen Final">
            </div>

            {{-- Champ Date d'examen --}}
            <div class="mb-3">
                <label for="date_examen" class="form-label fw-bold small text-secondary">Date de l'épreuve</label>
                <input type="date" name="date_examen" id="date_examen" class="form-control rounded-2" value="{{ old('date_examen') }}" required>
            </div>

            {{-- Champ Durée --}}
            <div class="mb-3">
                <label for="duree" class="form-label fw-bold small text-secondary">Durée (en minutes)</label>
                <input type="number" name="duree" id="duree" class="form-control rounded-2" value="{{ old('duree') }}" required placeholder="Ex: 90">
            </div>

            {{-- Champ Description (Optionnel) --}}
            <div class="mb-3">
                <label for="description" class="form-label fw-bold small text-secondary">Description / Consignes</label>
                <textarea name="description" id="description" class="form-control rounded-2" rows="2" placeholder="Consignes de l'examen...">{{ old('description') }}</textarea>
            </div>

            {{-- Menu Déroulant : Sélection du Cours --}}
            <div class="mb-3">
                <label for="cours_id" class="form-label fw-bold small text-secondary">Sélectionner le Cours</label>
                <select name="cours_id" id="cours_id" class="form-select rounded-2" required>
                    <option value="">-- Choisir le cours --</option>
                    @foreach($cours as $item)
                        <option value="{{ $item->id }}" data-salle="{{ $item->salle_id }}" {{ old('cours_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Menu Déroulant : Sélection du Professeur --}}
            <div class="mb-4">
                <label for="user_id" class="form-label fw-bold small text-secondary">Professeur responsable</label>
                <select name="user_id" id="user_id" class="form-select rounded-2" required>
                    <option value="">-- Sélectionner l'enseignant --</option>
                    @foreach($professeurs as $prof)
                        <option value="{{ $prof->id }}" {{ old('user_id') == $prof->id ? 'selected' : '' }}>
                            👨‍🏫 {{ strtoupper($prof->name) }} {{ $prof->prenom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Champ caché automatisé pour la salle --}}
            <input type="hidden" name="salle_id" id="salle_id" value="{{ old('salle_id') }}">

            <div class="d-flex gap-2 pt-2">
                <a href="{{ route('Exams.index') }}" class="btn btn-light border flex-grow-1 fw-bold rounded-2">Annuler</a>
                <button type="submit" class="btn btn-primary flex-grow-1 fw-bold rounded-2">Créer l'examen</button>
            </div>
        </form>
    </div>
</div>

{{-- SCRIPT : Assignation automatique de la salle --}}
<script>
document.getElementById('cours_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const defaultSalleId = selectedOption.getAttribute('data-salle');
    document.getElementById('salle_id').value = defaultSalleId ? defaultSalleId : '';
});
</script>
@endsection
