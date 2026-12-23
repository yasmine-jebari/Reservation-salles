<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index(Request $request)
    {
        // Un tableau (comme $u['role'] dans ton ancienne vue), pas un objet
        $u = $request->user()->only(['id', 'name', 'email', 'role']);

        return view('accueil', ['u' => $u]);
    }
}