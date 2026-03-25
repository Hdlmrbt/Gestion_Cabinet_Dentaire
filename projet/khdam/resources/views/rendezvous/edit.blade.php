@extends('layouts.app')

@section('content')
<h1>Modifier un rendez-vous</h1>

<form action="{{ route('rendezvous.update', $rendezvous->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="date" class="form-label">Date</label>
        <input type="date" class="form-control" id="date" name="date" value="{{ $rendezvous->date }}" required>
    </div>
    <div class="mb-3">
        <label for="heure" class="form-label">Heure</label>
        <input type="time" class="form-control" id="heure" name="heure" value="{{ $rendezvous->heure }}" required>
    </div>
    <div class="mb-3">
        <label for="motif" class="form-label">Motif de consultation</label>
        <select class="form-select" id="motif" name="motif" required>
            <option value="consultation générale" {{ $rendezvous->motif == 'consultation générale' ? 'selected' : '' }}>Consultation générale</option>
            <option value="suivi médical" {{ $rendezvous->motif == 'suivi médical' ? 'selected' : '' }}>Suivi médical</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Mettre à jour</button>
</form>
@endsection
