@extends('layouts.app')

@section('content')
    <h1>Page du Patient</h1>

    <!-- Notification Flash -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Section des notifications -->
    <div class="notifications-section my-5 p-4 border rounded shadow-sm">
        <h2>Mes Notifications</h2>
        @if ($notifications->isEmpty())
            <p>Aucune notification.</p>
        @else
            <ul class="list-group">
                @foreach ($notifications as $notification)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $notification->data['message'] }}</span>
                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <hr>

    

    <!-- Modal pour le formulaire de rendez-vous -->
    <div class="modal fade" id="rendezvousModal" tabindex="-1" aria-labelledby="rendezvousModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rendezvousModalLabel">Prendre un rendez-vous</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="rendezvous-form" action="{{ route('rendezvous.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" required>
                        </div>
                        <div class="mb-3">
                            <label for="heure" class="form-label">Heure</label>
                            <input type="time" class="form-control" id="heure" name="heure" required>
                        </div>
                        <div class="mb-3">
                            <label for="motif" class="form-label">Motif de consultation</label>
                            <select class="form-select" id="motif" name="motif" required>
                                <option value="consultation générale">Consultation générale</option>
                                <option value="suivi médical">Suivi médical</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Affichage des rendez-vous existants -->
    <h2>Voir mes rendez-vous</h2>
    @if ($rendezvous->isEmpty())
        <p>Vous n'avez pas encore de rendez-vous.</p>
    @else
        <table class="table">
            <thead>
                <tr>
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
                        <td>{{ \Carbon\Carbon::parse($rdv->date)->format('d-m-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($rdv->heure)->format('H:i') }}</td>
                        <td>{{ $rdv->motif }}</td>
                        <td>
                            @if ($rdv->status === 'confirmé')
                                <span class="badge bg-success">Confirmé</span>
                            @elseif ($rdv->status === 'en attente')
                                <span class="badge bg-warning">En attente</span>
                            @else
                                <span class="badge bg-danger">Annulé</span>
                            @endif
                        </td>
                        <td>
                            <!-- Bouton Modifier -->
                            <a href="{{ route('rendezvous.edit', $rdv->id) }}" class="btn btn-warning btn-sm">
                                Modifier
                            </a>
                            
                            <!-- Bouton Annuler -->
                            <form action="{{ route('rendezvous.destroy', $rdv->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Annuler
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
