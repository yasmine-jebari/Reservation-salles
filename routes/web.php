<?php

use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\CatalogueController;

Route::redirect('/', '/accueil');
Route::get('/accueil', [AccueilController::class, 'index'])->middleware('auth');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [ConnexionController::class, 'formulaire'])->name('login');
    Route::post('/connexion', [ConnexionController::class, 'connecter']);

    // Personne A : inscription
    Route::get('/inscription', [InscriptionController::class, 'formulaire']);
    Route::post('/inscription', [InscriptionController::class, 'inscrire']);
});

Route::post('/deconnexion', [ConnexionController::class, 'deconnecter'])->middleware('auth');

// Personne A : profil
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'formulaire']);
    Route::post('/profil', [ProfilController::class, 'modifier']);
    Route::get('/salles', [CatalogueController::class, 'index']);
});

// Routes de la partie planning (Personne B)
require __DIR__ . '/planning.php';