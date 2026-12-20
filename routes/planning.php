<?php

use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/disponibilite', [ReservationController::class, 'formulaire']);
    Route::post('/disponibilite', [ReservationController::class, 'verifier']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::get('/mes-reservations', [ReservationController::class, 'index']);
Route::post('/annuler-reservation', [ReservationController::class, 'annuler']);
});