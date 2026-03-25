@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des Patients</h1>

    <table class="table">
        <thead>
            <tr>
            <a href="{{ route('secretaire.create') }}" class="btn btn-primary">Ajouter un patient</a>
                <th>Nom</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($patients as $patient)
                <tr>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->email }}</td>
                    <td>
                        <!-- Bouton de suppression -->
                        <form action="{{ route('secretaire.delete', $patient->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce patient ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <!-- Section des créneaux -->
    <h2>Liste des Créneaux Disponibles</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Heure de début</th>
                <th>Heure de fin</th>
                <th>Médecin</th>
                <th>Disponibilité</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($timeslots as $timeslot)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($timeslot->date)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($timeslot->start_time)->format('H:i') }}</td>
                    <td>{{ \Carbon\Carbon::parse($timeslot->end_time)->format('H:i') }}</td>
                    <td>{{ $timeslot->doctor->name ?? 'Non attribué' }}</td>
                    <td>{{ $timeslot->is_available ? 'Oui' : 'Non' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun créneau disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <hr>

    <!-- Section des rendez-vous -->
    <h2>Liste des Rendez-vous</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Patient</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Motif</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rendezVous as $rendezvous)
                <tr>
                    <td>{{ $rendezvous->patient->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($rendezvous->date)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($rendezvous->heure)->format('H:i') }}</td>
                    <td>{{ $rendezvous->motif }}</td>
                    <td>{{ $rendezvous->status }}</td>
                    <td>
                        <!-- Bouton Confirmer -->
                        <form action="{{ route('rendezvous.confirm', $rendezvous->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success btn-sm">Confirmer</button>
                        </form>

                        <!-- Bouton Annuler (avec AJAX) -->
                        <form id="delete-form-{{ $rendezvous->id }}" action="{{ route('rendezvous.destroy', $rendezvous->id) }}" method="POST" style="display:inline;" onsubmit="return false;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm" onclick="annulerRendezvous({{ $rendezvous->id }})">Annuler</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Aucun rendez-vous programmé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Script AJAX pour l'annulation du rendez-vous -->
<script>
    function annulerRendezvous(rendezvousId) {
        // Demande AJAX pour annuler un rendez-vous
        fetch(`/rendezvous/${rendezvousId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Réactualiser la liste des rendez-vous sans recharger la page entière
                location.reload(); // Ou vous pouvez mettre à jour la section des rendez-vous sans recharger toute la page
            } else {
                alert('Une erreur est survenue lors de l\'annulation du rendez-vous.');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Une erreur est survenue.');
        });
    }
</script>

@endsection
