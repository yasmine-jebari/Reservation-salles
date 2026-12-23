<?php

namespace App\Http\Controllers;

use App\Application\CreerReservation;
use App\Application\VerifierDisponibilite;
use DateTimeImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Application\AnnulerReservation;
use App\Application\ListerMesReservations;

class ReservationController extends Controller
{
    public function formulaire()
    {
        // Provisoire : la liste des salles viendra du catalogue de ton amie.
        $salles = DB::table('rooms')->where('is_active', 1)->orderBy('name')->get();

        return view('reservations.form', ['salles' => $salles]);
    }

    public function verifier(Request $request, VerifierDisponibilite $action)
    {
        $reponse = $action->executer(
            (int) $request->input('salle'),
            trim((string) $request->input('date')),
            trim((string) $request->input('debut')),
            trim((string) $request->input('fin')),
            new DateTimeImmutable()
        );

        return redirect('/disponibilite')->withInput()->with('resultat', $reponse);
    }

    public function store(Request $request, CreerReservation $action)
    {
        $reponse = $action->executer(
            (int) $request->user()->id,
            (int) $request->input('salle'),
            trim((string) $request->input('date')),
            trim((string) $request->input('debut')),
            trim((string) $request->input('fin')),
            new DateTimeImmutable()
        );
        

        return redirect('/disponibilite')->withInput()->with('resultat', [
            'libre'   => $reponse['reussi'],
            'message' => $reponse['message'],
        ]);

    }
        public function index(Request $request, ListerMesReservations $action)
    {
        $liste = $action->executer((int) $request->user()->id, new DateTimeImmutable());

        return view('reservations.index', [
            'aVenir'  => $liste['a_venir'],
            'passees' => $liste['passees'],
        ]);
    }

    public function annuler(Request $request, AnnulerReservation $action)
    {
        $reponse = $action->executer(
            (int) $request->user()->id,
            (int) $request->input('id'),
            new DateTimeImmutable()
        );

        return redirect('/mes-reservations')->with('resultat', [
            'ok'      => $reponse['reussi'],
            'message' => $reponse['message'],
        ]);
    }
}