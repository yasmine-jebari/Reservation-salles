<?php

namespace App\Http\Controllers;

use App\Application\CalculerTauxOccupation;
use App\Application\ClassementSalles;
use App\Infrastructure\LaravelClassementStore;
use Illuminate\Http\Request;

class StatistiquesController extends Controller
{
    public function index(Request $request, CalculerTauxOccupation $action)
    {
        // Période par défaut : aujourd'hui de 08:00 à 18:00
        $du = (string) $request->query('du', date('Y-m-d') . 'T08:00');
        $au = (string) $request->query('au', date('Y-m-d') . 'T18:00');

        $taux = $action->executer($request->user()->role, $du, $au);

        $classement = (new ClassementSalles(new LaravelClassementStore()))
            ->executer($request->user()->role, $du, $au);

        return view('admin.statistiques', compact('taux', 'du', 'au', 'classement'));
    }
}