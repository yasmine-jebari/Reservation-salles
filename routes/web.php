<?php

use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\AdminSalleController;
use App\Http\Controllers\AdminUtilisateurController;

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
// Personne A : gestion des salles (administrateur)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin-salles', [AdminSalleController::class, 'index']);
    Route::post('/admin-salles', [AdminSalleController::class, 'creer']);
    Route::get('/admin-salles/{id}/modifier', [AdminSalleController::class, 'formulaire'])->whereNumber('id');
    Route::post('/admin-salles/{id}/modifier', [AdminSalleController::class, 'modifier'])->whereNumber('id');
    Route::post('/admin-salles/{id}/activation', [AdminSalleController::class, 'activation'])->whereNumber('id');
    Route::get('/admin-utilisateurs', [AdminUtilisateurController::class, 'index']);
});
// Routes de la partie planning (Personne B)
require __DIR__ . '/planning.php';