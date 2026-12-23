<?php

namespace App\Http\Controllers;

use App\Application\ListerToutesReservations;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReservationController extends Controller
{
    public function liste(Request $request, ListerToutesReservations $action)
    {
        $resultat = $action->executer(
            $request->user()->role,
            $request->query(),
            new DateTimeImmutable()
        );

        // Provisoire : la liste des salles viendra du catalogue de ton amie.
        $salles = DB::table('rooms')->orderBy('name')->get();

        return view('admin.reservations', [
            'reservations' => $resultat['reservations'],
            'filtres'      => $resultat['filtres'],
            'salles'       => $salles,
        ]);
    }
}