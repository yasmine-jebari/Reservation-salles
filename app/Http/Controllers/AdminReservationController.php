<?php

namespace App\Http\Controllers;

use App\Application\GererSalles;
use App\Application\ListerToutesReservations;
use App\Infrastructure\LaravelGestionSallesStore;
use DateTimeImmutable;
use Illuminate\Http\Request;

class AdminReservationController extends Controller
{
    public function liste(Request $request, ListerToutesReservations $action)
    {
        $role = $request->user()->role;

        $resultat = $action->executer(
            $role,
            $request->query(),
            new DateTimeImmutable()
        );

        // Catalogue : toutes les salles (actives ou non), pour retrouver les anciennes réservations.
        $gestion = (new GererSalles(new LaravelGestionSallesStore()))->lister($role);
        $salles = collect($gestion['salles'])
            ->map(fn ($salle) => (object) $salle)
            ->sortBy('name')
            ->values();

        return view('admin.reservations', [
            'reservations' => $resultat['reservations'],
            'filtres'      => $resultat['filtres'],
            'salles'       => $salles,
        ]);
    }
}