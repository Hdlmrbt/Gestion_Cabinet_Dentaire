@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Gérer mes Créneaux Horaires</h2>
    <form action="{{ route('medecin.horaires.ajouter') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="jour">Jour :</label>
            <select name="jour" class="form-control">
                <option value="Lundi">Lundi</option>
                <option value="Mardi">Mardi</option>
                <option value="Mercredi">Mercredi</option>
                <!-- Autres jours -->
            </select>
        </div>
        <div class="mb-3">
            <label for="heure_debut">Heure Début :</label>
            <input type="time" name="heure_debut" class="form-control">
        </div>
        <div class="mb-3">
            <label for="heure_fin">Heure Fin :</label>
            <input type="time" name="heure_fin" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>

    <h3>Mes Créneaux Actuels</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Jour</th>
                <th>Heure Début</th>
                <th>Heure Fin</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($horaires as $horaire)
                <tr>
                    <td>{{ $horaire->jour }}</td>
                    <td>{{ $horaire->heure_debut }}</td>
                    <td>{{ $horaire->heure_fin }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
