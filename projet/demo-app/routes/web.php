<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedecinController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'medecin'])->group(function () {
    Route::get('/medecin/rendezvous', [MedecinController::class, 'index'])->name('medecin.rendezvous');
    Route::get('/medecin/horaires', [MedecinController::class, 'gestionHoraires'])->name('medecin.horaires');
    Route::post('/medecin/horaires/ajouter', [MedecinController::class, 'ajouterHoraire'])->name('medecin.horaires.ajouter');
}); // <-- Parenthèse supplémentaire retirée ici

require __DIR__.'/auth.php';
