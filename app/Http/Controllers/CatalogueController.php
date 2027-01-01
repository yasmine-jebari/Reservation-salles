<?php

namespace App\Http\Controllers;

use App\Application\ConsulterCatalogue;
use App\Infrastructure\LaravelCatalogueStore;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $resultat = (new ConsulterCatalogue(new LaravelCatalogueStore()))
            ->executer($request->query());

        return view('salles.index', [
            'salles'      => $resultat['salles'],
            'batiments'   => $resultat['batiments'],
            'equipements' => $resultat['equipements'],
            'filtres'     => $resultat['filtres'],
        ]);
    }
}