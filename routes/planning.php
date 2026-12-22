<?php

use App\Http\Controllers\CalendrierController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbusController;
use App\Http\Controllers\AdminReservationController;
use App\Http\Controllers\StatistiquesController;

// Pages pour tout utilisateur connecté
Route::middleware('auth')->group(function () {
    Route::get('/disponibilite', [ReservationController::class, 'formulaire']);
    Route::post('/disponibilite', [ReservationController::class, 'verifier']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::get('/mes-reservations', [ReservationController::class, 'index']);
    Route::post('/annuler-reservation', [ReservationController::class, 'annuler']);
});

// Pages réservées à l'administrateur
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/maintenance', [MaintenanceController::class, 'index']);
    Route::post('/maintenance', [MaintenanceController::class, 'bloquer']);
    Route::get('/maintenances', [MaintenanceController::class, 'liste']);
    Route::post('/maintenances', [MaintenanceController::class, 'modifier']);
    Route::get('/calendrier', [CalendrierController::class, 'index']);
        Route::get('/statistiques', [StatistiquesController::class, 'index']);
    Route::get('/reservations', [AdminReservationController::class, 'liste']);
    Route::get('/abus', [AbusController::class, 'index']);
    Route::post('/abus', [AbusController::class, 'reinitialiser']);
    
});