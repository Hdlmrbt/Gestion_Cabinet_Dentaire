@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Mes Rendez-vous</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Patient</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Motif</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rendezVous as $rdv)
                <tr>
                    <td>{{ $rdv->patient->name }}</td>
                    <td>{{ $rdv->date }}</td>
                    <td>{{ $rdv->heure }}</td>
                    <td>{{ $rdv->motif }}</td>
                    <td>{{ ucfirst($rdv->statut) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
