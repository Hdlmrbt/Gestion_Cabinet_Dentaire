@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Éditer le rendez-vous</h2>

    <!-- Afficher les erreurs de validation -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulaire d'édition -->
    <form action="{{ route('rendezvous.update', $rendezvous->id) }}" method="POST">
        @csrf
        @method('PATCH') <!-- Méthode HTTP pour une mise à jour -->

        <div class="mb-3">
            <label for="date" class="form-label">Date du rendez-vous</label>
            <input type="date" name="date" id="date" class="form-control" value="{{ old('date', $rendezvous->date) }}" required>
        </div>

        <div class="mb-3">
            <label for="time" class="form-label">Heure du rendez-vous</label>
            <input type="time" name="time" id="time" class="form-control" value="{{ old('time', $rendezvous->time) }}" required>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea name="notes" id="notes" class="form-control">{{ old('notes', $rendezvous->notes) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('patient.dashboard') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
