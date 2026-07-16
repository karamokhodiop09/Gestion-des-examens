@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Formulaire d'ajout -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Ajouter une Filière</div>
            <div class="card-body">
                <form action="{{ route('Filieres.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nom de la filière</label>
                        <input type="text" name="nom" class="form-control" placeholder="Ex: Informatique" required>
                    </div>
                     @if(Auth::user()->role === 'admin')
                                         <button type="submit" class="btn btn-success w-100">Enregistrer</button>

                                    <!-- <a href="" class="btn btn-outline-success btn-sm w-100">
                                        Commencer l'épreuve
                                    </a> -->
                                @else
                                    <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                        Aperçu (Etudiants)
                                    </button>
                                @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Liste des filières -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-center fs-1 text-lowercase">Liste des Filières</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr style="background: black;">
                            <th><strong>Nom</strong></th>
                            <th class="text-end"></trong>Actions</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($filieres as $filiere)
                        <tr>
                            <td><strong>{{ $filiere->nom }}</strong></td>
                            <td class="text-end">
                                <form action="{{ route('Filieres.destroy', $filiere->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                     @if(Auth::user()->role === 'admin')
                                     <button class="btn btn-sm btn-danger">Supprimer</button>
                                @else
                                    <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                        Suprimer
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
