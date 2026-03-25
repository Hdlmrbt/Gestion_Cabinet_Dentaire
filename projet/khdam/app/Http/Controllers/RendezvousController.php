<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rendezvous;
use App\Models\User;
use App\Notifications\RendezvousConfirmed;

class RendezvousController extends Controller
{
    public function create()
    {
        // Récupère les rendez-vous du patient connecté
        $rendezvous = Rendezvous::where('patient_id', auth()->user()->id)->get();

        // Retourne la vue avec les rendez-vous récupérés
        return view('rendezvous.create', compact('rendezvous'));
    }

    public function store(Request $request)
{
    // Validation des données
    $validated = $request->validate([
        'date' => 'required|date',
        'heure' => 'required|date_format:H:i',
        'motif' => 'required|string|max:255',
    ]);

    // Création du rendez-vous dans la base de données
    $rendezvous = new Rendezvous();
    $rendezvous->patient_id = auth()->user()->id; // Assurez-vous que l'utilisateur est connecté
    $rendezvous->date = $validated['date'];
    $rendezvous->heure = $validated['heure'];
    $rendezvous->motif = $validated['motif'];
    $rendezvous->status = 'en attente'; 
    $rendezvous->save();
    if ($request->ajax()) {
        return response()->json(['success' => true, 'message' => 'Rendez-vous ajouté avec succès.']);
    }
    return redirect()->route('patient.dashboard');
}


    public function edit($id)
    {
        $rendezvous = Rendezvous::findOrFail($id);
        return view('rendezvous.edit', compact('rendezvous'));
    }

    public function update(Request $request, $id)
    {
        $rendezvous = Rendezvous::findOrFail($id);
    
        // Validation des champs
        $request->validate([
            'date' => 'required|date',
            'heure' => 'required|date_format:H:i',
            'motif' => 'required|string',
        ]);
    
        // Mise à jour des informations
        $rendezvous->update([
            'date' => $request->date,
            'heure' => $request->heure,
            'motif' => $request->motif,
        ]);
    
        return redirect()->route('patient.dashboard')->with('success', 'Rendez-vous mis à jour avec succès.');
    }

    public function destroy($id)
{
    $rendezvous = Rendezvous::findOrFail($id);
    $rendezvous->delete();
    return redirect()->back()->with('success', 'Rendez-vous supprimé avec succès.');
}


    //  confirmer un rendez-vous
    public function confirm($id)
    {
        $rendezvous = Rendezvous::findOrFail($id);
    
        // Mettre à jour le statut du rendez-vous
        $rendezvous->status = 'confirmé';
        $rendezvous->save();
    
        // Récupérer le patient associé au rendez-vous
        $patient = User::findOrFail($rendezvous->patient_id);
        $patient->notify(new RendezvousConfirmed($rendezvous));
        return redirect()->back()->with('success', 'Rendez-vous confirmé avec succès. Une notification a été envoyée au patient.');    }
}
   