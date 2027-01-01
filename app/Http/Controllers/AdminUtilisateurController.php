<?php

namespace App\Http\Controllers;

use App\Application\ListerUtilisateurs;
use App\Infrastructure\LaravelUtilisateursStore;
use Illuminate\Http\Request;

class AdminUtilisateurController extends Controller
{
    public function index(Request $request)
    {
        $resultat = (new ListerUtilisateurs(new LaravelUtilisateursStore()))
            ->executer($request->user()->role, $request->query());

        abort_unless($resultat['reussi'], 403, 'Accès refusé');

        return view('admin.utilisateurs', [
            'utilisateurs' => $resultat['utilisateurs'],
            'filtres'      => $resultat['filtres'],
        ]);
    }
}