@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Page Médecin</h2>

    <!-- Section des rendez-vous -->
    <h3>La liste des rendez-vous</h3>
    @if ($rendezvous->isEmpty())
        <p>Aucun rendez-vous disponible.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom du Patient</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rendezvous as $rdv)
                    <tr>
                        <td>{{ $rdv->id }}</td>
                        <td>{{ $rdv->patient->name ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($rdv->date)->format('d-m-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($rdv->heure)->format('H:i') }}</td>
                        <td>{{ $rdv->motif }}</td>
                        <td>{{ $rdv->status }}</td>
                        <td>
                            <!-- Bouton Confirmer -->
                            <form action="{{ route('rendezvous.confirm', $rdv->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-success btn-sm">Confirmer</button>
                            </form>

                            <!-- Bouton Annuler -->
                            <form action="{{ route('rendezvous.destroy', $rdv->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Annuler</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <hr>

    <!-- Section des créneaux -->
    <h3>Mes Créneaux</h3>
    <form id="mes-creneaux-form" action="{{ route('medecin.slots.store') }}" method="POST">
        @csrf
        <div>
            <label>Date :</label>
            <input type="date" name="date" required>
        </div>
        <div>
            <label>Heure de début :</label>
            <input type="time" name="start_time" required>
        </div>
        <div>
            <label>Heure de fin :</label>
            <input type="time" name="end_time" required>
        </div>
        <button type="submit">Ajouter un créneau</button>
    </form>

    <h3>Liste des Créneaux</h3>
    <ul id="liste-creneaux">
        @foreach ($slots as $slot)
            <li>{{ $slot->date }} : {{ $slot->start_time }} - {{ $slot->end_time }}
                <form action="{{ route('medecin.slots.destroy', $slot->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            </li>
        @endforeach
    </ul>
</div>
@endsection
