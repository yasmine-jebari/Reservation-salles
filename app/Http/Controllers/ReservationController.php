<?php

namespace App\Http\Controllers;

use App\Application\AnnulerReservation;
use App\Application\ConsulterCatalogue;
use App\Application\CreerReservation;
use App\Application\ListerMesReservations;
use App\Application\VerifierDisponibilite;
use App\Infrastructure\LaravelCatalogueStore;
use DateTimeImmutable;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function formulaire()
    {
        // Catalogue : seules les salles actives peuvent être réservées.
        $catalogue = (new ConsulterCatalogue(new LaravelCatalogueStore()))->executer([]);
        $salles = collect($catalogue['salles'])->map(fn ($salle) => (object) $salle);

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