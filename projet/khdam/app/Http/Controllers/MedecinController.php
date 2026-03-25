<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rendezvous;
use App\Models\TimeSlot;
use Illuminate\Support\Facades\Auth;

class MedecinController extends Controller
{
    // afficher rdv & creneaux
    public function page()
    {
        // Récupère les rdv 
        $rendezvous = Rendezvous::all();
        // Récupère les créneaux 
        $doctorId = auth()->user()->id;
        $slots = TimeSlot::where('doctor_id', $doctorId)->get();

        return view('medecin.page', compact('rendezvous', 'slots'));
    }

    // add creneau
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $doctorId = auth()->user()->id;

        TimeSlot::create([
            'doctor_id' => $doctorId,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_available' => true,
        ]);

        return redirect()->route('medecin.page')->with('success', 'Créneau ajouté.');
    }

    //supprimer un créneau
    public function destroy($id)
    {
        $slot = TimeSlot::findOrFail($id);

        if ($slot->doctor_id !== auth()->user()->id) {
            return redirect()->route('medecin.page')->withErrors('Action non autorisée.');
        }

        $slot->delete();

        return redirect()->route('medecin.page')->with('success', 'Créneau supprimé.');
    }
}