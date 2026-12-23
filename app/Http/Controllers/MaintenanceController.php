<?php

namespace App\Http\Controllers;

use App\Application\BloquerMaintenance;
use App\Application\ListerMaintenances;
use App\Application\ModifierMaintenance;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    public function index()
    {
        // Provisoire : la liste des salles viendra du catalogue de ton amie.
        $salles = DB::table('rooms')->where('is_active', 1)->orderBy('name')->get();

        return view('admin.maintenance', ['salles' => $salles]);
    }

    public function bloquer(Request $request, BloquerMaintenance $action)
    {
        $u = $request->user();

        $resultat = $action->executer(
            (int) $u->id,
            $u->role,
            (int) $request->input('salle'),
            (string) $request->input('date'),
            (string) $request->input('debut'),
            (string) $request->input('fin'),
            (string) $request->input('motif'),
            new DateTimeImmutable()
        );

        return redirect('/admin/maintenance')->withInput()->with('resultat', $resultat);
    }

    public function liste(Request $request, ListerMaintenances $action)
    {
        $liste = $action->executer($request->user()->role, new DateTimeImmutable());

        return view('admin.maintenances', ['liste' => $liste]);
    }

    public function modifier(Request $request, ModifierMaintenance $action)
    {
        $resultat = $action->executer(
            $request->user()->role,
            (int) $request->input('id'),
            (string) $request->input('operation'),
            new DateTimeImmutable()
        );

        return redirect('/admin/maintenances')->with('resultat', $resultat);
    }
}