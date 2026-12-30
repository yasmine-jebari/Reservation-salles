<?php

namespace App\Http\Controllers;

use App\Application\GererComptesSuspects;
use Illuminate\Http\Request;

class AbusController extends Controller
{
    public function index(Request $request, GererComptesSuspects $action)
    {
        $liste = $action->lister($request->user()->role);

        return view('admin.abus', ['liste' => $liste]);
    }

    public function reinitialiser(Request $request, GererComptesSuspects $action)
    {
        $resultat = $action->reinitialiser(
            $request->user()->role,
            (int) $request->input('user_id')
        );

        return redirect('/admin/abus')->with('resultat', $resultat);
    }
}