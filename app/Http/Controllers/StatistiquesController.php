<?php

namespace App\Http\Controllers;

use App\Application\CalculerGraphiques;
use App\Application\CalculerKpis;
use App\Application\CalculerTauxOccupation;
use App\Application\ClassementSalles;
use App\Infrastructure\LaravelClassementStore;
use Illuminate\Http\Request;

class StatistiquesController extends Controller
{
    public function index(
        Request $request,
        CalculerTauxOccupation $action,
        CalculerKpis $calculerKpis,
        CalculerGraphiques $calculerGraphiques
    ) {
        // Période par défaut : aujourd'hui de 08:00 à 18:00
        $du = (string) $request->query('du', date('Y-m-d') . 'T08:00');
        $au = (string) $request->query('au', date('Y-m-d') . 'T18:00');

        $role = $request->user()->role;

        $taux = $action->executer($role, $du, $au);

        $classement = (new ClassementSalles(new LaravelClassementStore()))
            ->executer($role, $du, $au);

        $kpis = $calculerKpis->executer($role, new \DateTimeImmutable());
        $graphiques = $calculerGraphiques->executer($role, new \DateTimeImmutable());

        return view('admin.statistiques', compact('taux', 'du', 'au', 'classement', 'kpis', 'graphiques'));
    }
}