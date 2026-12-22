<?php

use App\Http\Controllers\ConnexionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccueilController;

Route::redirect('/', '/accueil');
Route::get('/accueil', [AccueilController::class, 'index'])->middleware('auth');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [ConnexionController::class, 'formulaire'])->name('login');
    Route::post('/connexion', [ConnexionController::class, 'connecter']);
});

Route::post('/deconnexion', [ConnexionController::class, 'deconnecter'])->middleware('auth');

// Routes de la partie planning (Personne B)
require __DIR__ . '/planning.php';