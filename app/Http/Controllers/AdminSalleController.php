<?php

namespace App\Http\Controllers;

use App\Application\GererSalles;
use App\Infrastructure\LaravelGestionSallesStore;
use Illuminate\Http\Request;

class AdminSalleController extends Controller
{
    private function cas(): GererSalles
    {
        return new GererSalles(new LaravelGestionSallesStore());
    }

    public function index(Request $request)
    {
        $role = $request->user()->role;

        $resultat = $this->cas()->lister($role);
        abort_unless($resultat['reussi'], 403, 'Accès refusé');

        return view('admin.salles', [
            'salles'      => $resultat['salles'],
            'equipements' => $this->cas()->listerEquipements($role),
        ]);
    }

    public function creer(Request $request)
    {
        $reponse = $this->cas()->creer(
            $request->user()->role,
            (string) $request->input('nom'),
            (string) $request->input('capacite'),
            (string) $request->input('batiment'),
            (string) $request->input('etage'),
            (string) $request->input('prix'),
            (array) $request->input('equipements', [])
        );

        return $this->retour($reponse, '/admin-salles');
    }

    public function formulaire(Request $request, int $id)
    {
        $role = $request->user()->role;

        $salle = $this->cas()->trouver($role, $id);
        abort_if($salle === null, 404);

        return view('admin.salle-modifier', [
            'salle'       => $salle,
            'equipements' => $this->cas()->listerEquipements($role),
        ]);
    }

    public function modifier(Request $request, int $id)
    {
        $reponse = $this->cas()->modifier(
            $request->user()->role,
            $id,
            (string) $request->input('nom'),
            (string) $request->input('capacite'),
            (string) $request->input('batiment'),
            (string) $request->input('etage'),
            (string) $request->input('prix'),
            (array) $request->input('equipements', [])
        );

        return $this->retour($reponse, '/admin-salles');
    }

    public function activation(Request $request, int $id)
    {
        $reponse = $this->cas()->changerActivation(
            $request->user()->role,
            $id,
            $request->input('actif') === '1'
        );

        return redirect('/admin-salles')->with('resultat', [
            'ok'      => $reponse['reussi'],
            'message' => $reponse['message'],
        ]);
    }

    private function retour(array $reponse, string $succes)
    {
        $message = ['ok' => $reponse['reussi'], 'message' => $reponse['message']];

        if ($reponse['reussi']) {
            return redirect($succes)->with('resultat', $message);
        }

        return back()->withInput()->with('resultat', $message);
    }
}