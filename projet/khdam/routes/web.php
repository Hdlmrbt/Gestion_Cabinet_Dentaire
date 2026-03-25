<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController; // Importation du contrôleur patient
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\RendezvousController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\SecretaireController;

Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {

    // Espace Patient (sera accessible seulement aux patients)
    Route::get('/patient/dashboard', [PatientController::class, 'index'])->name('patient.dashboard');
});
// Afficher le formulaire de rendez-vous et les rendez-vous existants
Route::get('/rendezvous/create', [RendezvousController::class, 'create'])->name('rendezvous.create');

// Soumettre le formulaire de rendez-vous
Route::post('/rendezvous/store', [RendezvousController::class, 'store'])->name('rendezvous.store');

// Modifier un rendez-vous (en ajoutant une méthode edit)
Route::get('/rendezvous/{id}/edit', [RendezvousController::class, 'edit'])->name('rendezvous.edit');
Route::put('/rendezvous/{id}', [RendezvousController::class, 'update'])->name('rendezvous.update');

// Supprimer un rendez-vous
Route::delete('/rendezvous/{rendezvous}', [RendezvousController::class, 'destroy'])->name('rendezvous.destroy');
// Route pour confirmer un rendez-vous
Route::put('/rendezvous/{id}/confirm', [RendezvousController::class, 'confirm'])->name('rendezvous.confirm');
// Route pour supprimer un rendez-vous
Route::delete('/rendezvous/{id}', [RendezvousController::class, 'destroy'])->name('rendezvous.destroy');
Route::patch('/rendezvous/{id}/confirm', [RendezvousController::class, 'confirm'])->name('rendezvous.confirm');



Route::middleware('auth')->group(function () {
    Route::get('/medecin', [MedecinController::class, 'page'])->name('medecin.page');
    
    // Ajouter un créneau
    Route::post('/medecin/slots', [MedecinController::class, 'store'])->name('medecin.slots.store');
    
    // Supprimer un créneau
    Route::delete('/medecin/slots/{id}', [MedecinController::class, 'destroy'])->name('medecin.slots.destroy');
});
// routes/web.php

Route::get('/secretaire', [SecretaireController::class, 'index'])->name('secretaire.index');
Route::get('/patient/{id}', [PatientController::class, 'show'])->name('patient.show');
Route::delete('/secretaire/patient/{id}', [SecretaireController::class, 'destroy'])->name('secretaire.delete');
// Afficher le formulaire pour ajouter un patient
Route::get('secretaire/create', [SecretaireController::class, 'create'])->name('secretaire.create');

// Traiter l'ajout d'un patient
Route::post('secretaire', [SecretaireController::class, 'store'])->name('secretaire.store');






// Inclure les routes d'authentification générées par Laravel
require __DIR__.'/auth.php';
