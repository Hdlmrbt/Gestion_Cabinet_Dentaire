<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index() {
        $rendezVous = Appointment::where('medecin_id', auth()->id())->get();
        return view('medecin.rendezvous', compact('rendezVous'));
    }
    public function gestionHoraires() {
        $horaires = Schedule::where('medecin_id', auth()->id())->get();
        return view('medecin.horaires', compact('horaires'));
    }
    
    public function ajouterHoraire(Request $request) {
        $request->validate([
            'jour' => 'required',
            'heure_debut' => 'required',
            'heure_fin' => 'required',
        ]);
    
        Schedule::create([
            'medecin_id' => auth()->id(),
            'jour' => $request->jour,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
        ]);
    
        return redirect()->back()->with('success', 'Horaire ajouté avec succès.');
    }
    
    }
