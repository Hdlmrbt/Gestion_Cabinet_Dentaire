<?php


namespace App\Http\Controllers;

use App\Models\User;  // Assurez-vous que User est importé
use App\Models\RendezVous; // Ajoutez l'importation de RendezVous
use App\Models\TimeSlot; // Importation de TimeSlot
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SecretaireController extends Controller
{
   
    public function index()
    {
        $patients = User::where('type', 'patient')->get();
        $timeslots = TimeSlot::with('doctor')->get();
        $rendezVous = RendezVous::with('patient')->get();

        // Retourne la vue avec les données des patients, créneaux et rendez-vous
        return view('secretaire.index', compact('patients', 'timeslots', 'rendezVous'));
    }

     // Supprime un patient
     public function destroy($id)
{
    $patient = User::find($id);
    // Si le patient existe, on supprime d'abord ses rendez-vous
    if ($patient) {
        // Supprimer les rendez-vous associés
        RendezVous::where('patient_id', $id)->delete();
        // Ensuite, on supprime le patient
        $patient->delete();

        return redirect()->route('secretaire.index')->with('success', 'Patient supprimé avec succès.');
    }
    return redirect()->route('secretaire.index')->with('error', 'Patient non trouvé.');
}

    public function create()
    {
        // Afficher la vue pour ajouter un patient
        return view('secretaire.create');
    }
    public function store(Request $request)
{
    // Validation des données du formulaire (pas besoin de valider 'type' ici)
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
    ]);

    // Créer un nouveau patient avec 'patient' comme type par défaut
    $patient = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'type' => 'patient',  // Le type est défini à 'patient' par défaut
    ]);
    return redirect()->route('secretaire.index')->with('success', 'Patient ajouté avec succès.');
}

}

