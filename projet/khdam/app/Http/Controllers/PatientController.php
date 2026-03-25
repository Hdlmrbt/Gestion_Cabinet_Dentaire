<?php

namespace App\Http\Controllers;

use App\Models\RendezVous; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;


class PatientController extends Controller
{
    public function show($id)
{
    // Récupère le patient avec l'ID donné
    $patient = User::findOrFail($id);
    return view('patient.show', compact('patient'));
}


public function index()
{
    // Récupérer tous les rendez-vous du patient connecté
    $rendezvous = RendezVous::where('patient_id', auth()->user()->id)->get();
    // Récupérer les notifications 
    $notifications = auth()->user()->unreadNotifications;

    return view('patient.dashboard', compact('rendezvous', 'notifications'));
}

// Modifie rdv
    public function editRendezvous($id)
{
    // Récupère les informations du rendez-vous
    $rendezvous = RendezVous::find($id);
    if ($rendezvous) {
        return view('rendezvous.edit', compact('rendezvous'));
    }
    return redirect()->route('patient.dashboard')->with('error', 'Rendez-vous introuvable');
}

}
